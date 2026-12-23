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

use Cgoit\CmaceBundle\EventListener\DataContainer\ContentCalendarOptionsListener;
use Cgoit\CmaceBundle\EventListener\DataContainer\ReaderModuleOptionsListener;
use Contao\System;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Result;
use PHPUnit\Framework\TestCase;

final class OptionsListenerTest extends TestCase
{
    use ContainerTrait;

    public function testReaderModulesAreGroupedByTheme(): void
    {
        $result = $this->createMock(Result::class);
        $result
            ->method('fetchAssociative')
            ->willReturnOnConsecutiveCalls(
                ['id' => 3, 'name' => 'Reader', 'theme' => 'A'],
                ['id' => 7, 'name' => 'Other', 'theme' => 'B'],
                false,
            )
        ;

        $db = $this->createMock(Connection::class);
        $db
            ->expects($this->once())
            ->method('executeQuery')
            ->with($this->stringContains("m.type='eventreader'"))
            ->willReturn($result)
        ;

        $this->assertSame(['A' => [3 => 'Reader (ID 3)'], 'B' => [7 => 'Other (ID 7)']], (new ReaderModuleOptionsListener($db))());
    }

    public function testAdminOnlyGetsCalendarsGrantedBySecurity(): void
    {
        $this->assertSame([2 => 'Club'], $this->calendarOptions(true, null));
    }

    public function testUserWithAssignedCalendarsIsFiltered(): void
    {
        $this->assertSame([2 => 'Club'], $this->calendarOptions(false, [2]));
    }

    public function testUserWithoutCalendarsGetsNoOptions(): void
    {
        $this->assertSame([], $this->calendarOptions(false, null));
    }

    /**
     * @param array<int>|null $calendars
     *
     * @return array<mixed>
     */
    private function calendarOptions(bool $isAdmin, array|null $calendars): array
    {
        $this->setContainer([
            'security.helper' => new class {
                public function isGranted(string $attribute, mixed $id): bool
                {
                    return 2 === $id;
                }
            },
        ]);

        // The constructor needs a booted Contao back end.
        $listener = (new \ReflectionClass(ContentCalendarOptionsListener::class))->newInstanceWithoutConstructor();
        $user = (object) ['isAdmin' => $isAdmin, 'calendars' => $calendars];

        $database = new class {
            public function execute(string $query): object
            {
                return new class {
                    public int $id = 0;

                    public string $title = '';

                    /**
                     * @var list<array{int, string}>
                     */
                    private array $rows = [[1, 'Board'], [2, 'Club']];

                    public function next(): bool
                    {
                        if (!$row = array_shift($this->rows)) {
                            return false;
                        }

                        [$this->id, $this->title] = $row;

                        return true;
                    }
                };
            }
        };

        // Same storage as System::import() uses.
        (new \ReflectionProperty(System::class, 'arrObjects'))->setValue($listener, ['User' => $user, 'Database' => $database]);

        return $listener();
    }
}
