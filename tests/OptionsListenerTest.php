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
use Contao\BackendUser;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Result;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;

final class OptionsListenerTest extends TestCase
{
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
        $user = $this->createMock(BackendUser::class);
        $user
            ->method('__get')
            ->willReturnMap([['isAdmin', $isAdmin], ['calendars', $calendars]])
        ;

        $security = $this->createMock(Security::class);
        $security
            ->method('getUser')
            ->willReturn($user)
        ;
        $security
            ->method('isGranted')
            ->willReturnCallback(static fn (string $attribute, mixed $id): bool => 2 === $id)
        ;

        $db = $this->createMock(Connection::class);
        $db
            ->method('fetchAllKeyValue')
            ->willReturn([1 => 'Board', 2 => 'Club'])
        ;

        return (new ContentCalendarOptionsListener($db, $security))();
    }
}
