<?php

/**
 * Override de mod_menu: marcado con las clases de Bootstrap (nav, nav-item, nav-link).
 *
 * @license GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;

// En el menú principal, navbar-nav lo adapta a la barra; en el resto, enlaces en fila.
$claseLista = $module->position === 'menu' ? 'nav navbar-nav' : 'nav';
$sufijo     = htmlspecialchars((string) $class_sfx, ENT_QUOTES, 'UTF-8');
?>
<ul class="<?php echo trim($claseLista . ' ' . $sufijo); ?>">
<?php foreach ($list as $item) {
    $activo = in_array($item->id, $path) || $item->id == $active_id;

    // Los subdiseños default_component, default_url... pintan el enlace con anchor_css.
    $item->anchor_css = trim('nav-link ' . $item->anchor_css . ($activo ? ' active' : ''));

    echo '<li class="nav-item item-' . (int) $item->id . '">';

    $tipo = in_array($item->type, ['separator', 'component', 'heading', 'url']) ? $item->type : 'url';
    require ModuleHelper::getLayoutPath('mod_menu', 'default_' . $tipo);

    if ($item->deeper) {
        // Submenús como lista anidada, siempre visible (sin JavaScript).
        echo '<ul class="list-unstyled ms-4">';
    } elseif ($item->shallower) {
        echo '</li>' . str_repeat('</ul></li>', $item->level_diff);
    } else {
        echo '</li>';
    }
} ?>
</ul>
