<?php
/**
*
* Header & Logo Manager extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 Vinny <https://github.com/vinny>
* @license GNU General Public License, version 2 (GPL-2.0)
*
* Language: French [fr]
* Translators: Fred rimbert (https://forums.caforum.fr) (1.0.0) (10.2026)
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

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
//
// Some characters you may want to copy&paste:
// ’ « » “ ” …
//

$lang = array_merge($lang, [
	// General settings
	'HEADERMANAGER_SETTINGS_EXPLAIN'	=> 'Configurez les paramètres généraux de l’en-tête, les dimensions des bannières d’arrière-plan, la visibilité des éléments et leur alignement.',
	'HM_GENERAL_SETTINGS'				=> 'Paramètres généraux de l’en-tête',
	'HM_ENABLE'							=> 'Activer Header Manager',
	'HM_ENABLE_EXPLAIN'					=> 'Active ou désactive les fonctionnalités de personnalisation de l’en-tête.',
	'HM_HEIGHT'							=> 'Hauteur minimale de la barre d’en-tête',
	'HM_HEIGHT_EXPLAIN'					=> 'Définissez la hauteur minimale du conteneur de l’en-tête en pixels.',
	'HM_BORDER_RADIUS'					=> 'Rayon des bordures de la barre d’en-tête',
	'HM_BORDER_RADIUS_EXPLAIN'			=> 'Définissez l’arrondi des angles en pixels. Une seule valeur s’applique aux quatre angles.',
	'HM_CLICKABLE'						=> 'Rendre toute la barre d’en-tête cliquable',
	'HM_CLICKABLE_EXPLAIN'				=> 'Permet de cliquer n’importe où sur l’arrière-plan de l’en-tête pour revenir à l’index du forum.',

	// Custom logo settings
	'HEADERMANAGER_LOGO_EXPLAIN'		=> 'Téléversez et configurez un logo personnalisé pour remplacer le logo par défaut du forum.',
	'HM_CUSTOM_LOGO_SETTINGS'			=> 'Configuration du logo personnalisé',
	'HM_ENABLE_CUSTOM_LOGO'				=> 'Activer le logo personnalisé',
	'HM_ENABLE_CUSTOM_LOGO_EXPLAIN'		=> 'Remplace le logo par défaut du forum par une image de logo personnalisée téléversée.',
	'HM_ENABLE_RESPONSIVE_LOGO'			=> 'Afficher le logo personnalisé sur les appareils mobiles',
	'HM_ENABLE_RESPONSIVE_LOGO_EXPLAIN'	=> 'Choisissez d’afficher ou non le logo personnalisé sur les écrans mobiles. Si cette option est activée, le logo sera automatiquement réduit proportionnellement sans perte de qualité.',
	'HM_CUSTOM_LOGO_UPLOAD'				=> 'Téléverser un logo personnalisé',
	'HM_CUSTOM_LOGO_UPLOAD_EXPLAIN'		=> 'Sélectionnez sur votre appareil un fichier image de logo (PNG, JPG, JPEG, GIF, WEBP).',
	'HM_CUSTOM_LOGO_WIDTH'				=> 'Largeur du logo personnalisé',
	'HM_CUSTOM_LOGO_WIDTH_EXPLAIN'		=> 'Définissez la largeur exacte du logo en pixels. Laissez 0 pour conserver la largeur originale de l’image.',
	'HM_CUSTOM_LOGO_HEIGHT'				=> 'Hauteur du logo personnalisé',
	'HM_CUSTOM_LOGO_HEIGHT_EXPLAIN'		=> 'Définissez la hauteur exacte du logo en pixels. Laissez 0 pour conserver la hauteur originale de l’image.',
	'HM_CURRENT_LOGO'					=> 'Logo personnalisé actuel',
	'HM_DELETE_LOGO'					=> 'Supprimer le logo',
	'HM_LOGO_DELETED_SUCCESS'			=> 'L’image du logo personnalisé a été supprimée.',
	'HM_LOGO_DELETE_CONFIRM'			=> 'Voulez-vous vraiment supprimer l’image du logo personnalisé ?',
	'HM_LOGO_SETTINGS_SAVED'			=> 'Les paramètres du logo personnalisé ont été enregistrés.',

	// Element visibility
	'HM_ELEMENT_VISIBILITY'				=> 'Visibilité des éléments',
	'HM_SHOW_LOGO'						=> 'Afficher le logo du site',
	'HM_SHOW_LOGO_EXPLAIN'				=> 'Affiche ou masque l’image du logo du site dans la barre d’en-tête.',
	'HM_SHOW_SITENAME'					=> 'Afficher le nom du site',
	'HM_SHOW_SITENAME_EXPLAIN'			=> 'Affiche ou masque le nom principal du site dans la barre d’en-tête.',
	'HM_SHOW_SITEDESC'					=> 'Afficher la description du site',
	'HM_SHOW_SITEDESC_EXPLAIN'			=> 'Affiche ou masque le sous-titre contenant la description du site dans la barre d’en-tête.',
	'HM_SHOW_SEARCH'					=> 'Afficher le champ de recherche',
	'HM_SHOW_SEARCH_EXPLAIN'			=> 'Affiche ou masque le champ de recherche de l’en-tête.',

	// Alignment settings
	'HM_ALIGNMENT_SETTINGS'				=> 'Paramètres d’alignement',
	'HM_CENTER_ELEMENTS'				=> 'Centrer les éléments de l’en-tête',
	'HM_CENTER_ELEMENTS_EXPLAIN'		=> 'Centre horizontalement et verticalement tous les éléments de l’en-tête (logo, nom du site, description du site et champ de recherche).',
	'HM_SEARCH_POSITION'				=> 'Position du champ de recherche',
	'HM_SEARCH_POSITION_EXPLAIN'		=> 'Définissez l’alignement horizontal du champ de recherche dans la bannière d’en-tête.',
	'HM_SEARCH_POS_DEFAULT'				=> 'Par défaut',
	'HM_SEARCH_POS_LEFT'				=> 'À gauche',
	'HM_SEARCH_POS_CENTER'				=> 'Au centre',
	'HM_SEARCH_POS_RIGHT'				=> 'À droite',

	// Header background banners
	'HEADERMANAGER_IMAGES_EXPLAIN'		=> 'Téléversez et gérez les images d’arrière-plan de l’en-tête stockées dans images/headermanager/.',
	'HM_UPLOAD_IMAGE'					=> 'Téléverser une nouvelle image',
	'HM_UPLOAD_IMAGE_EXPLAIN'			=> 'Sélectionnez sur votre appareil un fichier image (PNG, JPG, JPEG, GIF, WEBP).',
	'HM_IMAGE_TITLE'					=> 'Titre de l’image',
	'HM_IMAGE_TITLE_EXPLAIN'			=> 'Libellé descriptif facultatif pour cette image d’en-tête.',
	'HM_IMAGE_TYPE'						=> 'Type de bannière',
	'HM_IMAGE_TYPE_EXPLAIN'				=> 'Choisissez si cette bannière doit être utilisée dans la rotation aléatoire globale ou attribuée à un forum spécifique.',
	'HM_IMAGE_TYPE_GLOBAL'				=> 'Bannière aléatoire globale',
	'HM_IMAGE_TYPE_FORUM'				=> 'Bannière spécifique à un forum',

	'HM_NO_IMAGES_UPLOADED'				=> 'Aucune image n’a encore été téléversée.',
	'HM_UPLOADED_IMAGES'				=> 'Images d’en-tête téléversées',
	'HM_PREVIEW'						=> 'Aperçu',
	'HM_FILENAME'						=> 'Nom du fichier',
	'HM_TITLE'							=> 'Titre',
	'HM_TYPE'							=> 'Type',
	'HM_UPLOAD_DATE'					=> 'Date de téléversement',
	'HM_DELETE'							=> 'Supprimer',

	'HM_IMAGE_UPLOADED_SUCCESS'			=> 'L’image a été téléversée.',
	'HM_IMAGE_DELETED_SUCCESS'			=> 'L’image d’en-tête a été supprimée.',
	'HM_IMAGE_DELETE_CONFIRM'			=> 'Voulez-vous vraiment supprimer cette image d’en-tête ?',
	'HM_ERROR_NO_FILE'					=> 'Veuillez sélectionner un fichier image valide à téléverser.',
	'HM_ERROR_FILE_MOVE'				=> 'Impossible de déplacer le fichier téléversé vers images/headermanager/.',

	// Forum images
	'HEADERMANAGER_FORUMS_EXPLAIN'		=> 'Attribuez des images d’arrière-plan d’en-tête à des forums, sous-forums ou catégories spécifiques.',
	'HM_FORUM_NAME'						=> 'Nom du forum',
	'HM_ASSIGNED_IMAGE'					=> 'Image d’en-tête attribuée',
	'HM_USE_GLOBAL'						=> '-- Utiliser une bannière globale aléatoire --',
	'HM_FORUM_SAVED_SUCCESS'			=> 'Les attributions d’images aux forums ont été enregistrées.',
	'HM_SETTINGS_SAVED'					=> 'Les paramètres de Header Manager ont été enregistrés.',
]);
