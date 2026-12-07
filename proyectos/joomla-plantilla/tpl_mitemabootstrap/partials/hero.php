<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

// $e viene de index.php. Cada texto: lo escrito en las opciones o, si está vacío, el del idioma.
$imagen = $this->params->get('heroImage');
$imagen = $imagen ? HTMLHelper::cleanImageURL($imagen)->url : 'https://picsum.photos/seed/panaderia/800/600';
?>
    <section class="hero py-12" id="inicio" aria-labelledby="titulo-hero">
      <div class="container py-8">
        <div class="row g-8 align-items-center">
          <div class="lg:col-6">
            <p class="badge badge-subtle theme-primary mb-3"><?php echo $e($this->params->get('heroBadge') ?: Text::_('TPL_MITEMABOOTSTRAP_HERO_BADGE')); ?></p>
            <h1 class="fs-5xl fw-bold lh-1 mb-4" id="titulo-hero"><?php echo $e($this->params->get('heroTitle') ?: Text::_('TPL_MITEMABOOTSTRAP_HERO_TITLE')); ?></h1>
            <p class="fs-lg fg-2 mb-5"><?php echo $e($this->params->get('heroText') ?: Text::_('TPL_MITEMABOOTSTRAP_HERO_TEXT')); ?></p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn-solid theme-primary btn-lg" href="#contacto"><?php echo $e($this->params->get('heroButton') ?: Text::_('TPL_MITEMABOOTSTRAP_HERO_BUTTON')); ?></a>
              <a class="btn-outline theme-secondary btn-lg" href="#servicios"><?php echo Text::_('TPL_MITEMABOOTSTRAP_HERO_MORE'); ?></a>
            </div>
          </div>
          <div class="lg:col-6">
            <img class="img-fluid rounded-7 shadow-lg" src="<?php echo $e($imagen); ?>" width="800" height="600" alt="<?php echo $e($this->params->get('heroImageAlt') ?: Text::_('TPL_MITEMABOOTSTRAP_HERO_ALT')); ?>" fetchpriority="high">
          </div>
        </div>
      </div>
    </section>
