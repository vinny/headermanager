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
	// General settings
	'HEADERMANAGER_SETTINGS_EXPLAIN'	=> 'Configure los ajustes generales de cabecera, el tamaño del banner de fondo, la visibilidad de los elementos y la alineación.',
	'HM_GENERAL_SETTINGS'				=> 'Configuración general de cabecera',
	'HM_ENABLE'							=> 'Activar Header Manager',
	'HM_ENABLE_EXPLAIN'					=> 'Active o desactive las funciones de personalización de cabecera.',
	'HM_HEIGHT'							=> 'Altura mínima de la barra de cabecera',
	'HM_HEIGHT_EXPLAIN'					=> 'Establezca la altura mínima del contenedor de cabecera en píxeles.',
	'HM_BORDER_RADIUS'					=> 'Radio del borde de la barra de cabecera',
	'HM_BORDER_RADIUS_EXPLAIN'			=> 'Establezca el valor de las esquinas redondeadas en píxeles. Un único número se aplica a las cuatro esquinas.',
	'HM_CLICKABLE'						=> 'Hacer que toda la barra de cabecera sea clicable',
	'HM_CLICKABLE_EXPLAIN'				=> 'Permite hacer clic en cualquier punto del fondo de cabecera para volver al índice del foro.',

	// Custom logo settings
	'HEADERMANAGER_LOGO_EXPLAIN'		=> 'Suba y configure un logo personalizado para sustituir el logo predeterminado del foro.',
	'HM_CUSTOM_LOGO_SETTINGS'			=> 'Configuración del logo personalizado',
	'HM_ENABLE_CUSTOM_LOGO'				=> 'Habilitar logo personalizado',
	'HM_ENABLE_CUSTOM_LOGO_EXPLAIN'		=> 'Sustituya el logo predeterminado del foro por una imagen de logo personalizada que haya subido.',
	'HM_ENABLE_RESPONSIVE_LOGO'			=> 'Mostrar logo personalizado en dispositivos móviles',
	'HM_ENABLE_RESPONSIVE_LOGO_EXPLAIN'	=> 'Elija si desea mostrar el logo personalizado en las vistas para dispositivos móviles. Si se habilita, el logo se reducirá automáticamente de forma proporcional sin perder calidad.',
	'HM_CUSTOM_LOGO_UPLOAD'				=> 'Subir logo personalizado',
	'HM_CUSTOM_LOGO_UPLOAD_EXPLAIN'		=> 'Seleccione un archivo de imagen de logo (PNG, JPG, JPEG, GIF, WEBP) de su dispositivo.',
	'HM_CUSTOM_LOGO_WIDTH'				=> 'Ancho del logo personalizado',
	'HM_CUSTOM_LOGO_WIDTH_EXPLAIN'		=> 'Establezca el ancho exacto del logo en píxeles. Deje el valor en 0 para mantener el ancho original de la imagen.',
	'HM_CUSTOM_LOGO_HEIGHT'				=> 'Altura del logo personalizado',
	'HM_CUSTOM_LOGO_HEIGHT_EXPLAIN'		=> 'Establezca la altura del logo de forma explícita en píxeles. Deje el valor en 0 para mantener la altura original de la imagen.',
	'HM_CURRENT_LOGO'					=> 'Logo personalizado actual',
	'HM_DELETE_LOGO'					=> 'Eliminar logo',
	'HM_LOGO_DELETED_SUCCESS'			=> 'Se ha eliminado la imagen del logo personalizado.',
	'HM_LOGO_DELETE_CONFIRM'			=> '¿Está seguro de que desea eliminar la imagen del logo personalizado?',
	'HM_LOGO_SETTINGS_SAVED'			=> 'Se han guardado los ajustes del logo personalizado.',

	// Element visibility
	'HM_ELEMENT_VISIBILITY'				=> 'Visibilidad de los elementos',
	'HM_SHOW_LOGO'						=> 'Mostrar el logo del sitio',
	'HM_SHOW_LOGO_EXPLAIN'				=> 'Mostrar u ocultar la imagen del logo del sitio en la barra de cabecera.',
	'HM_SHOW_SITENAME'					=> 'Mostrar el nombre del sitio',
	'HM_SHOW_SITENAME_EXPLAIN'			=> 'Mostrar u ocultar el título principal del sitio en la barra de cabecera.',
	'HM_SHOW_SITEDESC'					=> 'Mostrar la descripción del sitio',
	'HM_SHOW_SITEDESC_EXPLAIN'			=> 'Mostrar u ocultar el subtítulo de la descripción del sitio en la barra de cabecera.',
	'HM_SHOW_SEARCH'					=> 'Mostrar el cuadro de búsqueda',
	'HM_SHOW_SEARCH_EXPLAIN'			=> 'Mostrar u ocultar el cuadro de búsqueda de la barra de cabecera.',

	// Alignment settings
	'HM_ALIGNMENT_SETTINGS'				=> 'Ajustes de alineación',
	'HM_CENTER_ELEMENTS'				=> 'Centrar elementos de cabecera',
	'HM_CENTER_ELEMENTS_EXPLAIN'		=> 'Alinee al centro todos los elementos de cabecera (logo, nombre del sitio, descripción del sitio y cuadro de búsqueda) tanto horizontal como verticalmente.',
	'HM_SEARCH_POSITION'				=> 'Posición del cuadro de búsqueda',
	'HM_SEARCH_POSITION_EXPLAIN'		=> 'Establezca la alineación horizontal del cuadro de búsqueda dentro del banner de cabecera.',
	'HM_SEARCH_POS_DEFAULT'				=> 'Predeterminado',
	'HM_SEARCH_POS_LEFT'				=> 'Izquierda',
	'HM_SEARCH_POS_CENTER'				=> 'Centro',
	'HM_SEARCH_POS_RIGHT'				=> 'Derecha',

	// Header background banners
	'HEADERMANAGER_IMAGES_EXPLAIN'		=> 'Subir y gestionar las imágenes de fondo de cabecera almacenadas en images/headermanager/.',
	'HM_UPLOAD_IMAGE'					=> 'Subir una nueva imagen',
	'HM_UPLOAD_IMAGE_EXPLAIN'			=> 'Seleccione un archivo de imagen (PNG, JPG, JPEG, GIF, WEBP) de su dispositivo.',
	'HM_IMAGE_TITLE'					=> 'Título de la imagen',
	'HM_IMAGE_TITLE_EXPLAIN'			=> 'Etiqueta descriptiva opcional para esta imagen de cabecera.',
	'HM_IMAGE_TYPE'						=> 'Tipo de banner',
	'HM_IMAGE_TYPE_EXPLAIN'				=> 'Seleccione si este banner se destinará a la rotación aleatoria global o a una asignación específica para un foro.',
	'HM_IMAGE_TYPE_GLOBAL'				=> 'Banner aleatorio global',
	'HM_IMAGE_TYPE_FORUM'				=> 'Banner específico del foro',

	'HM_NO_IMAGES_UPLOADED'				=> 'Aún no se han subido imágenes.',
	'HM_UPLOADED_IMAGES'				=> 'Imágenes de cabecera subidas',
	'HM_PREVIEW'						=> 'Vista previa',
	'HM_FILENAME'						=> 'Nombre de archivo',
	'HM_TITLE'							=> 'Título',
	'HM_TYPE'							=> 'Tipo',
	'HM_UPLOAD_DATE'					=> 'Fecha de subida',
	'HM_DELETE'							=> 'Eliminar',

	'HM_IMAGE_UPLOADED_SUCCESS'			=> 'La imagen se ha subido.',
	'HM_IMAGE_DELETED_SUCCESS'			=> 'Se ha eliminado la imagen de cabecera.',
	'HM_IMAGE_DELETE_CONFIRM'			=> '¿Está seguro de que desea eliminar esta imagen de cabecera?',
	'HM_ERROR_NO_FILE'					=> 'Seleccione un archivo de imagen válido para subirlo.',
	'HM_ERROR_FILE_MOVE'				=> 'No se pudo mover el archivo subido a images/headermanager/.',

	// Forum images
	'HEADERMANAGER_FORUMS_EXPLAIN'		=> 'Asigne imágenes de fondo de cabecera específicas a foros, subforos o categorías individuales.',
	'HM_FORUM_NAME'						=> 'Nombre del foro',
	'HM_ASSIGNED_IMAGE'					=> 'Imagen de cabecera asignada',
	'HM_USE_GLOBAL'						=> '-- Utilizar un banner global aleatorio --',
	'HM_FORUM_SAVED_SUCCESS'			=> 'Se han guardado las asignaciones de imágenes del foro.',
	'HM_SETTINGS_SAVED'					=> 'Se ha guardado la configuración de Header Manager.',
]);
