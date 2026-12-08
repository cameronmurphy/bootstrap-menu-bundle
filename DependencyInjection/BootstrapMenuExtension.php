<?php

declare(strict_types=1);

namespace Camurphy\BootstrapMenuBundle\DependencyInjection;

use Camurphy\BootstrapMenuBundle\Twig\Extension\MenuExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Parameter;

class BootstrapMenuExtension extends Extension
{
    /**
     * @throws \Exception
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = $this->getConfiguration($configs, $container);
        $config = $this->processConfiguration($configuration, $configs);

        $container->setParameter('bootstrap_menu.version', $config['version']);
        $container->setParameter('bootstrap_menu.dropdown_active_style', $config['dropdown_active_style']);
        $container->setParameter('bootstrap_menu.dropdown_item_active_style', $config['dropdown_item_active_style']);
        $container->setParameter('bootstrap_menu.menus', $config['menus']);

        // Services are registered in PHP rather than loaded from XML, as XML service configuration was removed in Symfony 8.
        $container
            ->register('camurphy.bootstrap_menu.twig.menu_extension', MenuExtension::class)
            ->setPublic(false)
            ->setArguments([
                new Parameter('bootstrap_menu.menus'),
                new Parameter('bootstrap_menu.version'),
                new Parameter('bootstrap_menu.dropdown_active_style'),
                new Parameter('bootstrap_menu.dropdown_item_active_style'),
            ])
            ->addTag('twig.extension')
        ;
    }
}
