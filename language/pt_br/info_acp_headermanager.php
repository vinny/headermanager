<?php
/**
*
* Header & Logo Manager extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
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
	'ACP_HEADERMANAGER_TITLE'	=> 'Header & Logo Manager',
	'HEADERMANAGER_SETTINGS'	=> 'Configurações gerais',
	'HEADERMANAGER_LOGO'		=> 'Logotipo personalizado',
	'HEADERMANAGER_IMAGES'		=> 'Banners de fundo do cabeçalho',
	'HEADERMANAGER_FORUMS'		=> 'Imagens de cabeçalho por fórum',
]);
