CHANGELOG
=========

Unreleased
----------
- **BC break:** Requires PHP 8.1+ and Symfony 6.4+. Use 1.x for older versions.
- **BC break:** The bundle now extends `AbstractBundle`, configuration and services are defined in `BootstrapMenuBundle`. The
  `DependencyInjection\BootstrapMenuExtension` and `DependencyInjection\Configuration` classes have been removed.
- **BC break:** Moved to the recommended bundle directory structure, classes are in `src/` and templates are in `templates/`.
  Overriding templates from your application's `templates/bundles/BootstrapMenuBundle/` directory is unaffected.

1.7.0
-----
- Added support for Symfony 8.
- Added experimental support for Bootstrap 6 (currently in alpha), set `version: 6` to render dropdowns using the new Menu component.
- Services are now registered in PHP rather than XML, as XML service configuration was removed in Symfony 8.
- Templates no longer use Twig's deprecated `spaceless` filter.
- Bugfix: top level `url` links no longer error in debug mode, a regression from 1.6.0.

1.6.0
-----
- Added support for `active` styles, fixes #12.
- Added support for Symfony 7.

1.5.0
-----
- Added ability to negate roles with an exclamation mark, fixes #4.

1.4.0
-----
- Added support for Symfony 6.
- Bugfix: fixed a templating issue causing empty output, fixes #10.

1.3.0
-----
- Added support for Bootstrap 5.

1.2.1
-----
- Linting style changes.
- Added support for PHP 8.

1.2.0
-----
- Broadened Symfony version support back to 4.2.

1.1.1
-----
- Bugfix: make `menus` config optional, fixes #2.

1.1.0
-----
- Added support for Symfony 5.

1.0.0
-----
- Completed tests.
- Stripped whitespace from output.

0.2.1
-----
- Bugfix: fixed closing apply tags.

0.2.0
-----
- Removed use of a deprecated Twig filter.
- Added test framework.

0.1.0
-----
- Initial release.
