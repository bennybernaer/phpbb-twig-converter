<?php
/**
 * Twig Converter. An extension for the phpBB Forum Software package.
 * @copyright (c) 2017, kasimi, https://kasimi.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 * Modified for phpBB 4 by bennybernaer, 2026-12-09.
 */
if (!defined('IN_PHPBB'))
{
	exit;
}
if (empty($lang) || !is_array($lang))
{
	$lang = [];
}
$lang = array_merge($lang, [
	'TWIGCONVERTER_SELECT' => 'Convert template files',
	'TWIGCONVERTER_SELECT_EXPLAIN' => 'Select an extension or a style to convert its template files to Twig syntax. A ZIP file will be downloaded. Temporary archives are removed after the download.',
	'TWIGCONVERTER_SELECT_EXT' => 'Select extension or style',
	'TWIGCONVERTER_EXT' => 'Extension: %s',
	'TWIGCONVERTER_STYLE' => 'Style: %s',
	'TWIGCONVERTER_ERROR_NO_TEMPLATE_FILES' => 'The selected directory doesn’t contain any template files.',
	'TWIGCONVERTER_ERROR_WRITEABLE' => 'The destination directory isn’t writable.',
	'TWIGCONVERTER_ERROR_ZIP' => 'Failed to create ZIP file. Error code: %d',
	'TWIGCONVERTER_ERROR_ZIP_WRITE' => 'Failed to write or finalise the ZIP file.',
	'TWIGCONVERTER_ERROR_READ' => 'Unable to read template file: %s',
	'TWIGCONVERTER_ERROR_SELECTION' => 'Please select a valid extension or style.',
]);
