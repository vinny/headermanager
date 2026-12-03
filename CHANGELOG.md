# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.1] - 2026-12-02

### Added
- ACP **Search box position** setting (`Default`, `Left`, `Center`, `Right`) under Alignment settings with modular alignment stylesheets.
- Translations for Brazilian Portuguese (`pt_br`), Spanish (`es`), and French (`fr`).
- phpBB Customisation Database `version-check` metadata in `composer.json`.
- External ACP stylesheet (`adm/style/acp_headermanager.css`) and script (`adm/style/acp_headermanager.js`) loaded via `{% INCLUDECSS %}` and `{% INCLUDEJS %}`.
- Automated GitHub Release workflow (`.github/workflows/release.yml`) and `.gitattributes` to exclude development files from release archives.
- ESLint configuration and Stylelint coverage for ACP CSS and JS files.

### Changed
- Delegated ACP mode handling from `acp/main_module.php` to an injected `controller/acp_controller.php` service using `\phpbb\language\language`.
- Reduced vertical spacing between the site logo, site name, and site description when **Center header elements** is enabled.
- Added SQL query caching (`3600s` TTL) to front-end header banner lookups with automatic cache invalidation on ACP upload, delete, and forum assignment actions.
- Optimized ACP forum banner assignment saves using batch `sql_multi_insert()` and `sql_in_set()` queries.
- Removed unused dependencies (`@user`, `%core.root_path%`, `%core.php_ext%`) from `event/main_listener.php`.

### Fixed
- Clean up rejected uploaded files (`$file->remove()`) and roll back moved files if a banner database insert fails.
- Support emoji characters in banner titles on MySQL `utf8mb3` tables via `VCHAR_UNI` column migration (`v101/image_title_uni`) and `utf8_encode_ucr()`.
- Display forum-specific header banners on `posting.php` reply, quote, and edit pages by resolving `forum_id` from `core.page_header` (`item_id`) and `core.posting_modify_row_data`.
- Preserve prosilver's default headerbar gradient when no banner is uploaded by loading `headermanager_bg.css` only when a banner URL exists.

### Removed
- Duplicate ACP module title language keys from `language/en/headermanager.php` (already defined in `language/en/info_acp_headermanager.php`).

### Security
- Upgraded `stylelint` and `stylelint-config-standard` devDependencies to resolve Dependabot alerts.
- Added explicit `permissions: contents: read` to `.github/workflows/tests.yml`.

## [1.0.0] - 2026-10-10

### Added
- Initial release.

[1.0.1]: https://github.com/vinny/headermanager/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/vinny/headermanager/releases/tag/v1.0.0
