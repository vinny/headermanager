<?php
/**
*
* Header & Logo Manager extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\headermanager\controller;

/**
* Header & Logo Manager ACP controller.
*/
class acp_controller
{
	/** @var \phpbb\cache\driver\driver_interface */
	protected $cache;

	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\files\upload */
	protected $files_upload;

	/** @var \phpbb\filesystem\filesystem_interface */
	protected $filesystem;

	/** @var \phpbb\language\language */
	protected $language;

	/** @var \phpbb\request\request */
	protected $request;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var string */
	protected $phpbb_root_path;

	/** @var string */
	protected $images_table;

	/** @var string */
	protected $forums_table;

	/** @var string */
	protected $u_action = '';

	/**
	* Constructor.
	*
	* @param \phpbb\cache\driver\driver_interface	$cache
	* @param \phpbb\config\config					$config
	* @param \phpbb\db\driver\driver_interface		$db
	* @param \phpbb\files\upload					$files_upload
	* @param \phpbb\filesystem\filesystem_interface	$filesystem
	* @param \phpbb\language\language				$language
	* @param \phpbb\request\request					$request
	* @param \phpbb\template\template				$template
	* @param \phpbb\user							$user
	* @param string									$phpbb_root_path
	* @param string									$images_table
	* @param string									$forums_table
	*/
	public function __construct(
		\phpbb\cache\driver\driver_interface $cache,
		\phpbb\config\config $config,
		\phpbb\db\driver\driver_interface $db,
		\phpbb\files\upload $files_upload,
		\phpbb\filesystem\filesystem_interface $filesystem,
		\phpbb\language\language $language,
		\phpbb\request\request $request,
		\phpbb\template\template $template,
		\phpbb\user $user,
		$phpbb_root_path,
		$images_table,
		$forums_table
	)
	{
		$this->cache = $cache;
		$this->config = $config;
		$this->db = $db;
		$this->files_upload = $files_upload;
		$this->filesystem = $filesystem;
		$this->language = $language;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->phpbb_root_path = $phpbb_root_path;
		$this->images_table = $images_table;
		$this->forums_table = $forums_table;
	}

	/**
	* Set custom form action.
	*
	* @param string $u_action Custom form action
	* @return $this
	*/
	public function set_page_url($u_action)
	{
		$this->u_action = $u_action;

		return $this;
	}

	/**
	* Handle an image upload using phpBB's files.upload service.
	*
	* @param string $form_field_name
	* @param string $destination_dir
	* @param string $prefix
	* @return array
	*/
	protected function upload_image($form_field_name, $destination_dir, $prefix = '')
	{
		$this->language->add_lang('posting');

		$full_destination = $this->phpbb_root_path . $destination_dir;
		if (!$this->filesystem->exists($full_destination))
		{
			$this->filesystem->mkdir($full_destination, 0755);
		}

		$this->files_upload->reset_vars();
		$this->files_upload->set_allowed_extensions(['gif', 'jpg', 'jpeg', 'png', 'webp']);

		$file = $this->files_upload->handle_upload('files.types.form', $form_field_name);
		$file->clean_filename('unique_ext', $prefix);

		if (!$file->move_file($destination_dir))
		{
			$file->set_error('HM_ERROR_FILE_MOVE');
		}

		if (count($file->error))
		{
			$file->remove();

			return [
				'success' => false,
				'error'   => $file->error[0],
			];
		}

		return [
			'success'  => true,
			'filename' => $file->get('realname'),
		];
	}

	/**
	* Safely remove an uploaded file from images/headermanager/.
	*
	* @param string $filename
	* @return void
	*/
	protected function remove_file($filename)
	{
		if (empty($filename))
		{
			return;
		}

		$safe_filename = basename($filename);
		if ($safe_filename === '' || $safe_filename === '.' || $safe_filename === '..')
		{
			return;
		}

		$file_path = $this->phpbb_root_path . 'images/headermanager/' . $safe_filename;
		if (!$this->filesystem->exists($file_path))
		{
			return;
		}

		try
		{
			$this->filesystem->remove($file_path);
		}
		catch (\phpbb\filesystem\exception\filesystem_exception $e)
		{
			// Leave file in place so ACP lifecycle operations still succeed.
		}
	}

	/**
	* Encode a banner title with utf8_encode_ucr() while guaranteeing it fits within $max_length
	* without splitting HTML entities or multibyte characters.
	*
	* @param string $title
	* @param int    $max_length
	* @return string
	*/
	protected function encode_title($title, $max_length = 255)
	{
		$encoded = utf8_encode_ucr($title);
		if (utf8_strlen($encoded) <= $max_length)
		{
			return $encoded;
		}

		$tokens = preg_split('/(&(?:#\d+|#x[0-9a-f]+|[a-z]+);)/iu', $title, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);
		$result = '';
		$length = 0;

		foreach ($tokens as $token)
		{
			if (strpos($token, '&') === 0 && substr($token, -1) === ';')
			{
				$token_len = utf8_strlen($token);
				if ($length + $token_len > $max_length)
				{
					break;
				}
				$result .= $token;
				$length += $token_len;
				continue;
			}

			$chars = preg_split('//u', $token, -1, PREG_SPLIT_NO_EMPTY);
			foreach ($chars as $char)
			{
				$encoded_char = utf8_encode_ucr($char);
				$char_len = utf8_strlen($encoded_char);
				if ($length + $char_len > $max_length)
				{
					break 2;
				}
				$result .= $encoded_char;
				$length += $char_len;
			}
		}

		return $result;
	}

	/**
	* Display and process the General settings mode.
	*
	* @return void
	*/
	public function mode_settings()
	{
		$this->language->add_lang('headermanager', 'vinny/headermanager');

		$form_key = 'acp_headermanager_config';
		add_form_key($form_key);

		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key($form_key))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$this->config->set('vinny_headermanager_enable', $this->request->variable('enable', 0));
			$this->config->set('vinny_headermanager_height', max(0, $this->request->variable('height', 140)));
			$this->config->set('vinny_headermanager_border_radius', max(0, $this->request->variable('border_radius', 0)));
			$this->config->set('vinny_headermanager_clickable', $this->request->variable('clickable', 0));
			$this->config->set('vinny_headermanager_show_logo', $this->request->variable('show_logo', 0));
			$this->config->set('vinny_headermanager_show_sitename', $this->request->variable('show_sitename', 0));
			$this->config->set('vinny_headermanager_show_sitedesc', $this->request->variable('show_sitedesc', 0));
			$this->config->set('vinny_headermanager_show_search', $this->request->variable('show_search', 0));

			$search_position = $this->request->variable('search_position', 'default');
			if (!in_array($search_position, ['default', 'left', 'center', 'right'], true))
			{
				$search_position = 'default';
			}

			$this->config->set('vinny_headermanager_center_elements', $this->request->variable('center_elements', 0));
			$this->config->set('vinny_headermanager_search_position', $search_position);

			trigger_error($this->language->lang('HM_SETTINGS_SAVED') . adm_back_link($this->u_action));
		}

		$this->template->assign_vars([
			'S_HM_ENABLE'			=> (bool) $this->config['vinny_headermanager_enable'],
			'HM_HEIGHT'				=> (int) $this->config['vinny_headermanager_height'],
			'HM_BORDER_RADIUS'		=> (int) $this->config['vinny_headermanager_border_radius'],
			'S_HM_CLICKABLE'		=> (bool) $this->config['vinny_headermanager_clickable'],
			'S_HM_SHOW_LOGO'		=> (bool) $this->config['vinny_headermanager_show_logo'],
			'S_HM_SHOW_SITENAME'	=> (bool) $this->config['vinny_headermanager_show_sitename'],
			'S_HM_SHOW_SITEDESC'	=> (bool) $this->config['vinny_headermanager_show_sitedesc'],
			'S_HM_SHOW_SEARCH'		=> (bool) $this->config['vinny_headermanager_show_search'],
			'S_HM_CENTER_ELEMENTS'	=> (bool) $this->config['vinny_headermanager_center_elements'],
			'HM_SEARCH_POSITION'	=> isset($this->config['vinny_headermanager_search_position']) ? (string) $this->config['vinny_headermanager_search_position'] : 'default',
			'U_ACTION'				=> $this->u_action,
		]);
	}

	/**
	* Display and process the Custom logo mode.
	*
	* @return void
	*/
	public function mode_logo()
	{
		$this->language->add_lang('headermanager', 'vinny/headermanager');

		$form_key = 'acp_headermanager_logo';
		add_form_key($form_key);

		$action = $this->request->variable('action', '');

		// Handle delete logo action with confirmation box
		if ($action === 'delete_logo')
		{
			if (check_link_hash($this->request->variable('hash', ''), 'delete_logo'))
			{
				if (confirm_box(true))
				{
					$filename_logo = (string) $this->config['vinny_headermanager_custom_logo_img'];
					if ($filename_logo)
					{
						$this->remove_file($filename_logo);
						$this->config->set('vinny_headermanager_custom_logo_img', '');
					}

					trigger_error($this->language->lang('HM_LOGO_DELETED_SUCCESS') . adm_back_link($this->u_action));
				}
				else
				{
					confirm_box(false, $this->language->lang('HM_LOGO_DELETE_CONFIRM'), build_hidden_fields([
						'action' => 'delete_logo',
						'hash'   => generate_link_hash('delete_logo'),
					]));
				}
			}
		}

		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key($form_key))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$this->config->set('vinny_headermanager_enable_custom_logo', $this->request->variable('enable_custom_logo', 0));
			$this->config->set('vinny_headermanager_responsive_logo', $this->request->variable('responsive_logo', 0));
			$this->config->set('vinny_headermanager_custom_logo_width', max(0, $this->request->variable('custom_logo_width', 0)));
			$this->config->set('vinny_headermanager_custom_logo_height', max(0, $this->request->variable('custom_logo_height', 0)));

			// Handle custom logo upload only when a file was submitted
			$file_data = $this->request->file('custom_logo_file');
			if (!empty($file_data['name']) || (isset($file_data['error']) && $file_data['error'] !== UPLOAD_ERR_NO_FILE))
			{
				$upload_result = $this->upload_image('custom_logo_file', 'images/headermanager', 'logo_');
				if ($upload_result['success'])
				{
					$new_logo_filename = $upload_result['filename'];
					$old_logo = (string) $this->config['vinny_headermanager_custom_logo_img'];

					if (!empty($old_logo) && $old_logo !== $new_logo_filename)
					{
						$this->remove_file($old_logo);
					}

					$this->config->set('vinny_headermanager_custom_logo_img', $new_logo_filename);
				}
				else
				{
					$error_msg = $this->language->is_set($upload_result['error']) ? $this->language->lang($upload_result['error']) : $upload_result['error'];
					trigger_error($error_msg . adm_back_link($this->u_action), E_USER_WARNING);
				}
			}

			trigger_error($this->language->lang('HM_LOGO_SETTINGS_SAVED') . adm_back_link($this->u_action));
		}

		$logo_filename = (string) $this->config['vinny_headermanager_custom_logo_img'];
		$logo_url = '';
		if (!empty($logo_filename))
		{
			$logo_url = generate_board_url() . '/images/headermanager/' . $logo_filename;
		}

		$this->template->assign_vars([
			'S_HM_ENABLE_CUSTOM_LOGO'	=> (bool) $this->config['vinny_headermanager_enable_custom_logo'],
			'S_HM_RESPONSIVE_LOGO'		=> (bool) $this->config['vinny_headermanager_responsive_logo'],
			'HM_CUSTOM_LOGO_URL'		=> $logo_url,
			'HM_CUSTOM_LOGO_WIDTH'		=> (int) $this->config['vinny_headermanager_custom_logo_width'],
			'HM_CUSTOM_LOGO_HEIGHT'		=> (int) $this->config['vinny_headermanager_custom_logo_height'],
			'U_DELETE_LOGO'				=> $this->u_action . '&amp;action=delete_logo&amp;hash=' . generate_link_hash('delete_logo'),
			'U_ACTION'					=> $this->u_action,
		]);
	}

	/**
	* Display and process the Header background banners mode.
	*
	* @return void
	*/
	public function mode_images()
	{
		$this->language->add_lang('headermanager', 'vinny/headermanager');

		$form_key = 'acp_headermanager_images';
		add_form_key($form_key);

		$action = $this->request->variable('action', '');
		$image_id = $this->request->variable('id', 0);

		if ($action === 'delete' && $image_id > 0)
		{
			if (check_link_hash($this->request->variable('hash', ''), 'delete_' . $image_id))
			{
				if (confirm_box(true))
				{
					$sql = 'SELECT image_filename FROM ' . $this->images_table . ' WHERE image_id = ' . (int) $image_id;
					$result = $this->db->sql_query($sql);
					$filename = $this->db->sql_fetchfield('image_filename');
					$this->db->sql_freeresult($result);

					if ($filename)
					{
						$this->remove_file($filename);

						$sql = 'DELETE FROM ' . $this->images_table . ' WHERE image_id = ' . (int) $image_id;
						$this->db->sql_query($sql);

						$sql = 'DELETE FROM ' . $this->forums_table . ' WHERE image_id = ' . (int) $image_id;
						$this->db->sql_query($sql);

						$this->cache->destroy('sql', $this->images_table);
						$this->cache->destroy('sql', $this->forums_table);
					}

					if ($this->request->is_ajax())
					{
						$json_response = new \phpbb\json_response();
						$json_response->send([
							'MESSAGE_TITLE'	=> $this->language->lang('INFORMATION'),
							'MESSAGE_TEXT'	=> $this->language->lang('HM_IMAGE_DELETED_SUCCESS'),
							'REFRESH_DATA'	=> [
								'url'	=> $this->u_action,
								'time'	=> 3,
							],
						]);
					}

					trigger_error($this->language->lang('HM_IMAGE_DELETED_SUCCESS') . adm_back_link($this->u_action));
				}
				else
				{
					confirm_box(false, $this->language->lang('HM_IMAGE_DELETE_CONFIRM'), build_hidden_fields([
						'action' => 'delete',
						'id'     => $image_id,
						'hash'   => generate_link_hash('delete_' . $image_id),
					]));
				}
			}
		}

		if ($this->request->is_set_post('upload'))
		{
			if (!check_form_key($form_key))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$title = $this->request->variable('image_title', '', true);
			$image_type = $this->request->variable('image_type', 'global');
			if (!in_array($image_type, ['global', 'forum'], true))
			{
				$image_type = 'global';
			}

			$file_data = $this->request->file('image_file');
			if (empty($file_data['name']) && (!isset($file_data['error']) || $file_data['error'] === UPLOAD_ERR_NO_FILE))
			{
				trigger_error($this->language->lang('HM_ERROR_NO_FILE') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			// Handle banner upload using phpbb/ads model
			$upload_result = $this->upload_image('image_file', 'images/headermanager');
			if (!$upload_result['success'])
			{
				$error = $upload_result['error'];
				$error_msg = $this->language->is_set($error) ? $this->language->lang($error) : $error;

				trigger_error($error_msg . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$sql_ary = [
				'image_filename' => $upload_result['filename'],
				'image_title'    => $this->encode_title($title),
				'image_type'     => $image_type,
				'upload_time'    => time(),
			];

			$sql = 'INSERT INTO ' . $this->images_table . ' ' . $this->db->sql_build_array('INSERT', $sql_ary);
			$this->db->sql_return_on_error(true);
			$result = $this->db->sql_query($sql);
			$this->db->sql_return_on_error(false);

			if (!$result)
			{
				$this->remove_file($upload_result['filename']);

				$this->db->sql_error($sql);
			}

			$this->cache->destroy('sql', $this->images_table);

			trigger_error($this->language->lang('HM_IMAGE_UPLOADED_SUCCESS') . adm_back_link($this->u_action));
		}

		$sql = 'SELECT image_id, image_filename, image_title, image_type, upload_time FROM ' . $this->images_table . ' ORDER BY upload_time DESC';
		$result = $this->db->sql_query($sql);

		while ($row = $this->db->sql_fetchrow($result))
		{
			$this->template->assign_block_vars('images', [
				'ID'       => $row['image_id'],
				'FILENAME' => $row['image_filename'],
				'TITLE'    => $row['image_title'],
				'TYPE'     => $row['image_type'],
				'DATE'     => $this->user->format_date($row['upload_time']),
				'URL'      => generate_board_url() . '/images/headermanager/' . $row['image_filename'],
				'U_DELETE' => $this->u_action . '&amp;action=delete&amp;id=' . $row['image_id'] . '&amp;hash=' . generate_link_hash('delete_' . $row['image_id']),
			]);
		}
		$this->db->sql_freeresult($result);

		$this->template->assign_vars([
			'U_ACTION' => $this->u_action,
		]);
	}

	/**
	* Display and process the Forum specific header images mode.
	*
	* @return void
	*/
	public function mode_forums()
	{
		$this->language->add_lang('headermanager', 'vinny/headermanager');

		$form_key = 'acp_headermanager_forums';
		add_form_key($form_key);

		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key($form_key))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$forum_images = $this->request->variable('forum_image', [0 => 0]);

			$existing_forums = [];
			$sql = 'SELECT forum_id, image_id FROM ' . $this->forums_table;
			$result = $this->db->sql_query($sql);
			while ($row = $this->db->sql_fetchrow($result))
			{
				$existing_forums[(int) $row['forum_id']] = (int) $row['image_id'];
			}
			$this->db->sql_freeresult($result);

			$insert_rows = [];
			$delete_ids = [];

			foreach ($forum_images as $forum_id => $img_id)
			{
				$forum_id = (int) $forum_id;
				$img_id = (int) $img_id;

				if ($forum_id <= 0)
				{
					continue;
				}

				if ($img_id > 0)
				{
					if (isset($existing_forums[$forum_id]))
					{
						if ($existing_forums[$forum_id] !== $img_id)
						{
							$sql = 'UPDATE ' . $this->forums_table . '
								SET ' . $this->db->sql_build_array('UPDATE', ['image_id' => (int) $img_id]) . '
								WHERE forum_id = ' . (int) $forum_id;
							$this->db->sql_query($sql);
						}
					}
					else
					{
						$insert_rows[] = [
							'forum_id' => $forum_id,
							'image_id' => $img_id,
						];
					}
				}
				else if (isset($existing_forums[$forum_id]))
				{
					$delete_ids[] = $forum_id;
				}
			}

			if (!empty($insert_rows))
			{
				$this->db->sql_multi_insert($this->forums_table, $insert_rows);
			}

			if (!empty($delete_ids))
			{
				$sql = 'DELETE FROM ' . $this->forums_table . ' WHERE ' . $this->db->sql_in_set('forum_id', $delete_ids);
				$this->db->sql_query($sql);
			}

			$this->cache->destroy('sql', $this->forums_table);

			trigger_error($this->language->lang('HM_FORUM_SAVED_SUCCESS') . adm_back_link($this->u_action));
		}

		$available_images = [];
		$sql = 'SELECT image_id, image_filename, image_title, image_type FROM ' . $this->images_table . " WHERE image_type = 'forum' ORDER BY image_filename ASC";
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$available_images[$row['image_id']] = [
				'id'       => $row['image_id'],
				'filename' => $row['image_filename'],
				'title'    => $row['image_title'] ? $row['image_title'] . ' (' . $row['image_filename'] . ')' : $row['image_filename'],
				'type'     => $row['image_type'],
				'url'      => generate_board_url() . '/images/headermanager/' . $row['image_filename'],
			];
		}
		$this->db->sql_freeresult($result);

		$assigned_forums = [];
		$sql = 'SELECT forum_id, image_id FROM ' . $this->forums_table;
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$assigned_forums[$row['forum_id']] = (int) $row['image_id'];
		}
		$this->db->sql_freeresult($result);

		$sql = 'SELECT forum_id, forum_name, parent_id, left_id, right_id FROM ' . FORUMS_TABLE . ' ORDER BY left_id ASC';
		$result = $this->db->sql_query($sql);

		while ($row = $this->db->sql_fetchrow($result))
		{
			$f_id = (int) $row['forum_id'];
			$current_img = isset($assigned_forums[$f_id]) ? $assigned_forums[$f_id] : 0;

			$options = [];
			$current_img_url = '';

			foreach ($available_images as $img_id => $img_info)
			{
				$is_selected = ($img_id == $current_img);
				if ($is_selected)
				{
					$current_img_url = $img_info['url'];
				}

				$options[] = [
					'ID'       => $img_id,
					'TITLE'    => $img_info['title'],
					'URL'      => $img_info['url'],
					'SELECTED' => $is_selected,
				];
			}

			$this->template->assign_block_vars('forums', [
				'FORUM_ID'        => $f_id,
				'FORUM_NAME'      => $row['forum_name'],
				'IMAGE_ID'        => $current_img,
				'CURRENT_IMG_URL' => $current_img_url,
				'OPTIONS'         => $options,
			]);
		}
		$this->db->sql_freeresult($result);

		$this->template->assign_vars([
			'U_ACTION' => $this->u_action,
		]);
	}
}
