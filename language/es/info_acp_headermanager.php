<?php
/**
*
* Header & Logo Manager extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
* @Spanish translation by andares - https://www.phpbb-es.com/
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
	'ACP_HEADERMANAGER_TITLE'	=> 'Gestor de Cabeceras y Logos',
	'HEADERMANAGER_SETTINGS'	=> 'Configuración general',
	'HEADERMANAGER_LOGO'		=> 'Configuración de logos personalizados',
	'HEADERMANAGER_IMAGES'		=> 'Banners de fondo de cabecera',
	'HEADERMANAGER_FORUMS'		=> 'Imágenes de cabecera específicas para foros',
]);
