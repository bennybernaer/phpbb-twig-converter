<?php
/**
 * Twig Converter. An extension for the phpBB Forum Software package.
 * @copyright (c) 2017, kasimi, https://kasimi.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 * Modified for phpBB 4 by bennybernaer, 2026-12-09.
 */
namespace kasimi\twigconverter\acp;

class main_module
{
	public $page_title;
	public $tpl_name;
	public $u_action;

	public function main($id, $mode)
	{
		global $phpbb_container;

		$this->tpl_name = 'acp_twigconverter_body';
		$this->page_title = 'ACP_TWIGCONVERTER_TITLE';
		$controller = $phpbb_container->get('kasimi.twigconverter.controller');
		$controller->convert($this->u_action);
	}
}
