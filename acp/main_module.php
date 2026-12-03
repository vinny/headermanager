<?php
/**
*
* Header & Logo Manager extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\headermanager\acp;

/**
* Header & Logo Manager ACP module class.
*/
class main_module
{
	public $u_action;
	public $tpl_name;
	public $page_title;

	/**
	* Main ACP module.
	*
	* @param int    $id
	* @param string $mode
	* @return void
	*/
	public function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \vinny\headermanager\controller\acp_controller $acp_controller */
		$acp_controller = $phpbb_container->get('vinny.headermanager.acp.controller');
		$acp_controller->set_page_url($this->u_action);

		$modes = [
			'settings'	=> ['acp_headermanager_config', 'HEADERMANAGER_SETTINGS'],
			'logo'		=> ['acp_headermanager_logo', 'HEADERMANAGER_LOGO'],
			'images'	=> ['acp_headermanager_images', 'HEADERMANAGER_IMAGES'],
			'forums'	=> ['acp_headermanager_forums', 'HEADERMANAGER_FORUMS'],
		];

		if (isset($modes[$mode]))
		{
			$this->tpl_name = $modes[$mode][0];
			$this->page_title = $modes[$mode][1];
			$acp_controller->{'mode_' . $mode}();
		}
	}
}
