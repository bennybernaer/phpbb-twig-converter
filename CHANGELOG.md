# Changelog

## 1.3.2 — 2026-12-09

- Aligned runtime and Composer requirements with phpBB 4.0 pre-releases, PHP 8.2+ and the ZIP extension.
- Updated extension metadata and maintainer credits.
- Added the Composer installers requirement and standardized composer.json formatting.
- Enabled strict types in the extension entry point while preserving runtime checks.
- Fixed ACP JavaScript error by removing the unnecessary inline handler; added required selection and explicit escaping.
- Preserved ACP permissions and CSRF checks; added strict selection validation.
- Removed obsolete pre-phpBB 3.3 Twig compatibility code and unused imports.
- Added template read checks and source/archive path validation.
- Improved ZIP creation, entry writing and finalisation error handling.
- Prevented simultaneous conversions from overwriting each other's archives by using unique temporary files.
- Temporary ZIP files are removed after download instead of being retained in `store/`.
- Updated installation instructions and included the complete GPL v2 license.

## 1.3.1 — 2026-10-30

- Updated for phpBB 4.0 and newer Twig source handling.
- Added detection of phpBB 4 styles using composer.json alongside legacy style.cfg detection.
- Updated PHP requirement to 8.2 or newer.
