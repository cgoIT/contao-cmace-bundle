<?php

declare(strict_types=1);

/*
 * This file is part of cgoit\contao-cmace-bundle for Contao Open Source CMS.
 *
 * @copyright  Copyright (c) cgoIT
 * @author     cgoIT <https://cgo-it.de>
 * @license    LGPL-3.0-or-later
 */

namespace Cgoit\CmaceBundle\Tests;

use Contao\CoreBundle\String\HtmlAttributes;
use Contao\System;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\Loader\FilesystemLoader;
use Twig\Runtime\EscaperRuntime;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * DCA, language files and templates.
 */
final class ContaoResourcesTest extends TestCase
{
    private const string ROOT = __DIR__.'/../contao';

    protected function setUp(): void
    {
        $GLOBALS['TL_LANG'] = [];

        $GLOBALS['TL_DCA'] = [
            'tl_content' => ['fields' => ['id' => []]],
            'tl_module' => ['fields' => ['id' => []]],
            'tl_calendar_events' => ['palettes' => ['default' => '{title_legend},title;{enclosure_legend},addEnclosure'], 'fields' => ['title' => []]],
        ];

        // Mark tl_module as loaded, so tl_content.php does not need a container.
        (new \ReflectionProperty(System::class, 'arrLanguageFiles'))->setValue(null, ['tl_module' => ['en' => 'en']]);
    }

    public function testContentElementDca(): void
    {
        require self::ROOT.'/dca/tl_content.php';

        $palette = $GLOBALS['TL_DCA']['tl_content']['palettes']['eventlist_fixed_range'];
        $fields = $GLOBALS['TL_DCA']['tl_content']['fields'];

        foreach (['cal_calendar', 'cal_noSpan', 'cal_featured', 'cal_order', 'cal_readerModule', 'cal_limit', 'perPage', 'cal_hideRunning', 'cmaceEventsHeadline', 'cmaceEventsFrom', 'cmaceEventsUntil'] as $field) {
            $this->assertMatchesRegularExpression('/[,;]'.$field.'[,;]/', $palette);
            $this->assertArrayHasKey('sql', $fields[$field]);
        }

        $this->assertTrue($fields['cmaceEventsFrom']['eval']['mandatory']);
        $this->assertTrue($fields['cmaceEventsUntil']['eval']['mandatory']);
        $this->assertArrayHasKey('id', $fields);
    }

    public function testModuleDca(): void
    {
        require self::ROOT.'/dca/tl_module.php';

        $palette = $GLOBALS['TL_DCA']['tl_module']['palettes']['eventlist_fixed_range'];
        $fields = $GLOBALS['TL_DCA']['tl_module']['fields'];

        foreach (['cmaceText', 'cmaceEventsHeadline', 'cmaceEventsFrom', 'cmaceEventsUntil'] as $field) {
            $this->assertMatchesRegularExpression('/[,;]'.$field.'[,;]/', $palette);
            $this->assertArrayHasKey('sql', $fields[$field]);
        }

        $this->assertArrayHasKey('id', $fields);
    }

    public function testEventsCanBeLinkedToNews(): void
    {
        require self::ROOT.'/dca/tl_calendar_events.php';

        $dca = $GLOBALS['TL_DCA']['tl_calendar_events'];

        $this->assertSame('tl_news', $dca['fields']['news']['relation']['table']);
        $this->assertArrayHasKey('title', $dca['fields']);
        $this->assertStringContainsString('{enclosure_legend},addEnclosure;{news_legend},news', (string) $dca['palettes']['default']);
    }

    #[DataProvider('languageFiles')]
    public function testLanguagesDefineTheSameLabels(string $file): void
    {
        $keys = [];

        foreach (['de', 'en'] as $language) {
            $GLOBALS['TL_LANG'] = [];

            require self::ROOT."/languages/$language/$file";

            $flat = new \RecursiveIteratorIterator(new \RecursiveArrayIterator($GLOBALS['TL_LANG']), \RecursiveIteratorIterator::SELF_FIRST);

            foreach ($flat as $key => $value) {
                $keys[$language][] = $flat->getDepth().':'.$key;
            }
        }

        $this->assertSame($keys['de'], $keys['en']);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function languageFiles(): iterable
    {
        foreach (glob(self::ROOT.'/languages/de/*.php') as $path) {
            yield basename($path) => [basename($path)];
        }
    }

    #[DataProvider('templates')]
    public function testTemplate(string $template): void
    {
        $data = [
            'class' => 'mod_list',
            'cssID' => ' id="report"',
            'headline' => 'Report',
            'hl' => 'h2',
            'text' => '<p>Intro</p>',
            'entriesHl' => 'h4',
            'entriesHeadline' => 'Events',
            'eventCount' => 1,
            'events' => '<div>event</div>',
            'pagination' => 'PAGES',
        ];

        $html = $this->render($template, $data);
        $this->assertMatchesRegularExpression('#<div id="report" class="mod_list block">\s*<h2>Report</h2>\s*<p>Intro</p>\s*<h4>Events</h4>\s*<div>event</div>\s*PAGES\s*</div>#', $html);

        // No sub headline without events
        $this->assertStringNotContainsString('<h4>', $this->render($template, ['eventCount' => 0] + $data));
    }

    public function testEventTemplateLinksToTheNews(): void
    {
        $template = file_get_contents(self::ROOT.'/templates/event_list_news.html.twig');

        $twig = new Environment(new ArrayLoader(['news' => $template, '@Contao/event_list.html.twig' => '<div>event</div>']));
        $twig->addFilter(new TwigFilter('trans', static fn (string $key) => $key));

        $this->assertStringContainsString('<a href="/news/a?x=1&amp;y=2">MSC.cmaceNewsLink</a>', $twig->render('news', ['newsUrl' => '/news/a?x=1&y=2']));
        $this->assertSame('<div>event</div>', trim($twig->render('news', ['newsUrl' => ''])));
    }

    /**
     * @return iterable<array{string}>
     */
    public static function templates(): iterable
    {
        yield ['ce_eventlist_fixedrange'];
        yield ['mod_eventlist_fixedrange'];
    }

    /**
     * Plain Twig with the core's base block and stand-ins for the Contao helpers it uses.
     *
     * @param array<string, mixed> $data
     */
    private function render(string $template, array $data): string
    {
        $loader = new FilesystemLoader(self::ROOT.'/templates');

        // Contao 5.7 keeps its Twig templates in a sub folder, Contao 6 does not.
        $core = __DIR__.'/../vendor/contao/core-bundle/contao/templates';
        $loader->addPath(is_dir("$core/twig") ? "$core/twig" : $core, 'Contao');

        $twig = new Environment($loader);
        $twig->getRuntime(EscaperRuntime::class)->addSafeClass(HtmlAttributes::class, ['html']);
        $twig->addFunction(new TwigFunction('attrs', static fn ($attributes = null) => new HtmlAttributes($attributes), ['is_safe' => ['html']]));

        foreach (['insert_tag_raw', 'insert_tag_html'] as $filter) {
            $twig->addFilter(new TwigFilter($filter, static fn (string|null $value) => (string) $value, ['is_safe' => ['html']]));
        }

        return $twig->render("$template.html.twig", $data);
    }
}
