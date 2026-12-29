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

use Cgoit\CmaceBundle\Controller\ContentElement\CEEventlistFixedRange;
use Cgoit\CmaceBundle\Controller\Module\ModuleEventlistFixedRange;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\NewsModel;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

final class EventlistFixedRangeTest extends TestCase
{
    use ContainerTrait;

    private string $timezone;

    protected function setUp(): void
    {
        $this->timezone = date_default_timezone_get();

        date_default_timezone_set('Europe/Berlin');

        $GLOBALS['TL_LANG']['MSC']['cal_empty'] = 'nothing';
        $GLOBALS['objPage'] = (object) ['dateFormat' => 'd.m.Y'];

        $this->setContainer();
    }

    protected function tearDown(): void
    {
        date_default_timezone_set($this->timezone);
        unset($GLOBALS['objPage']);
    }

    /**
     * @return iterable<string, array{class-string, string}>
     */
    public static function variants(): iterable
    {
        yield 'module' => [ModuleEventlistFixedRange::class, 'cmaceText'];
        yield 'content element' => [CEEventlistFixedRange::class, 'text'];
    }

    #[DataProvider('variants')]
    public function testQueriesTheFixedRangeUntilTheEndOfTheLastDay(string $class, string $textField): void
    {
        $list = $this->createList($class);
        $this->compile($list);

        $this->assertSame([[1, 2], strtotime('2026-03-01 00:00:00'), strtotime('2026-03-31 23:59:59'), null], $list->query);
    }

    #[DataProvider('variants')]
    public function testFillsTheTemplate(string $class, string $textField): void
    {
        $list = $this->createList($class);
        $list->headline = 'Weekly report';
        $list->{$textField} = '<p>Intro</p>';
        $list->cmaceEventsHeadline = serialize(['unit' => 'h4', 'value' => 'Last events']);

        $template = $this->compile($list);

        $this->assertSame('Weekly report', $template->headline);
        $this->assertSame('<p>Intro</p>', $template->text);
        $this->assertSame('h4', $template->entriesHl);
        $this->assertSame('Last events', $template->entriesHeadline);
        $this->assertSame('01.03.2026', $template->rangeStart->setTimezone(new \DateTimeZone('Europe/Berlin'))->format('d.m.Y'));
        $this->assertSame('31.03.2026', $template->rangeEnd->setTimezone(new \DateTimeZone('Europe/Berlin'))->format('d.m.Y'));
        $this->assertSame(0, $template->eventCount);
        $this->assertStringContainsString('<div class="empty">nothing</div>', (string) $template->events);
    }

    #[DataProvider('variants')]
    public function testOptionalValuesDefaultToEmpty(string $class, string $textField): void
    {
        $template = $this->compile($this->createList($class));

        $this->assertSame('', $template->headline);
        $this->assertSame('', $template->text);
        $this->assertObjectNotHasProperty('entriesHeadline', $template);
    }

    #[DataProvider('variants')]
    public function testPassesTheFeaturedFilter(string $class, string $textField): void
    {
        $list = $this->createList($class);
        $list->cal_featured = 'unfeatured';

        $this->compile($list);

        $this->assertFalse($list->query[3]);
    }

    public function testInvisibleContentElementRendersNothing(): void
    {
        $this->setContainer(['contao.routing.scope_matcher' => $this->frontendScope()]);

        $element = $this->createList(CEEventlistFixedRange::class);
        $element->invisible = true;

        $this->assertSame('', $element->generate());
    }

    public function testContentElementWithoutCalendarsRendersNothing(): void
    {
        $this->setContainer(['contao.routing.scope_matcher' => $this->frontendScope()]);

        $element = $this->createList(CEEventlistFixedRange::class);
        $element->cal_calendar = serialize([]);

        $this->assertSame('', $element->generate());
    }

    public function testContentElementShowsTheReaderForASelectedEvent(): void
    {
        $request = new Request();
        $request->attributes->set('auto_item', 'summer-party');

        $requestStack = new RequestStack();
        $requestStack->push($request);

        $this->setContainer(['contao.routing.scope_matcher' => $this->frontendScope(), 'request_stack' => $requestStack]);

        $element = new class extends CEEventlistFixedRange {
            public function __construct()
            {
            }

            /**
             * @param array<mixed> $arrPreloadedContentElements
             */
            public static function getFrontendModule($intId, $strColumn = 'main', array $arrPreloadedContentElements = [])
            {
                return 'reader '.$intId;
            }

            /**
             * @param array<mixed> $arrCalendars
             *
             * @return array<mixed>
             */
            protected function sortOutProtected($arrCalendars)
            {
                return $arrCalendars;
            }
        };

        $element->cal_calendar = [1];
        $element->cal_readerModule = 5;

        $this->assertSame('reader 5', $element->generate());
    }

    #[DataProvider('variants')]
    public function testAddsTheUrlOfAPublishedNewsItem(string $class, string $textField): void
    {
        $generator = new class {
            public function generate(NewsModel $news): string
            {
                if (3 === $news->id) {
                    throw new RouteNotFoundException();
                }

                return '/news/'.$news->id;
            }
        };

        // Grants access to the groups of archive 5 only
        $security = new class {
            public function isGranted(string $attribute, mixed $subject): bool
            {
                return ContaoCorePermissions::MEMBER_IN_GROUPS === $attribute && 'group 5' === $subject;
            }
        };

        $this->setContainer(['contao.routing.content_url_generator' => $generator, 'security.helper' => $security]);

        $list = $this->createList($class);
        $events = [['news' => 1], ['news' => 2], ['news' => 3], ['news' => 4], ['news' => 5], ['news' => 0], []];

        $result = (new \ReflectionMethod($list, 'addNewsUrls'))->invoke($list, [20260301 => [100 => $events]]);

        // 1 is public, 2 is not published, 3 has no target page, 4 is protected, 5 is protected but granted
        $this->assertSame(['/news/1', '', '', '', '/news/5', '', ''], array_column($result[20260301][100], 'newsUrl'));
    }

    private function frontendScope(): object
    {
        return new class {
            public function isBackendRequest(): bool
            {
                return false;
            }
        };
    }

    /**
     * Creates the list without a database model and records the event query.
     */
    private function createList(string $class): object
    {
        $double = match ($class) {
            ModuleEventlistFixedRange::class => new class extends ModuleEventlistFixedRange {
                use NewsStubTrait;

                /**
                 * @var array<mixed>
                 */
                public array $query = [];

                public function __construct()
                {
                }

                /**
                 * @param array<mixed> $arrCalendars
                 *
                 * @return array<mixed>
                 */
                protected function getAllEvents($arrCalendars, $intStart, $intEnd, $blnFeatured = null)
                {
                    $this->query = [$arrCalendars, $intStart, $intEnd, $blnFeatured];

                    return [];
                }
            },
            default => new class extends CEEventlistFixedRange {
                use NewsStubTrait;

                /**
                 * @var array<mixed>
                 */
                public array $query = [];

                public function __construct()
                {
                }

                /**
                 * @param array<mixed> $arrCalendars
                 *
                 * @return array<mixed>
                 */
                protected function getAllEvents($arrCalendars, $intStart, $intEnd, $blnFeatured = null)
                {
                    $this->query = [$arrCalendars, $intStart, $intEnd, $blnFeatured];

                    return [];
                }
            },
        };

        $double->cal_calendar = [1, 2];
        $double->cmaceEventsFrom = strtotime('2026-03-01 00:00:00');
        $double->cmaceEventsUntil = strtotime('2026-03-31 00:00:00');

        return $double;
    }

    private function compile(object $list): \stdClass
    {
        $template = new \stdClass();

        $list->Template = $template;
        (new \ReflectionMethod($list, 'compile'))->invoke($list);

        return $template;
    }
}
