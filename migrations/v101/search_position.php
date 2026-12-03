<?php
/**
*
* Header & Logo Manager extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\headermanager\migrations\v101;

/**
* Migration: Add search box position configuration
*/
class search_position extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['vinny_headermanager_search_position']);
	}

	public static function depends_on()
	{
		return ['\vinny\headermanager\migrations\v100\initial_config'];
	}

	public function update_data()
	{
		return [
			['config.add', ['vinny_headermanager_search_position', 'default']],
		];
	}

	public function revert_data()
	{
		return [
			['config.remove', ['vinny_headermanager_search_position']],
		];
	}
}
