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
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

trait ContainerTrait
{
    /**
     * @param array<string, object> $services
     */
    private function setContainer(array $services = []): void
    {
        $requestStack = new RequestStack();
        $requestStack->push(new Request());

        $container = new Container();

        foreach ($services + ['request_stack' => $requestStack, 'contao.routing.page_finder' => $this->pageFinder()] as $id => $service) {
            $container->set($id, $service);
        }

        System::setContainer($container);
    }

    // Contao 6 asks this service for the current page, 5.7 still reads $GLOBALS['objPage']
    private function pageFinder(): object
    {
        return new class {
            public function getCurrentPage(): object
            {
                return (object) ['dateFormat' => 'd.m.Y'];
            }
        };
    }
}
