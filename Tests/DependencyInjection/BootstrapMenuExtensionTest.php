<?php

declare(strict_types=1);

namespace Camurphy\BootstrapMenuBundle\Tests\DependencyInjection;

use Camurphy\BootstrapMenuBundle\DependencyInjection\BootstrapMenuExtension;
use Camurphy\BootstrapMenuBundle\DependencyInjection\Configuration;
use Camurphy\BootstrapMenuBundle\Twig\Extension\MenuExtension;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * @internal
 */
#[CoversClass(BootstrapMenuExtension::class)]
#[CoversClass(Configuration::class)]
final class BootstrapMenuExtensionTest extends TestCase
{
    private const SERVICE_ID = 'camurphy.bootstrap_menu.twig.menu_extension';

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

        // Make the service public so it can be built and fetched from the compiled container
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
        $container = new ContainerBuilder();
        (new BootstrapMenuExtension())->load([$config], $container);

        return $container;
    }
}
