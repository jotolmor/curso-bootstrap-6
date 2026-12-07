<?php

/**
 * Override del artículo: versión resumida del diseño del núcleo.
 * No incluye iconos de edición, enlaces A/B/C, asociaciones de idioma ni avisos de "no publicado".
 *
 * @license GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;

/** @var \Joomla\Component\Content\Site\View\Article\HtmlView $this */

$item   = $this->item;
$params = $item->params;

// ¿Hay que enseñar el bloque de datos (autor, categoría, fechas...)?
$datos = $params->get('show_author') || $params->get('show_category') || $params->get('show_publish_date')
    || $params->get('show_create_date') || $params->get('show_modify_date')
    || $params->get('show_parent_category') || $params->get('show_hits');

// El plugin de navegación entre artículos decide dónde va su paginación.
$paginacion = !empty($item->pagination) ? $item->pagination : '';
$arriba     = $paginacion && !$item->paginationposition;
?>
<article class="com-content-article articulo">
  <?php if ($this->params->get('show_page_heading')) : ?>
    <h1 class="fs-4xl fw-bold"><?php echo $this->escape($this->params->get('page_heading')); ?></h1>
  <?php endif; ?>

  <?php if ($params->get('show_title')) : ?>
    <?php $h = $this->params->get('show_page_heading') ? 'h2' : 'h1'; ?>
    <<?php echo $h; ?> class="fs-4xl fw-bold"><?php echo $this->escape($item->title); ?></<?php echo $h; ?>>
  <?php endif; ?>

  <?php echo $item->event->afterDisplayTitle; ?>

  <?php if ($datos) : ?>
    <div class="fg-2 fs-sm"><?php echo LayoutHelper::render('joomla.content.info_block', ['item' => $item, 'params' => $params, 'position' => 'above']); ?></div>
  <?php endif; ?>

  <?php if ($params->get('show_tags', 1) && !empty($item->tags->itemTags)) : ?>
    <?php echo LayoutHelper::render('joomla.content.tags', $item->tags->itemTags); ?>
  <?php endif; ?>

  <?php echo $item->event->beforeDisplayContent; ?>

  <?php if ($params->get('access-view')) : ?>
    <?php echo LayoutHelper::render('joomla.content.full_image', $item); ?>
    <?php if ($arriba) { echo $paginacion; } ?>
    <?php if (!empty($item->toc)) { echo $item->toc; } ?>
    <?php // El texto es HTML del editor, filtrado al guardar según los filtros de texto: no se escapa. ?>
    <div class="cuerpo-articulo"><?php echo $item->text; ?></div>
    <?php if ($paginacion && !$arriba) { echo $paginacion; } ?>
  <?php elseif ($params->get('show_noauth')) : ?>
    <?php echo LayoutHelper::render('joomla.content.intro_image', $item); ?>
    <?php echo $item->introtext; ?>
    <p><a class="btn-outline theme-primary" href="<?php echo Route::_('index.php?option=com_users&view=login'); ?>"><?php echo Text::_('JLOGIN'); ?></a></p>
  <?php endif; ?>

  <?php echo $item->event->afterDisplayContent; ?>
</article>
