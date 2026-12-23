<?php

declare(strict_types=1);

/*
 * This file is part of cgoit\contao-cmace-bundle for Contao Open Source CMS.
 *
 * @copyright  Copyright (c) cgoIT
 * @author     cgoIT <https://cgo-it.de>
 * @license    LGPL-3.0-or-later
 */

namespace Cgoit\CmaceBundle\EventListener\DataContainer;

use Contao\BackendUser;
use Contao\CalendarBundle\Security\ContaoCalendarPermissions;
use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Doctrine\DBAL\Connection;
use Symfony\Bundle\SecurityBundle\Security;

#[AsCallback(table: 'tl_content', target: 'fields.cal_calendar.options')]
class ContentCalendarOptionsListener
{
    public function __construct(
        private readonly Connection $db,
        private readonly Security $security,
    ) {
    }

    /**
     * @return array<mixed>
     */
    public function __invoke(): array
    {
        $user = $this->security->getUser();

        if (!$user instanceof BackendUser || (!$user->isAdmin && !\is_array($user->calendars))) {
            return [];
        }

        return array_filter(
            $this->db->fetchAllKeyValue('SELECT id, title FROM tl_calendar ORDER BY title'),
            fn ($id): bool => $this->security->isGranted(ContaoCalendarPermissions::USER_CAN_EDIT_CALENDAR, $id),
            ARRAY_FILTER_USE_KEY,
        );
    }
}
