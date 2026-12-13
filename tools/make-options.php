<?php
// erzeugt config/optionen.json (Konfiguration Export/Import) aus den Listen im Kern
require __DIR__ . '/../MGD_Infobanner/Core/Config.php';

use Plugin\MGD_Infobanner\Core\Config;

$enums = [
    'position' => Config::POSITIONS, 'layout' => Config::LAYOUTS, 'gradient' => Config::GRADIENTS,
    'show_on' => array_merge(['all'], Config::PAGES), 'hide_on' => Config::PAGES,
];
$max = ['name' => 60, 'prefix' => 80, 'text' => 500, 'button_label' => 40, 'button_url' => 500, 'start' => 40, 'end' => 40, 'show_paths' => 6200, 'hide_paths' => 6200];
$colors = ['color1', 'color2', 'text_color', 'button_bg', 'button_color'];

$options = [];
for ($n = 1; $n <= Config::MAX_BANNERS; $n++) {
    foreach (Config::defaults() as $key => $default) {
        if ($key === 'id') {
            continue;
        }
        $type = is_bool($default) ? 'bool' : (is_array($default) ? 'set' : (in_array($key, $colors, true) ? 'color' : (isset($enums[$key]) ? 'enum' : 'string')));
        $o = ['id' => "b{$n}_$key", 'type' => $type, 'default' => $default, 'exportable' => true];
        if ($type === 'string') {
            $o['maxLength'] = $max[$key];
        }
        if (isset($enums[$key])) {
            $o['enum'] = $enums[$key];
        }
        $options[] = $o;
    }
}
foreach (['sel_header', 'sel_footer'] as $id) {
    $options[] = ['id' => $id, 'type' => 'string', 'default' => '', 'exportable' => true, 'maxLength' => 120];
}
$dir = __DIR__ . '/../MGD_Infobanner/config';
is_dir($dir) || mkdir($dir);
file_put_contents($dir . '/optionen.json', json_encode(['schema' => 1, 'product' => 'mgd-infobanner', 'options' => $options], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n");
echo count($options), " Optionen\n";
