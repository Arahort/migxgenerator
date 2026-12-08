<?php
use MODX\Revolution\modNamespace;
use MODX\Revolution\modX;
use xPDO\Transport\xPDOTransport;
if (!isset($object) || !is_object($object) || !isset($object->xpdo)) return false;
if (($options[xPDOTransport::PACKAGE_ACTION] ?? null) === xPDOTransport::ACTION_UNINSTALL) return true;
$modx = $object->xpdo;
if (!$modx instanceof modX) return false;
$version = $modx->getVersionData();
if (version_compare($version['full_version'] ?? '0', '3.0.0', '<')) {
    $modx->log(modX::LOG_LEVEL_ERROR, 'MIGX Generator requires MODX Revolution 3 or newer.');
    return false;
}
$migx = $modx->getObject(modNamespace::class, ['name' => 'migx']);
if (!$migx || !is_file($modx->getOption('core_path', null, MODX_CORE_PATH) . 'components/migx/elements/tv/input/migx.class.php')) {
    $modx->log(modX::LOG_LEVEL_ERROR, 'Install and configure MIGX for MODX 3 before installing MIGX Generator.');
    return false;
}
return true;
