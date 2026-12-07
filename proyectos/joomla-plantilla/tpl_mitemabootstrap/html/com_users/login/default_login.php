<?php

/**
 * Override del formulario de acceso: mismo envío que el núcleo, clases de Bootstrap 6.
 *
 * @license GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Router\Route;

/** @var \Joomla\Component\Users\Site\View\Login\HtmlView $this */

$this->getDocument()->getWebAssetManager()
    ->useScript('keepalive')
    ->useScript('form.validate')
    ->useStyle('fontawesome');   // icono de "ver contraseña"

$e = static fn ($texto): string => htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
?>
<div class="com-users-login row justify-content-center">
  <div class="md:col-8 lg:col-6">
    <h1 class="fs-3xl fw-bold"><?php echo $e($this->params->get('page_heading') ?: Text::_('JLOGIN')); ?></h1>

    <?php if ($this->params->get('logindescription_show') == 1) : ?>
      <?php echo $this->params->get('login_description'); ?>
    <?php endif; ?>

    <form action="<?php echo Route::_('index.php?task=user.login'); ?>" method="post" class="com-users-login__form form-validate vstack gap-4">
      <?php echo $this->form->renderFieldset('credentials'); ?>

      <?php if (PluginHelper::isEnabled('system', 'remember')) : ?>
        <div class="d-flex align-items-center gap-2">
          <input id="remember" type="checkbox" name="remember" value="yes">
          <label for="remember"><?php echo Text::_('COM_USERS_LOGIN_REMEMBER_ME'); ?></label>
        </div>
      <?php endif; ?>

      <?php // Botones que añaden los plugins (por ejemplo, las claves de acceso). ?>
      <?php foreach ($this->extraButtons as $button) : ?>
        <button type="button" class="btn-outline theme-secondary <?php echo $e($button['class'] ?? ''); ?>"
          id="<?php echo $e($button['id']); ?>"
          <?php foreach ($button as $clave => $valor) : ?>
            <?php if (str_starts_with($clave, 'data-')) : ?><?php echo $e($clave); ?>="<?php echo $e($valor); ?>"<?php endif; ?>
          <?php endforeach; ?>
          <?php if (!empty($button['onclick'])) : ?>onclick="<?php echo $e($button['onclick']); ?>"<?php endif; ?>>
          <?php if (!empty($button['svg'])) { echo $button['svg']; } ?>
          <?php echo Text::_($button['label']); ?>
        </button>
      <?php endforeach; ?>

      <div><button type="submit" class="btn-solid theme-primary"><?php echo Text::_('JLOGIN'); ?></button></div>

      <?php // Campos ocultos: destino tras entrar y testigo contra CSRF. ?>
      <?php echo $this->form->renderControlFields(); ?>
    </form>

    <ul class="nav mt-4">
      <li class="nav-item"><a class="nav-link" href="<?php echo Route::_('index.php?option=com_users&view=reset'); ?>"><?php echo Text::_('COM_USERS_LOGIN_RESET'); ?></a></li>
      <li class="nav-item"><a class="nav-link" href="<?php echo Route::_('index.php?option=com_users&view=remind'); ?>"><?php echo Text::_('COM_USERS_LOGIN_REMIND'); ?></a></li>
      <?php if (ComponentHelper::getParams('com_users')->get('allowUserRegistration')) : ?>
        <li class="nav-item"><a class="nav-link" href="<?php echo Route::_('index.php?option=com_users&view=registration'); ?>"><?php echo Text::_('COM_USERS_LOGIN_REGISTER'); ?></a></li>
      <?php endif; ?>
    </ul>
  </div>
</div>
