<?php
declare(strict_types=1);

/**
 * Twig Converter. An extension for the phpBB Forum Software package.
 * @copyright (c) 2017, kasimi, https://kasimi.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 * Modified for phpBB 4 by bennybernaer, 2026-12-09.
 */

namespace kasimi\twigconverter;

class ext extends \phpbb\extension\base
{
	public function is_enableable()
	{
		return phpbb_version_compare(PHPBB_VERSION, '4.0.0@dev', '>=')
			&& phpbb_version_compare(PHPBB_VERSION, '4.1.0@dev', '<')
			&& version_compare(PHP_VERSION, '8.2.0', '>=')
			&& extension_loaded('zip');
	}
}
