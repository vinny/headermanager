<?php
/**
*
* Header & Logo Manager extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace vinny\headermanager\tests\controller;

use vinny\headermanager\controller\acp_controller;

class acp_controller_test extends \phpbb_test_case
{
	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\cache\driver\driver_interface */
	protected $cache;

	/** @var \phpbb\config\config */
	protected $config;

	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\files\upload */
	protected $files_upload;

	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\filesystem\filesystem_interface */
	protected $filesystem;

	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\language\language */
	protected $language;

	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\request\request */
	protected $request;

	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\template\template */
	protected $template;

	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\user */
	protected $user;

	/** @var string */
	protected $phpbb_root_path = './';

	/** @var string */
	protected $images_table = 'phpbb_headermanager_images';

	/** @var string */
	protected $forums_table = 'phpbb_headermanager_forums';

	protected function setUp(): void
	{
		parent::setUp();

		global $config, $phpbb_dispatcher, $phpbb_root_path, $phpEx, $request, $template, $user;

		if (!function_exists('adm_back_link'))
		{
			require_once $phpbb_root_path . 'includes/functions_acp.' . $phpEx;
		}

		if (!defined('FORUMS_TABLE'))
		{
			define('FORUMS_TABLE', 'phpbb_forums');
		}

		$this->cache = $this->createMock(\phpbb\cache\driver\driver_interface::class);
		$this->config = new \phpbb\config\config([
			'force_server_vars'						=> 1,
			'server_protocol'						=> 'https://',
			'server_name'							=> 'example.com',
			'server_port'							=> 443,
			'script_path'							=> '/forum',
			'cookie_secure'							=> 1,
			'form_token_lifetime'					=> 7200,
			'form_token_sid_guests'					=> 0,
			'vinny_headermanager_enable'			=> 1,
			'vinny_headermanager_height'			=> 150,
			'vinny_headermanager_border_radius'		=> 8,
			'vinny_headermanager_clickable'			=> 1,
			'vinny_headermanager_show_logo'			=> 1,
			'vinny_headermanager_show_sitename'		=> 1,
			'vinny_headermanager_show_sitedesc'		=> 0,
			'vinny_headermanager_show_search'		=> 1,
			'vinny_headermanager_center_elements'	=> 1,
			'vinny_headermanager_search_position'	=> 'right',
			'vinny_headermanager_enable_custom_logo' => 1,
			'vinny_headermanager_responsive_logo'	=> 1,
			'vinny_headermanager_custom_logo_img'	=> 'logo_abc.png',
			'vinny_headermanager_custom_logo_width'	=> 200,
			'vinny_headermanager_custom_logo_height' => 60,
		]);
		$this->db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$this->files_upload = $this->createMock(\phpbb\files\upload::class);
		$this->filesystem = $this->createMock(\phpbb\filesystem\filesystem_interface::class);
		$this->language = $this->createMock(\phpbb\language\language::class);
		$this->request = $this->createMock(\phpbb\request\request::class);
		$this->template = $this->createMock(\phpbb\template\template::class);
		$this->user = $this->createMock(\phpbb\user::class);

		$this->user->data = [
			'user_id'		=> 2,
			'user_form_salt' => 'test_salt',
		];
		$this->user->host = 'example.com';
		$this->user->lang = [
			'BACK_TO_PREV' => 'Back to previous page',
		];

		$this->language->method('lang')
			->willReturnArgument(0);

		// Populate globals required by phpBB core helpers (add_form_key, check_form_key, generate_board_url, adm_back_link)
		$config = $this->config;
		$request = $this->request;
		$template = $this->template;
		$user = $this->user;
		$phpbb_dispatcher = new \phpbb_mock_event_dispatcher();
	}

	protected function get_controller(): acp_controller
	{
		$controller = new acp_controller(
			$this->cache,
			$this->config,
			$this->db,
			$this->files_upload,
			$this->filesystem,
			$this->language,
			$this->request,
			$this->template,
			$this->user,
			$this->phpbb_root_path,
			$this->images_table,
			$this->forums_table
		);

		$controller->set_page_url('adm/index.php?i=-vinny-headermanager-acp-main_module');

		return $controller;
	}

	public function test_set_page_url_returns_self()
	{
		$controller = $this->get_controller();
		$this->assertSame($controller, $controller->set_page_url('adm/index.php?i=test'));
	}

	public function test_mode_settings_displays_current_config()
	{
		$this->language->expects($this->once())
			->method('add_lang')
			->with('headermanager', 'vinny/headermanager');

		$this->request->method('is_set_post')
			->with('submit')
			->willReturn(false);

		$assigned = null;
		$this->template->method('assign_vars')
			->willReturnCallback(function (array $vars) use (&$assigned) {
				if (isset($vars['U_ACTION']))
				{
					$assigned = $vars;
				}
			});

		$this->get_controller()->mode_settings();

		$this->assertIsArray($assigned);
		$this->assertTrue($assigned['S_HM_ENABLE']);
		$this->assertSame(150, $assigned['HM_HEIGHT']);
		$this->assertSame(8, $assigned['HM_BORDER_RADIUS']);
		$this->assertTrue($assigned['S_HM_CLICKABLE']);
		$this->assertFalse($assigned['S_HM_SHOW_SITEDESC']);
		$this->assertTrue($assigned['S_HM_CENTER_ELEMENTS']);
		$this->assertSame('right', $assigned['HM_SEARCH_POSITION']);
		$this->assertSame('adm/index.php?i=-vinny-headermanager-acp-main_module', $assigned['U_ACTION']);
	}

	public function test_mode_settings_invalid_form_key_triggers_warning()
	{
		$this->request->method('is_set_post')
			->willReturnCallback(function ($name) {
				return $name === 'submit';
			});

		$this->setExpectedTriggerError(E_USER_WARNING, 'FORM_INVALID');

		$this->get_controller()->mode_settings();
	}

	public function test_mode_logo_displays_preview_url()
	{
		$this->language->expects($this->once())
			->method('add_lang')
			->with('headermanager', 'vinny/headermanager');

		$this->request->method('variable')
			->willReturn('');

		$this->request->method('is_set_post')
			->willReturn(false);

		$assigned = null;
		$this->template->method('assign_vars')
			->willReturnCallback(function (array $vars) use (&$assigned) {
				if (isset($vars['U_ACTION']))
				{
					$assigned = $vars;
				}
			});

		$this->get_controller()->mode_logo();

		$this->assertIsArray($assigned);
		$this->assertTrue($assigned['S_HM_ENABLE_CUSTOM_LOGO']);
		$this->assertTrue($assigned['S_HM_RESPONSIVE_LOGO']);
		$this->assertSame('https://example.com/forum/images/headermanager/logo_abc.png', $assigned['HM_CUSTOM_LOGO_URL']);
		$this->assertSame(200, $assigned['HM_CUSTOM_LOGO_WIDTH']);
		$this->assertSame(60, $assigned['HM_CUSTOM_LOGO_HEIGHT']);
		$this->assertStringContainsString('action=delete_logo', $assigned['U_DELETE_LOGO']);
	}

	public function test_mode_images_lists_uploaded_banners()
	{
		$this->language->expects($this->once())
			->method('add_lang')
			->with('headermanager', 'vinny/headermanager');

		$this->request->method('variable')
			->willReturnCallback(function ($name, $default = '') {
				return $default;
			});

		$this->request->method('is_set_post')
			->willReturn(false);

		$this->db->expects($this->once())
			->method('sql_query')
			->willReturn('result_handle');

		$this->db->expects($this->exactly(2))
			->method('sql_fetchrow')
			->with('result_handle')
			->willReturnOnConsecutiveCalls(
				[
					'image_id'			=> 5,
					'image_filename'	=> 'banner_1.png',
					'image_title'		=> 'Main Banner',
					'image_type'		=> 'global',
					'upload_time'		=> 1700000000,
				],
				false
			);

		$this->db->expects($this->once())
			->method('sql_freeresult')
			->with('result_handle');

		$this->user->expects($this->once())
			->method('format_date')
			->with(1700000000)
			->willReturn('2023-11-14');

		$this->template->expects($this->once())
			->method('assign_block_vars')
			->with('images', $this->callback(function (array $vars) {
				return $vars['ID'] === 5
					&& $vars['FILENAME'] === 'banner_1.png'
					&& $vars['TITLE'] === 'Main Banner'
					&& $vars['TYPE'] === 'global'
					&& $vars['DATE'] === '2023-11-14'
					&& $vars['URL'] === 'https://example.com/forum/images/headermanager/banner_1.png';
			}));

		$this->get_controller()->mode_images();
	}

	public function test_mode_forums_lists_forums_with_assigned_banner()
	{
		$this->language->expects($this->once())
			->method('add_lang')
			->with('headermanager', 'vinny/headermanager');

		$this->request->method('is_set_post')
			->willReturn(false);

		$this->db->expects($this->exactly(3))
			->method('sql_query')
			->willReturnOnConsecutiveCalls('res_images', 'res_assigned', 'res_forums');

		$this->db->method('sql_fetchrow')
			->willReturnOnConsecutiveCalls(
				[
					'image_id'			=> 7,
					'image_filename'	=> 'forum_banner.jpg',
					'image_title'		=> 'News',
					'image_type'		=> 'forum',
				],
				false,
				[
					'forum_id'	=> 2,
					'image_id'	=> 7,
				],
				false,
				[
					'forum_id'		=> 2,
					'forum_name'	=> 'Announcements',
					'parent_id'		=> 0,
					'left_id'		=> 1,
					'right_id'		=> 2,
				],
				false
			);

		$this->db->expects($this->exactly(3))
			->method('sql_freeresult');

		$this->template->expects($this->once())
			->method('assign_block_vars')
			->with('forums', $this->callback(function (array $vars) {
				return $vars['FORUM_ID'] === 2
					&& $vars['FORUM_NAME'] === 'Announcements'
					&& $vars['IMAGE_ID'] === 7
					&& $vars['CURRENT_IMG_URL'] === 'https://example.com/forum/images/headermanager/forum_banner.jpg'
					&& count($vars['OPTIONS']) === 1
					&& $vars['OPTIONS'][0]['SELECTED'] === true;
			}));

		$this->get_controller()->mode_forums();
	}
}
