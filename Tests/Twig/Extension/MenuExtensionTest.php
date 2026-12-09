<?php

declare(strict_types=1);

namespace Camurphy\BootstrapMenuBundle\Tests\Twig\Extension;

use Camurphy\BootstrapMenuBundle\Twig\Extension\MenuExtension;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Spatie\Snapshots\MatchesSnapshots;
use Symfony\Bridge\Twig\Extension\SecurityExtension;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Twig\Environment as TwigEnvironment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;

/**
 * @internal
 */
#[CoversClass(MenuExtension::class)]
final class MenuExtensionTest extends TestCase
{
    use MatchesSnapshots;

    private static $mockMenus = [
        'main' => [
            'items' => [
                'dropdown_menu_1' => [
                    'label' => 'Dropdown Menu 1',
                    'items' => [
                        'dropdown_item_1' => [
                            'label' => 'Dropdown Item 1 (should be pruned due to permissions)',
                            'route' => 'app_dropdown_1_route',
                            'roles' => ['ROLE_ADMINISTRATOR'],
                            'is_divider' => false,
                        ],
                        'dropdown_item_2' => [
                            'label' => 'Dropdown Item 2 (should render a dropdown-item)',
                            'route' => 'app_dropdown_2_route',
                            'roles' => [],
                            'route_parameters' => ['test' => '123'],
                            'is_divider' => false,
                        ],
                    ],
                    'roles' => [],
                ],
                'dropdown_menu_2' => [
                    'label' => 'Dropdown Menu 2',
                    'items' => [
                        'dropdown_item_3' => [
                            'label' => 'Dropdown Item 3 (should render a dropdown-item because user has permission)',
                            'route' => 'app_dropdown_item_3_route',
                            'roles' => ['ROLE_USER'],
                            'route_parameters' => [],
                            'is_divider' => false,
                        ],
                        'dropdown_item_4' => [
                            'label' => 'Dropdown Item 4 (should render a dropdown-item linking to Disney)',
                            'url' => 'https://disney.com',
                            'roles' => [],
                            'is_divider' => false,
                        ],
                        'divider_1' => [
                            'label' => 'Divider 1 (this should be pruned, there\'s nothing below it',
                            'roles' => [],
                            'is_divider' => true,
                        ],
                    ],
                    'roles' => [],
                ],
                'dropdown_menu_3' => [
                    'label' => 'Dropdown Menu 3 (this whole menu should be pruned due to lack of ROLE_ADMINISTRATOR role)',
                    'items' => [
                        'dropdown_item_5' => [
                            'label' => 'Dropdown Item 5',
                            'route' => 'app_dropdown_item_5_route',
                            'roles' => ['ROLE_ADMINISTRATOR'],
                            'is_divider' => false,
                        ],
                        'dropdown_item_6' => [
                            'label' => 'Dropdown Item 6',
                            'route' => 'app_dropdown_item_6_route',
                            'roles' => ['ROLE_SUPER_USER'],
                            'is_divider' => false,
                        ],
                        'dropdown_item_7' => [
                            'label' => 'Dropdown Item 7',
                            'route' => 'app_dropdown_item_7_route',
                            'roles' => ['ROLE_ADMINISTRATOR'],
                            'is_divider' => false,
                        ],
                    ],
                    'roles' => [],
                ],
                'link_1' => [
                    'label' => 'Link 1 (this should render an active nav-link)',
                    'route' => 'app_link_1_route',
                    'route_parameters' => [],
                    'roles' => [],
                ],
                'dropdown_menu_4' => [
                    'label' => 'Dropdown Menu 4',
                    'items' => [
                        'dropdown_item_8' => [
                            'label' => 'Dropdown Item 8',
                            'route' => 'app_dropdown_item_8_route',
                            'route_parameters' => [],
                            'roles' => [],
                            'is_divider' => false,
                        ],
                        'divider_2' => [
                            'label' => 'Divider 2 (should render a dropdown-header)',
                            'roles' => [],
                            'is_divider' => true,
                        ],
                        'dropdown_item_9' => [
                            'label' => 'Dropdown Item 9',
                            'route' => 'app_dropdown_item_9_route',
                            'route_parameters' => [],
                            'roles' => [],
                            'is_divider' => false,
                        ],
                        'divider_3' => [
                            // Should render a dropdown-divider
                            'roles' => [],
                            'is_divider' => true,
                        ],
                        'dropdown_item_10' => [
                            'label' => 'Dropdown Item 10',
                            'route' => 'app_dropdown_item_10_route',
                            'route_parameters' => [],
                            'roles' => [],
                            'is_divider' => false,
                        ],
                        'dropdown_item_11' => [
                            'label' => 'Dropdown Item 11',
                            'route' => 'app_dropdown_item_11_route',
                            'route_parameters' => [],
                            'roles' => [],
                            'is_divider' => false,
                        ],
                        'divider_4' => [
                            'label' => 'Divider 4 (should be pruned because Dropdown Item 12 will also pruned due to permissions)',
                            'roles' => [],
                            'is_divider' => true,
                        ],
                        'dropdown_item_12' => [
                            'label' => 'Dropdown Item 12 (should be pruned due to due to lack of ROLE_ADMINISTRATOR role)',
                            'route' => 'app_dropdown_item_12_route',
                            'route_parameters' => [],
                            'roles' => ['ROLE_ADMINISTRATOR'],
                            'is_divider' => false,
                        ],
                        'divider_5' => [
                            'label' => 'Divider 5',
                            'roles' => [],
                            'is_divider' => true,
                        ],
                        'dropdown_item_13' => [
                            'label' => 'Dropdown Item 13',
                            'route' => 'app_dropdown_item_13_route',
                            'route_parameters' => [],
                            'roles' => [],
                            'is_divider' => false,
                        ],
                    ],
                    'roles' => [],
                ],
                'dropdown_menu_5' => [
                    'label' => 'Dropdown Menu 5 (should be pruned due to lack of ROLE_ADMINISTRATOR role)',
                    'items' => [
                        'dropdown_item_14' => [
                            'label' => 'Dropdown Item 14',
                            'route' => 'app_dropdown_item_14_route',
                            'route_parameters' => [],
                            'roles' => [],
                            'is_divider' => false,
                        ],
                    ],
                    'roles' => ['ROLE_ADMINISTRATOR'],
                ],
                'dropdown_menu_6' => [
                    'label' => 'Dropdown Menu 6 (should be pruned due to negated ROLE_SUPPORT role)',
                    'items' => [
                        'dropdown_item_15' => [
                            'label' => 'Dropdown Item 15',
                            'route' => 'app_dropdown_item_15_route',
                            'route_parameters' => [],
                            'roles' => [],
                            'is_divider' => false,
                        ],
                    ],
                    'roles' => ['!ROLE_SUPPORT', 'ROLE_USER'],
                ],
                'link_2' => [
                    'label' => 'Link 2 (should be pruned due to negated ROLE_SUPPORT role)',
                    'route' => 'app_link_2_route',
                    'route_parameters' => [],
                    'roles' => ['ROLE_USER', '!ROLE_SUPPORT'],
                ],
                'link_3' => [
                    'label' => 'Link 3 (should render a nav-link linking to Disney)',
                    'url' => 'https://disney.com',
                    'roles' => [],
                ],
            ],
        ],
    ];

    /**
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     */
    #[DataProvider('bootstrapVersionProvider')]
    public function testRenderMenu(int $bootstrapVersion): void
    {
        $menuExtension = new MenuExtension(self::$mockMenus, $bootstrapVersion);
        $menu = $menuExtension->renderMenu($this->createTwigEnvironment(), 'main');

        $this->assertMatchesSnapshot($menu);
    }

    /**
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     */
    #[DataProvider('bootstrapVersionProvider')]
    public function testRenderMenuWithActiveDropdownStyles(int $bootstrapVersion): void
    {
        $menuExtension = new MenuExtension(self::$mockMenus, $bootstrapVersion, true, true);
        $menu = $menuExtension->renderMenu($this->createTwigEnvironment('app_dropdown_item_8_route'), 'main');

        $this->assertMatchesSnapshot($menu);
    }

    /**
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function testRenderUnconfiguredMenuThrows(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Menu missing is not configured');

        (new MenuExtension(self::$mockMenus, 5))->renderMenu($this->createTwigEnvironment(), 'missing');
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function bootstrapVersionProvider(): iterable
    {
        yield 'Bootstrap 4' => [4];

        yield 'Bootstrap 5' => [5];

        yield 'Bootstrap 6' => [6];
    }

    /**
     * @throws LoaderError
     */
    private function createTwigEnvironment(string $activeRoute = 'app_link_1_route'): TwigEnvironment
    {
        $loader = new FilesystemLoader([], \dirname(__DIR__, 3));
        $loader->addPath('Resources/views', 'BootstrapMenu');

        $twig = new TwigEnvironment($loader, ['strict_variables' => true]);

        $twig->addGlobal('app', [
            'request' => [
                'attributes' => new class($activeRoute) {
                    public function __construct(private readonly string $activeRoute)
                    {
                    }

                    public function get(string $name): ?string
                    {
                        return '_route' === $name ? $this->activeRoute : null;
                    }
                },
            ],
        ]);

        $authorizationChecker = $this->createStub(AuthorizationCheckerInterface::class);
        $authorizationChecker
            ->method('isGranted')
            ->willReturnCallback(static fn ($attribute): bool => \in_array($attribute, ['ROLE_USER', 'ROLE_SUPPORT'], true))
        ;

        $twig->addExtension(new SecurityExtension($authorizationChecker));

        $twig->addFunction(new TwigFunction('path', static function (string $route, array $routeParameters = []): string {
            $path = '/' . str_replace('_', '-', $route);

            if (\count($routeParameters) > 0) {
                $path .= '?' . http_build_query($routeParameters);
            }

            return $path;
        }));

        return $twig;
    }
}
