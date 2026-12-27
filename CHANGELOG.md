# Changelog

All notable changes to the BeeLadybug WordPress plugin are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project uses [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

WordPress.org does not read this file. The directory listing uses the Changelog section in `readme.txt`. Update both when you release a version.

## [1.0.4] - 2026-12-27

### Added

- SPIDER watcher: reports long tasks and slow resources through the browser `PerformanceObserver`.
- Panel button for SPIDER, next to ANT. The watcher is off by default and the browser remembers the choice.
- The HTML report includes the SPIDER section and its log lines.

## [1.0.3] - 2026-12-12

### Added

- ANT watcher: reports elements whose DOM mutation rate stays high in a one second window.
- Panel button for ANT. The watcher is off by default and the browser remembers the choice.

### Changed

- The plugin uses its own version numbers and no longer follows the BeeLadybug library releases. Changelog entries describe the user-facing change.
- The MIT credit is kept for the code taken from BeeLadybug-universal.

## [1.0.2] - 2026-12-12

### Changed

- Admin bar toggle now works with the Space key (role=button). Active state has an underline and adapts its color to light toolbars.

## [1.0.1] - 2026-12-06

### Changed

- Inspector update: sim-time rounding fix (the overlay no longer shows 00:60.0), the overlay panel no longer uses innerHTML, safer destroy/options/payload handling, keyboard fixes inside shadow DOM.

## [1.0.0] - 2026-11-27

### Added

- Initial release.
- Front-end admin bar item for users with the `manage_options` capability.
- Inspector scripts load on the public site for those users and stay closed until opened.
- The admin bar item opens and closes the inspector without reloading the page or changing the URL.
- Open or closed state is remembered in `localStorage` across front-end pages.
- Documentation link beside Deactivate on the Plugins screen.

[1.0.4]: https://github.com/antonioprosperi2-svg/beeladybug-wordpress/releases/tag/v1.0.4
[1.0.3]: https://github.com/antonioprosperi2-svg/beeladybug-wordpress/releases/tag/v1.0.3
[1.0.2]: https://github.com/antonioprosperi2-svg/beeladybug-wordpress/releases/tag/v1.0.2
[1.0.1]: https://github.com/antonioprosperi2-svg/beeladybug-wordpress/releases/tag/v1.0.1
[1.0.0]: https://github.com/antonioprosperi2-svg/beeladybug-wordpress/releases/tag/v1.0.0
