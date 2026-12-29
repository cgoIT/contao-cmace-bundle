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

use Contao\Model;
use Contao\NewsArchiveModel;
use Contao\NewsModel;

/**
 * News without a database: item 2 is not published, items 4 and 5 are in protected archives.
 */
trait NewsStubTrait
{
    protected function findPublishedNews(int $id): NewsModel|null
    {
        return 2 === $id ? null : $this->model(NewsModel::class, ['id' => $id, 'pid' => $id]);
    }

    protected function findNewsArchive(int $id): NewsArchiveModel|null
    {
        return $this->model(NewsArchiveModel::class, ['protected' => $id >= 4, 'groups' => 'group '.$id]);
    }

    /**
     * @template T of Model
     *
     * @param class-string<T>      $class
     * @param array<string, mixed> $data
     *
     * @return T
     */
    private function model(string $class, array $data): Model
    {
        $model = (new \ReflectionClass($class))->newInstanceWithoutConstructor();
        (new \ReflectionProperty(Model::class, 'arrData'))->setValue($model, $data);

        return $model;
    }
}
