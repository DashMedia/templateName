<?php
/**
 * @name templateName
 * @description Returns the lower-case name of a template, with spaces replaced by underscores
 *
 * eg: <body class="[[*template:templateName]]"> -> <body class="test_template">
 *
 * AUTHOR: Jason Carney, DashMedia.com.au
 *
 * @var modX $modx
 * @var string $input the template ID
 */
$tplObject = !empty($input) ? $modx->getObject('modTemplate', $input) : null;
if (!$tplObject) {
    return ''; // a page can have no template, or one that has since been deleted
}
return strtolower(str_replace(" ", "_", $tplObject->get('templatename')));
