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
	// General settings
	'HEADERMANAGER_SETTINGS_EXPLAIN'	=> 'Configure as opções gerais do cabeçalho, dimensões do banner de fundo, visibilidade dos elementos e alinhamento.',
	'HM_GENERAL_SETTINGS'				=> 'Configurações gerais do cabeçalho',
	'HM_ENABLE'							=> 'Ativar Header Manager',
	'HM_ENABLE_EXPLAIN'					=> 'Ativa ou desativa os recursos de personalização do cabeçalho.',
	'HM_HEIGHT'							=> 'Altura mínima do cabeçalho',
	'HM_HEIGHT_EXPLAIN'					=> 'Define a altura mínima do cabeçalho em pixels.',
	'HM_BORDER_RADIUS'					=> 'Raio da borda do cabeçalho',
	'HM_BORDER_RADIUS_EXPLAIN'			=> 'Define o arredondamento dos cantos em pixels. Um único valor é aplicado aos quatro cantos.',
	'HM_CLICKABLE'						=> 'Tornar todo o cabeçalho clicável',
	'HM_CLICKABLE_EXPLAIN'				=> 'Permite clicar em qualquer área do fundo do cabeçalho para voltar ao índice do fórum.',

	// Custom logo settings
	'HEADERMANAGER_LOGO_EXPLAIN'		=> 'Envie e configure um logotipo personalizado para substituir o logotipo padrão do fórum.',
	'HM_CUSTOM_LOGO_SETTINGS'			=> 'Configuração do logotipo personalizado',
	'HM_ENABLE_CUSTOM_LOGO'				=> 'Ativar logotipo personalizado',
	'HM_ENABLE_CUSTOM_LOGO_EXPLAIN'		=> 'Substitui o logotipo padrão do fórum pela imagem personalizada enviada.',
	'HM_ENABLE_RESPONSIVE_LOGO'			=> 'Exibir logotipo personalizado em dispositivos móveis',
	'HM_ENABLE_RESPONSIVE_LOGO_EXPLAIN'	=> 'Define se o logotipo personalizado será exibido em telas menores. Quando ativado, o logotipo é redimensionado proporcionalmente.',
	'HM_CUSTOM_LOGO_UPLOAD'				=> 'Enviar logotipo personalizado',
	'HM_CUSTOM_LOGO_UPLOAD_EXPLAIN'		=> 'Selecione um arquivo de imagem (PNG, JPG, JPEG, GIF ou WEBP) do seu dispositivo.',
	'HM_CUSTOM_LOGO_WIDTH'				=> 'Largura do logotipo personalizado',
	'HM_CUSTOM_LOGO_WIDTH_EXPLAIN'		=> 'Define uma largura fixa para o logotipo em pixels. Deixe 0 para usar a largura original da imagem.',
	'HM_CUSTOM_LOGO_HEIGHT'				=> 'Altura do logotipo personalizado',
	'HM_CUSTOM_LOGO_HEIGHT_EXPLAIN'		=> 'Define uma altura fixa para o logotipo em pixels. Deixe 0 para usar a altura original da imagem.',
	'HM_CURRENT_LOGO'					=> 'Logotipo personalizado atual',
	'HM_DELETE_LOGO'					=> 'Excluir logotipo',
	'HM_LOGO_DELETED_SUCCESS'			=> 'O logotipo personalizado foi excluído.',
	'HM_LOGO_DELETE_CONFIRM'			=> 'Tem certeza de que deseja excluir o logotipo personalizado?',
	'HM_LOGO_SETTINGS_SAVED'			=> 'As configurações do logotipo personalizado foram salvas.',

	// Element visibility
	'HM_ELEMENT_VISIBILITY'				=> 'Visibilidade dos elementos',
	'HM_SHOW_LOGO'						=> 'Exibir logotipo do site',
	'HM_SHOW_LOGO_EXPLAIN'				=> 'Exibe ou oculta a imagem do logotipo no cabeçalho.',
	'HM_SHOW_SITENAME'					=> 'Exibir nome do site',
	'HM_SHOW_SITENAME_EXPLAIN'			=> 'Exibe ou oculta o título principal do site no cabeçalho.',
	'HM_SHOW_SITEDESC'					=> 'Exibir descrição do site',
	'HM_SHOW_SITEDESC_EXPLAIN'			=> 'Exibe ou oculta o subtítulo de descrição do site no cabeçalho.',
	'HM_SHOW_SEARCH'					=> 'Exibir caixa de pesquisa',
	'HM_SHOW_SEARCH_EXPLAIN'			=> 'Exibe ou oculta o campo de pesquisa no cabeçalho.',

	// Alignment settings
	'HM_ALIGNMENT_SETTINGS'				=> 'Configurações de alinhamento',
	'HM_CENTER_ELEMENTS'				=> 'Centralizar elementos do cabeçalho',
	'HM_CENTER_ELEMENTS_EXPLAIN'		=> 'Centraliza horizontal e verticalmente todos os elementos do cabeçalho (logotipo, nome do site, descrição e caixa de pesquisa).',
	'HM_SEARCH_POSITION'				=> 'Posição da caixa de pesquisa',
	'HM_SEARCH_POSITION_EXPLAIN'		=> 'Define o alinhamento horizontal da caixa de pesquisa dentro do banner do cabeçalho.',
	'HM_SEARCH_POS_DEFAULT'				=> 'Padrão',
	'HM_SEARCH_POS_LEFT'				=> 'Esquerda',
	'HM_SEARCH_POS_CENTER'				=> 'Centro',
	'HM_SEARCH_POS_RIGHT'				=> 'Direita',

	// Header background banners
	'HEADERMANAGER_IMAGES_EXPLAIN'		=> 'Envie e gerencie imagens de fundo do cabeçalho armazenadas em images/headermanager/.',
	'HM_UPLOAD_IMAGE'					=> 'Enviar nova imagem',
	'HM_UPLOAD_IMAGE_EXPLAIN'			=> 'Selecione um arquivo de imagem (PNG, JPG, JPEG, GIF ou WEBP) do seu dispositivo.',
	'HM_IMAGE_TITLE'					=> 'Título da imagem',
	'HM_IMAGE_TITLE_EXPLAIN'			=> 'Rótulo descritivo opcional para identificar esta imagem de cabeçalho.',
	'HM_IMAGE_TYPE'						=> 'Tipo de banner',
	'HM_IMAGE_TYPE_EXPLAIN'				=> 'Escolha se este banner será usado na rotação global aleatória ou atribuído a fóruns específicos.',
	'HM_IMAGE_TYPE_GLOBAL'				=> 'Banner global aleatório',
	'HM_IMAGE_TYPE_FORUM'				=> 'Banner específico de fórum',

	'HM_NO_IMAGES_UPLOADED'				=> 'Nenhuma imagem enviada ainda.',
	'HM_UPLOADED_IMAGES'				=> 'Imagens de cabeçalho enviadas',
	'HM_PREVIEW'						=> 'Prévia',
	'HM_FILENAME'						=> 'Nome do arquivo',
	'HM_TITLE'							=> 'Título',
	'HM_TYPE'							=> 'Tipo',
	'HM_UPLOAD_DATE'					=> 'Data de envio',
	'HM_DELETE'							=> 'Excluir',

	'HM_IMAGE_UPLOADED_SUCCESS'			=> 'A imagem foi enviada.',
	'HM_IMAGE_DELETED_SUCCESS'			=> 'A imagem de cabeçalho foi excluída.',
	'HM_IMAGE_DELETE_CONFIRM'			=> 'Tem certeza de que deseja excluir esta imagem de cabeçalho?',
	'HM_ERROR_NO_FILE'					=> 'Selecione um arquivo de imagem válido para enviar.',
	'HM_ERROR_FILE_MOVE'				=> 'Não foi possível mover o arquivo enviado para images/headermanager/.',

	// Forum images
	'HEADERMANAGER_FORUMS_EXPLAIN'		=> 'Atribua imagens de fundo específicas a fóruns, subfóruns ou categorias individuais.',
	'HM_FORUM_NAME'						=> 'Nome do fórum',
	'HM_ASSIGNED_IMAGE'					=> 'Imagem de cabeçalho atribuída',
	'HM_USE_GLOBAL'						=> '-- Usar banner global aleatório --',
	'HM_FORUM_SAVED_SUCCESS'			=> 'As atribuições de imagem por fórum foram salvas.',
	'HM_SETTINGS_SAVED'					=> 'As configurações do Header Manager foram salvas.',
]);
