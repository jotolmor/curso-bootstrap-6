<?php

/**
 * Solo el componente, sin cabecera ni pie (?tmpl=component: ventanas emergentes, imprimir).
 *
 * @license GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

/** @var Joomla\CMS\Document\HtmlDocument $this */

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
<body class="p-5">
  <jdoc:include type="message" />
  <jdoc:include type="component" />
</body>
</html>
