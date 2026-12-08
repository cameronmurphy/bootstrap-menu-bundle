<?php

declare(strict_types=1);

namespace Camurphy\BootstrapMenuBundle;

use Camurphy\BootstrapMenuBundle\Twig\Extension\MenuExtension;
use Symfony\Component\Config\Definition\Builder\NodeBuilder;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

use function Symfony\Component\DependencyInjection\Loader\Configurator\param;

class BootstrapMenuBundle extends AbstractBundle
{
    public function configure(DefinitionConfigurator $definition): void
    {
        $menuItemNodeBuilder = $definition->rootNode()
            ->fixXmlConfig('menu')
            ->children()
                ->integerNode('version')
                    ->min(4)
                    ->max(6)
                    ->defaultValue(5)
                ->end()
                ->booleanNode('dropdown_active_style')
                    ->defaultFalse()
                ->end()
                ->booleanNode('dropdown_item_active_style')
                    ->defaultFalse()
                ->end()
                ->arrayNode('menus')
                    ->requiresAtLeastOneElement()
                    ->disallowNewKeysInSubsequentConfigs()
                    ->useAttributeAsKey('name')
                    ->arrayPrototype()
                        ->children()
                            ->arrayNode('items')
                                ->arrayPrototype()
                                    ->children();

        self::configureItemsNode($menuItemNodeBuilder);
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->parameters()
            ->set('bootstrap_menu.version', $config['version'])
            ->set('bootstrap_menu.dropdown_active_style', $config['dropdown_active_style'])
            ->set('bootstrap_menu.dropdown_item_active_style', $config['dropdown_item_active_style'])
            ->set('bootstrap_menu.menus', $config['menus'])
        ;

        $container->services()
            ->set('camurphy.bootstrap_menu.twig.menu_extension', MenuExtension::class)
                ->args([
                    param('bootstrap_menu.menus'),
                    param('bootstrap_menu.version'),
                    param('bootstrap_menu.dropdown_active_style'),
                    param('bootstrap_menu.dropdown_item_active_style'),
                ])
                ->tag('twig.extension')
        ;
    }

    /**
     * Menu items can be links, dividers or dropdowns. Dropdowns contain a further level of items, which can be links or dividers.
     */
    private static function configureItemsNode(NodeBuilder $builder, int $depth = 1): void
    {
        $builder
            ->scalarNode('label')->end()
            ->booleanNode('is_divider')->defaultFalse()->end()
            ->scalarNode('route')->end()
            ->arrayNode('route_parameters')
                ->variablePrototype()->end()
            ->end()
            ->scalarNode('url')->end()
            ->arrayNode('roles')
                ->scalarPrototype()->end()
            ->end()
        ;

        if ($depth > 0) {
            $itemsNodeBuilder = $builder
                ->arrayNode('items')
                    ->requiresAtLeastOneElement()
                    ->arrayPrototype()
                        ->children();

            self::configureItemsNode($itemsNodeBuilder, $depth - 1);
        }
    }
}
