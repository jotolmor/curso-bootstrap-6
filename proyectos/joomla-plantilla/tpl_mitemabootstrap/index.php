<?php

/**
 * Mi Tema Bootstrap: plantilla principal.
 *
 * @license GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

/** @var Joomla\CMS\Document\HtmlDocument $this */

$app = Factory::getApplication();

// Todo lo declarado en joomla.asset.json, de una vez.
$this->getWebAssetManager()->usePreset('template.mitemabootstrap');

$this->setMetaData('viewport', 'width=device-width, initial-scale=1');
$this->addHeadLink(Uri::root(true) . '/media/templates/site/mitemabootstrap/images/favicon.svg', 'icon', 'rel', ['type' => 'image/svg+xml']);

// Atajo para escapar texto antes de imprimirlo.
$e = static fn ($texto): string => htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');

// ¿Estamos en la portada? El menú activo es el predeterminado Y se pide justo lo que él apunta.
$menu      = $app->getMenu();
$activo    = $menu->getActive();
$inicio    = $menu->getDefault($app->getLanguage()->getTag());
$esPortada = $activo && $inicio && $activo->id == $inicio->id;

if ($esPortada) {
    foreach (['option', 'view', 'id'] as $clave) {
        $pedido  = $app->getInput()->getString($clave, '');
        $delMenu = (string) ($activo->query[$clave] ?? '');

        // (int) para el id: puede llegar como "5:mi-alias".
        if ($delMenu !== '' && ($clave === 'id' ? (int) $pedido !== (int) $delMenu : $pedido !== $delMenu)) {
            $esPortada = false;
        }
    }
}

$nombreSitio = $this->params->get('siteTitle') ?: $app->get('sitename');
$logo        = $this->params->get('logoFile');
$demo        = (int) $this->params->get('demoContent', 1) === 1;
$conLateral  = $this->countModules('sidebar', true);
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
  <jdoc:include type="metas" />
  <jdoc:include type="styles" />
  <jdoc:include type="scripts" />
</head>
<body class="<?php echo $esPortada ? 'es-portada' : 'es-interior'; ?>">

  <a class="visually-hidden-focusable btn-solid theme-inverse m-2" href="#contenido"><?php echo Text::_('TPL_MITEMABOOTSTRAP_SKIP'); ?></a>

  <header class="sticky-top border-bottom cabecera-sitio">
    <nav class="navbar lg:navbar-expand" aria-label="<?php echo Text::_('TPL_MITEMABOOTSTRAP_NAV_MAIN'); ?>">
      <div class="container gap-2">
        <a class="navbar-brand fw-bold fs-xl" href="<?php echo $e(Uri::base()); ?>">
          <?php if ($logo) : ?>
            <img class="logo-sitio" src="<?php echo $e(HTMLHelper::cleanImageURL($logo)->url); ?>" alt="<?php echo $e($nombreSitio); ?>">
          <?php else : ?>
            <span aria-hidden="true">🥖</span> <?php echo $e($nombreSitio); ?>
          <?php endif; ?>
        </a>

        <dialog class="drawer drawer-end" id="menuPrincipal" aria-label="<?php echo Text::_('TPL_MITEMABOOTSTRAP_MENU'); ?>">
          <div class="drawer-header">
            <h2 class="drawer-title fs-lg"><?php echo Text::_('TPL_MITEMABOOTSTRAP_MENU'); ?></h2>
            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="<?php echo Text::_('TPL_MITEMABOOTSTRAP_CLOSE'); ?>"></button>
          </div>
          <div class="drawer-body">
            <?php if ($this->countModules('menu', true)) : ?>
              <div class="ms-auto"><jdoc:include type="modules" name="menu" style="none" /></div>
            <?php else : ?>
              <ul class="nav navbar-nav ms-auto">
                <?php foreach (['servicios' => 'SERVICES', 'galeria' => 'GALLERY', 'preguntas' => 'FAQ', 'contacto' => 'CONTACT'] as $ancla => $clave) : ?>
                  <li class="nav-item"><a class="nav-link" href="<?php echo ($esPortada ? '' : $e(Uri::base())) . '#' . $ancla; ?>"><?php echo Text::_('TPL_MITEMABOOTSTRAP_' . $clave); ?></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        </dialog>

        <button class="btn-icon navbar-toggler ms-auto" type="button" data-bs-toggle="drawer" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-label="<?php echo Text::_('TPL_MITEMABOOTSTRAP_OPEN_MENU'); ?>">
          <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
      </div>
    </nav>
  </header>

  <main id="contenido">
    <div class="container"><jdoc:include type="message" /></div>

    <?php if ($esPortada) : ?>
      <?php
      // Si una posición tiene módulos, mandan ellos; si no, se pinta el ejemplo de partials/.
      $secciones = ['hero' => '', 'servicios' => '', 'galeria' => 'bg-1', 'preguntas' => '', 'contacto' => 'bg-1'];

      foreach ($secciones as $nombre => $fondo) :
          if ($this->countModules($nombre, true)) : ?>
            <section class="py-12 <?php echo $fondo; ?>" id="<?php echo $nombre === 'hero' ? 'inicio' : $nombre; ?>">
              <div class="container"><jdoc:include type="modules" name="<?php echo $nombre; ?>" style="none" /></div>
            </section>
          <?php elseif ($demo) :
              require __DIR__ . '/partials/' . $nombre . '.php';
          endif;
      endforeach; ?>
    <?php endif; ?>

    <?php if (!$esPortada || (int) $this->params->get('componentHome', 0) === 1) : ?>
      <div class="container py-8">
        <div class="row g-8">
          <div class="<?php echo $conLateral ? 'lg:col-8' : 'col-12'; ?>">
            <jdoc:include type="modules" name="main-top" style="html5" />
            <jdoc:include type="component" />
            <jdoc:include type="modules" name="main-bottom" style="html5" />
          </div>
          <?php if ($conLateral) : ?>
            <aside class="lg:col-4"><jdoc:include type="modules" name="sidebar" style="html5" /></aside>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </main>

  <footer class="py-8 border-top">
    <div class="container d-flex flex-column md:flex-row justify-content-between gap-3">
      <p class="mb-0 fg-2">© <span id="anio"><?php echo date('Y'); ?></span> <?php echo $e($this->params->get('footerText') ?: $nombreSitio); ?></p>
      <?php if ($this->countModules('footer', true)) : ?>
        <div><jdoc:include type="modules" name="footer" style="none" /></div>
      <?php endif; ?>
    </div>
  </footer>

  <jdoc:include type="modules" name="debug" style="none" />
</body>
</html>
