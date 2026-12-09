# Twig Converter for phpBB 4

Twig Converter by kasimi, maintained for phpBB 4 by bennybernaer.

## Version

1.3.2 — see [CHANGELOG.md](CHANGELOG.md).

## Requirements

- phpBB 4.0.x (including development/pre-release versions)
- PHP 8.2 or newer, subject to phpBB's own requirements
- PHP ZIP extension
- Writable board `store/` directory

## Installation / update

1. Disable Twig Converter in the ACP if already installed.
2. Copy the `kasimi/twigconverter/` directory into the board's `ext/` directory (replace the old files when updating).
3. Enable Twig Converter under **Customise → Manage extensions**.
4. Open the Twig Converter ACP module and select a style or extension.

No database data deletion is required for this update. Converted files are downloaded in a ZIP archive. Temporary archives are removed after the download; existing archives from older versions are not removed automatically. Original template files remain unchanged. Review and test converted templates before use. This is a development tool, not a complete phpBB 3.3-to-4.0 migration utility.

## Credits and license

Original extension by **kasimi** (2017); phpBB 4 compatibility and maintenance by **bennybernaer**. Licensed under GNU GPL v2 only; see [license.txt](license.txt).
