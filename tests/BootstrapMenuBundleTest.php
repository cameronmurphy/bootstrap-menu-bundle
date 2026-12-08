<?php

declare(strict_types=1);

namespace Camurphy\BootstrapMenuBundle\Tests;

use Camurphy\BootstrapMenuBundle\BootstrapMenuBundle;
use Camurphy\BootstrapMenuBundle\Twig\Extension\MenuExtension;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

/**
 * @internal
 */
#[CoversClass(BootstrapMenuBundle::class)]
final class BootstrapMenuBundleTest extends TestCase
{
    private const SERVICE_ID = 'camurphy.bootstrap_menu.twig.menu_extension';

    public function testExtensionAlias(): void
    {
        self::assertSame('bootstrap_menu', (new BootstrapMenuBundle())->getContainerExtension()->getAlias());
    }

    public function testPathContainsTemplates(): void
    {
        // TwigBundle registers <bundle path>/templates as the @BootstrapMenu namespace
        self::assertFileExists((new BootstrapMenuBundle())->getPath() . '/templates/link.html.twig');
    }

    public function testDefaults(): void
    {
        $container = $this->load([]);

        self::assertSame(5, $container->getParameter('bootstrap_menu.version'));
        self::assertFalse($container->getParameter('bootstrap_menu.dropdown_active_style'));
        self::assertFalse($container->getParameter('bootstrap_menu.dropdown_item_active_style'));
        self::assertSame([], $container->getParameter('bootstrap_menu.menus'));
    }

    public function testRegistersTwigExtension(): void
    {
        $container = $this->load([
            'version' => 6,
            'dropdown_active_style' => true,
            'menus' => [
                'main' => [
                    'items' => [
                        'logout' => ['label' => 'Logout', 'route' => 'app_logout'],
                    ],
                ],
            ],
        ]);

        $definition = $container->getDefinition(self::SERVICE_ID);

        self::assertSame(MenuExtension::class, $definition->getClass());
        self::assertTrue($definition->hasTag('twig.extension'));
        self::assertFalse($definition->isPublic());

        $definition->setPublic(true);
        $container->compile();

        self::assertInstanceOf(MenuExtension::class, $container->get(self::SERVICE_ID));
        self::assertSame(6, $container->getParameter('bootstrap_menu.version'));
        self::assertTrue($container->getParameter('bootstrap_menu.dropdown_active_style'));
        self::assertSame(
            [
                'label' => 'Logout',
                'route' => 'app_logout',
                'is_divider' => false,
                'route_parameters' => [],
                'roles' => [],
                'items' => [],
            ],
            $container->getParameter('bootstrap_menu.menus')['main']['items']['logout'],
        );
    }

    public function testRejectsUnsupportedVersion(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->load(['version' => 7]);
    }

    private function load(array $config): ContainerBuilder
    {
        // Always set by the kernel, and required when loading a bundle extension prior to Symfony 8
        $container = new ContainerBuilder(new ParameterBag([
            'kernel.environment' => 'test',
            'kernel.build_dir' => sys_get_temp_dir(),
        ]));
        (new BootstrapMenuBundle())->getContainerExtension()->load([$config], $container);

        return $container;
    }
}
