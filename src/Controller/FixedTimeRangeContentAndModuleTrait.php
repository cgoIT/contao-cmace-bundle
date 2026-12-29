<?php

declare(strict_types=1);

/*
 * This file is part of cgoit\contao-cmace-bundle for Contao Open Source CMS.
 *
 * @copyright  Copyright (c) cgoIT
 * @author     cgoIT <https://cgo-it.de>
 * @license    LGPL-3.0-or-later
 */

namespace Cgoit\CmaceBundle\Controller;

use Cgoit\CmaceBundle\Controller\Module\ModuleEventlistFixedRange;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\Date;
use Contao\NewsArchiveModel;
use Contao\NewsModel;
use Contao\StringUtil;
use Contao\System;
use Symfony\Component\Routing\Exception\ExceptionInterface;

trait FixedTimeRangeContentAndModuleTrait
{
    protected function compile(): void
    {
        $headline = $this->headline;

        parent::compile();

        $this->Template->headline = $headline ?: '';

        if (!empty($this->customTpl)) {
            $this->strTemplate = $this->customTpl;
        }

        if ($this instanceof ModuleEventlistFixedRange) {
            $this->Template->text = $this->cmaceText ?: '';
        } else {
            $this->Template->text = $this->text ?: '';
        }

        if (!empty($this->cmaceEventsHeadline)) {
            $arrEventsHeadline = StringUtil::deserialize($this->cmaceEventsHeadline, true);

            $this->Template->entriesHl = $arrEventsHeadline['unit'];
            $this->Template->entriesHeadline = $arrEventsHeadline['value'];
        }

        $this->Template->rangeStart = (new \DateTimeImmutable())->setTimestamp($this->cmaceEventsFrom);
        $this->Template->rangeEnd = (new \DateTimeImmutable())->setTimestamp($this->cmaceEventsUntil);
    }

    /**
     * @param string $strFormat
     *
     * @return array<mixed>
     */
    protected function getDatesFromFormat(Date $objDate, $strFormat): array
    {
        $intStart = $this->cmaceEventsFrom;
        $intEnd = $this->cmaceEventsUntil;
        if (!empty($this->cmaceEventsUntil)) {
            $intEnd = \DateTime::createFromFormat('Y-m-d H:i:s', (new \DateTime())->setTimestamp($this->cmaceEventsUntil)->format('Y-m-d 23:59:59'))->getTimestamp();
        }

        return [$intStart, $intEnd, $GLOBALS['TL_LANG']['MSC']['cal_empty']];
    }

    /**
     * @param array<mixed> $arrCalendars
     *
     * @return array<mixed>
     */
    protected function getAllEvents($arrCalendars, $intStart, $intEnd, $blnFeatured = null)
    {
        return $this->addNewsUrls(parent::getAllEvents($arrCalendars, $intStart, $intEnd, $blnFeatured));
    }

    /**
     * Sets "newsUrl" for events linked to a published news item.
     *
     * @param array<mixed> $days events grouped by day and start time
     *
     * @return array<mixed>
     */
    protected function addNewsUrls(array $days): array
    {
        $urls = [];

        foreach ($days as &$times) {
            foreach ($times as &$events) {
                foreach ($events as &$event) {
                    $id = (int) ($event['news'] ?? 0);
                    $event['newsUrl'] = $id ? $urls[$id] ??= $this->generateNewsUrl($id) : '';
                }
            }
        }

        unset($times, $events, $event);

        return $days;
    }

    protected function findPublishedNews(int $id): NewsModel|null
    {
        $news = NewsModel::findById($id);

        return $news ? NewsModel::findPublishedByParentAndIdOrAlias($id, [$news->pid]) : null;
    }

    protected function findNewsArchive(int $id): NewsArchiveModel|null
    {
        return NewsArchiveModel::findById($id);
    }

    private function generateNewsUrl(int $id): string
    {
        if (!$news = $this->findPublishedNews($id)) {
            return '';
        }

        $archive = $this->findNewsArchive((int) $news->pid);

        // Same check as the news modules of the core
        if (!$archive || ($archive->protected && !System::getContainer()->get('security.helper')->isGranted(ContaoCorePermissions::MEMBER_IN_GROUPS, $archive->groups))) {
            return '';
        }

        try {
            return System::getContainer()->get('contao.routing.content_url_generator')->generate($news);
        } catch (ExceptionInterface) {
            // For example, the news archive has no redirect page
            return '';
        }
    }
}
