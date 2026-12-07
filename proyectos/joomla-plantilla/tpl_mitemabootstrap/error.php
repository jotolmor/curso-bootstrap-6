<?php

/**
 * Página de error (404, 403, 500...).
 *
 * @license GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

/** @var Joomla\CMS\Document\ErrorDocument $this */

$this->getWebAssetManager()->usePreset('template.mitemabootstrap');
$this->setMetaData('viewport', 'width=device-width, initial-scale=1');

$codigo = (int) $this->error->getCode();
$e      = static fn ($texto): string => htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
  <jdoc:include type="metas" />
  <jdoc:include type="styles" />
  <jdoc:include type="scripts" />
</head>
<body>
  <main class="container py-12 text-center">
    <p class="fs-6xl fw-bold fg-primary mb-2"><?php echo $codigo; ?></p>
    <h1 class="fs-3xl fw-bold"><?php echo Text::_($codigo === 404 ? 'TPL_MITEMABOOTSTRAP_404_TITLE' : 'TPL_MITEMABOOTSTRAP_ERROR_TITLE'); ?></h1>
    <p class="fg-2"><?php echo Text::_('TPL_MITEMABOOTSTRAP_ERROR_TEXT'); ?></p>
    <?php if ($codigo === 404) : ?>
      <jdoc:include type="modules" name="error-404" style="none" />
    <?php endif; ?>
    <p><a class="btn-solid theme-primary" href="<?php echo $e(Uri::base()); ?>"><?php echo Text::_('TPL_MITEMABOOTSTRAP_BACK_HOME'); ?></a></p>

    <?php if ($this->debug) : ?>
      <!-- Solo con la depuración activada: nunca en un sitio público -->
      <div class="text-start">
        <p><?php echo $e($this->error->getMessage()); ?></p>
        <?php echo $this->renderBacktrace(); ?>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
