<?php

/**
 * Sitio fuera de línea (Configuración global > Sitio fuera de línea).
 *
 * @license GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

/** @var Joomla\CMS\Document\HtmlDocument $this */

$app = Factory::getApplication();

$this->getWebAssetManager()->usePreset('template.mitemabootstrap');
$this->setMetaData('viewport', 'width=device-width, initial-scale=1');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
  <jdoc:include type="metas" />
  <jdoc:include type="styles" />
  <jdoc:include type="scripts" />
</head>
<body>
  <main class="container py-12">
    <div class="row justify-content-center">
      <div class="md:col-6 lg:col-4">
        <jdoc:include type="message" />
        <h1 class="fs-3xl fw-bold"><?php echo htmlspecialchars((string) $app->get('sitename'), ENT_QUOTES, 'UTF-8'); ?></h1>

        <?php if ($app->get('display_offline_message', 1) == 1 && trim((string) $app->get('offline_message')) !== '') : ?>
          <?php // Mensaje escrito por el administrador en la configuración; admite HTML, como en el núcleo. ?>
          <p><?php echo $app->get('offline_message'); ?></p>
        <?php elseif ($app->get('display_offline_message', 1) == 2) : ?>
          <p><?php echo Text::_('JOFFLINE_MESSAGE'); ?></p>
        <?php endif; ?>

        <form class="vstack gap-4" action="<?php echo Route::_('index.php', true); ?>" method="post">
          <div class="form-field">
            <label class="form-label" for="username"><?php echo Text::_('JGLOBAL_USERNAME'); ?></label>
            <input class="form-control" type="text" name="username" id="username" autocomplete="username" required>
          </div>
          <div class="form-field">
            <label class="form-label" for="password"><?php echo Text::_('JGLOBAL_PASSWORD'); ?></label>
            <input class="form-control" type="password" name="password" id="password" autocomplete="current-password" required>
          </div>
          <div><button class="btn-solid theme-primary" type="submit"><?php echo Text::_('JLOGIN'); ?></button></div>
          <input type="hidden" name="option" value="com_users">
          <input type="hidden" name="task" value="user.login">
          <input type="hidden" name="return" value="<?php echo base64_encode(Uri::base()); ?>">
          <?php echo HTMLHelper::_('form.token'); ?>
        </form>
      </div>
    </div>
  </main>
</body>
</html>
