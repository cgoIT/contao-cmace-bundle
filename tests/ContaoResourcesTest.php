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

use Contao\System;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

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
        $data = ['text' => '<p>Intro</p>', 'entriesHl' => 'h4', 'entriesHeadline' => 'Events', 'eventCount' => 1, 'events' => '<div>event</div>', 'pagination' => 'PAGES'];

        $html = $this->render($template, $data);
        $this->assertMatchesRegularExpression('#<p>Intro</p>.*<h4>Events</h4>.*<div>event</div>.*PAGES#s', $html);

        // No sub headline without events
        $this->assertStringNotContainsString('<h4>', $this->render($template, ['eventCount' => 0] + $data));
    }

    /**
     * @return iterable<array{string}>
     */
    public static function templates(): iterable
    {
        yield ['elements/ce_eventlist_fixedrange'];
        yield ['modules/mod_eventlist_fixedrange'];
    }

    /**
     * @param array<string, mixed> $data
     */
    private function render(string $template, array $data): string
    {
        $context = new class {
            /**
             * @var array<string, mixed>
             */
            public array $data = [];

            public function __get(string $key): mixed
            {
                return $this->data[$key] ?? null;
            }

            /**
             * Ignores the template inheritance calls (extend, block, endblock).
             *
             * @param array<mixed> $arguments
             */
            public function __call(string $name, array $arguments): void
            {
            }
        };

        $context->data = $data;

        ob_start();
        (fn (string $file) => include $file)->call($context, self::ROOT."/templates/$template.html5");

        return ob_get_clean();
    }
}
