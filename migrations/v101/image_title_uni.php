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
* Migration: Update image_title column to VCHAR_UNI for emoji/UTF-8 support
*/
class image_title_uni extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\vinny\headermanager\migrations\v100\images_table'];
	}

	public function update_schema()
	{
		return [
			'change_columns' => [
				$this->table_prefix . 'headermanager_images' => [
					'image_title' => ['VCHAR_UNI', ''],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'change_columns' => [
				$this->table_prefix . 'headermanager_images' => [
					'image_title' => ['VCHAR:255', ''],
				],
			],
		];
	}
}
