<?php
use MODX\Revolution\modCategory;
use MODX\Revolution\modNamespace;
use MODX\Revolution\modPlugin;
use MODX\Revolution\modPluginEvent;
use MODX\Revolution\Transport\modTransportVehicle;
use xPDO\Transport\xPDOTransport;
use xPDO\xPDO;
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}
$corePath = isset($argv[1]) ? rtrim(str_replace('\\', '/', realpath($argv[1]) ?: ''), '/') . '/' : '';
if (!$corePath || !is_file($corePath . 'vendor/autoload.php') || !is_file($corePath . 'src/Revolution/modX.php')) {
    fwrite(STDERR, "Usage: php _build/build.transport.php /absolute/path/to/modx/core\n");
    exit(1);
}
require $corePath . 'vendor/autoload.php';
class MIGXGeneratorOfflinePDO extends xPDO {
    public function connect($driverOptions = [], array $options = []) {
        throw new RuntimeException('Package building must not connect to a database.');
    }
}
$root = str_replace('\\', '/', dirname(__DIR__)) . '/';
$output = $root . 'dist/';
if (!is_dir($output) && !mkdir($output, 0755, true)) throw new RuntimeException('Cannot create output directory.');
$signature = 'migxgenerator-1.0.0-pl';
if (file_exists($output . $signature) || file_exists($output . $signature . '.transport.zip')) {
    throw new RuntimeException('Output already exists. Move the previous build out of dist before rebuilding.');
}
$xpdo = new MIGXGeneratorOfflinePDO('mysql:host=127.0.0.1;port=1;dbname=migxgenerator_offline;charset=utf8mb4', '', '', [
    xPDO::OPT_CACHE_PATH => $root . '_build/cache/',
    xPDO::OPT_TABLE_PREFIX => 'modx_',
]);
$xpdo->setLogLevel(xPDO::LOG_LEVEL_WARN);
$xpdo->setLogTarget('ECHO');
if (!$xpdo->addPackage('MODX\\Revolution', $corePath . 'src/', null, 'MODX\\')) throw new RuntimeException('Cannot load MODX 3 metadata.');
$package = new xPDOTransport($xpdo, $signature, $output);
$namespace = $xpdo->newObject(modNamespace::class);
$namespace->fromArray([
    'name' => 'migxgenerator',
    'path' => '{core_path}components/migxgenerator/',
    'assets_path' => '{assets_path}components/migxgenerator/',
], '', true, true);
$namespaceVehicle = new modTransportVehicle($namespace, [
    xPDOTransport::ABORT_INSTALL_ON_VEHICLE_FAIL => true,
    xPDOTransport::PREEXISTING_MODE => xPDOTransport::REMOVE_PREEXISTING,
    xPDOTransport::UNIQUE_KEY => 'name',
    xPDOTransport::PRESERVE_KEYS => true,
    xPDOTransport::UPDATE_OBJECT => true,
]);
$namespaceVehicle->validate('php', ['source' => $root . '_build/validators/requirements.php']);
if (!$package->put($namespaceVehicle->fetch(), $namespaceVehicle->compile())) throw new RuntimeException('Cannot package namespace.');
$category = $xpdo->newObject(modCategory::class);
$category->set('category', 'MIGX Generator');
$plugin = $xpdo->newObject(modPlugin::class);
$plugin->fromArray([
    'name' => 'MIGXGenerator',
    'description' => 'Visual field builder for MIGX TV configuration. Version 1.0.0-pl.',
    'plugincode' => preg_replace('/^<\?php\s*/', '', file_get_contents($root . 'core/components/migxgenerator/elements/plugins/plugin.migxgenerator.php')),
    'static' => 0,
    'disabled' => 0,
], '', true, true);
$events = [];
foreach (['OnManagerPageBeforeRender', 'OnTVFormPrerender'] as $name) {
    $event = $xpdo->newObject(modPluginEvent::class);
    $event->fromArray(['event' => $name, 'priority' => 0, 'propertyset' => 0], '', true, true);
    $events[] = $event;
}
$plugin->addMany($events, 'PluginEvents');
$plugins = [$plugin];
$category->addMany($plugins, 'Plugins');
$vehicle = new modTransportVehicle($category, [
    xPDOTransport::PREEXISTING_MODE => xPDOTransport::REMOVE_PREEXISTING,
    xPDOTransport::UNIQUE_KEY => 'category',
    xPDOTransport::PRESERVE_KEYS => false,
    xPDOTransport::UPDATE_OBJECT => true,
    xPDOTransport::RELATED_OBJECTS => true,
    xPDOTransport::RELATED_OBJECT_ATTRIBUTES => [
        'Plugins' => [
            xPDOTransport::PREEXISTING_MODE => xPDOTransport::REMOVE_PREEXISTING,
            xPDOTransport::UNIQUE_KEY => 'name',
            xPDOTransport::PRESERVE_KEYS => false,
            xPDOTransport::UPDATE_OBJECT => true,
            xPDOTransport::RELATED_OBJECTS => true,
            xPDOTransport::RELATED_OBJECT_ATTRIBUTES => [
                'PluginEvents' => [
                    xPDOTransport::PREEXISTING_MODE => xPDOTransport::REMOVE_PREEXISTING,
                    xPDOTransport::UNIQUE_KEY => ['pluginid', 'event'],
                    xPDOTransport::PRESERVE_KEYS => true,
                    xPDOTransport::UPDATE_OBJECT => true,
                ],
            ],
        ],
    ],
]);
foreach (['assets', 'core'] as $directory) {
    $setting = $directory === 'core' ? 'core_path' : 'assets_path';
    $vehicle->resolve('file', [
        'source' => $root . $directory . '/components/migxgenerator',
        'target' => 'return $transport->xpdo->getOption(' . var_export($setting, true) . ") . 'components/';",
    ]);
}
if (!$package->put($vehicle->fetch(), $vehicle->compile())) throw new RuntimeException('Cannot package plugin and files.');
$package->attributes = array_merge($package->attributes, [
    'license' => file_get_contents($root . 'LICENSE'),
    'readme' => file_get_contents($root . 'README.md'),
    'changelog' => file_get_contents($root . 'CHANGELOG.md'),
]);
if (!$package->pack()) throw new RuntimeException('Package creation failed.');
$archive = $output . $signature . '.transport.zip';
if (!is_file($archive)) throw new RuntimeException('Package archive is missing.');
file_put_contents($archive . '.sha256', hash_file('sha256', $archive) . '  ' . basename($archive) . "\n");
fwrite(STDOUT, basename($archive) . ' (' . filesize($archive) . " bytes)\n");
