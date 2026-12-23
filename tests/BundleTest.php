<?php

declare(strict_types=1);

/*
 * This file is part of cgoit\contao-cmace-bundle for Contao Open Source CMS.
 *
 * @copyright  Copyright (c) 2026, cgoIT
 * @author     cgoIT <https://cgo-it.de>
 * @license    LGPL-3.0-or-later
 */

namespace Cgoit\CmaceBundle\Tests;

use Cgoit\CmaceBundle\CgoitCmaceBundle;
use Cgoit\CmaceBundle\ContaoManager\Plugin;
use Cgoit\CmaceBundle\Controller\ContentElement\CEEventlistFixedRange;
use Cgoit\CmaceBundle\Controller\Module\ModuleEventlistFixedRange;
use Cgoit\CmaceBundle\DependencyInjection\CgoitCmaceExtension;
use Cgoit\CmaceBundle\EventListener\DataContainer\ContentCalendarOptionsListener;
use Cgoit\CmaceBundle\EventListener\DataContainer\ReaderModuleOptionsListener;
use Contao\CalendarBundle\ContaoCalendarBundle;
use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class BundleTest extends TestCase
{
    public function testPathIsTheProjectRoot(): void
    {
        $this->assertSame(\dirname(__DIR__), (new CgoitCmaceBundle())->getPath());
    }

    public function testManagerPluginLoadsBundleAfterCoreAndCalendar(): void
    {
        $bundles = (new Plugin())->getBundles($this->createMock(ParserInterface::class));

        $this->assertCount(1, $bundles);
        $this->assertSame(CgoitCmaceBundle::class, $bundles[0]->getName());
        $this->assertEqualsCanonicalizing([ContaoCoreBundle::class, ContaoCalendarBundle::class], $bundles[0]->getLoadAfter());
    }

    public function testExtensionRegistersListeners(): void
    {
        $container = new ContainerBuilder();
        (new CgoitCmaceExtension())->load([], $container);

        $this->assertTrue($container->hasDefinition(ContentCalendarOptionsListener::class));
        $this->assertTrue($container->hasDefinition(ReaderModuleOptionsListener::class));
    }

    public function testRegistersContentElementAndModule(): void
    {
        $GLOBALS['TL_CTE'] = $GLOBALS['FE_MOD'] = ['events' => ['other' => 'OtherClass']];

        require \dirname(__DIR__).'/contao/config/config.php';

        $this->assertSame(CEEventlistFixedRange::class, $GLOBALS['TL_CTE']['events']['eventlist_fixed_range']);
        $this->assertSame(ModuleEventlistFixedRange::class, $GLOBALS['FE_MOD']['events']['eventlist_fixed_range']);

        // Elements of other bundles in the same group must survive
        $this->assertSame('OtherClass', $GLOBALS['TL_CTE']['events']['other']);
        $this->assertSame('OtherClass', $GLOBALS['FE_MOD']['events']['other']);
    }
}
