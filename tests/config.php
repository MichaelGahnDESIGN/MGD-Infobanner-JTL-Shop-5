<?php
// Konfiguration sichern: Katalog, Banner Speicher, Export > Import > Zurück
spl_autoload_register(static function (string $c): void {
    if (str_starts_with($c, 'Plugin\\MGD_Infobanner\\')) {
        require __DIR__ . '/../MGD_Infobanner/' . str_replace('\\', '/', substr($c, 22)) . '.php';
    }
});

namespace_stub();
function namespace_stub(): void
{
    // Store braucht nur den DB Typ von JTL
    eval('namespace JTL\DB; interface DbInterface { public function getSingleObject(string $sql); public function queryPrepared(string $sql, array $p); }');
}

use Plugin\MGD_Infobanner\Kit\Config\ConfigFile;
use Plugin\MGD_Infobanner\Kit\Config\ConfigService;
use Plugin\MGD_Infobanner\src\BannerConfigStore;
use Plugin\MGD_Infobanner\src\Store;

$n = 0;
$ok = static function (bool $c, string $what) use (&$n): void {
    if (!$c) {
        fwrite(STDERR, "FEHLER: $what\n");
        exit(1);
    }
    $n++;
};
$db = new class () implements \JTL\DB\DbInterface {
    public ?string $data = null;
    public function getSingleObject(string $sql)
    {
        return $this->data === null ? null : (object) ['data' => $this->data];
    }
    public function queryPrepared(string $sql, array $p)
    {
        $this->data = $p['d'];
    }
};
$cat = ConfigService::catalogFrom(__DIR__ . '/../MGD_Infobanner/config/optionen.json', 'mgd-infobanner');
$ok($cat !== null && count($cat->exportable()) === 552, 'Katalog gültig');
$snap = sys_get_temp_dir() . '/mgdib-' . bin2hex(random_bytes(4)) . '.json';
$store = new Store($db);
$svc = new ConfigService($cat, new BannerConfigStore($store, $snap), null, BannerConfigStore::check(...));

$store->save(['banners' => [['id' => '7', 'active' => true, 'text' => 'Eins', 'color1' => '#123456'], ['id' => '9', 'text' => 'Zwei', 'show_on' => ['home']]], 'sel_header' => '#kopf']);
$before = $store->load();
$file = ConfigFile::toJson($svc->export('jtl5', '1.3.5')['file']);

// leerer Shop > Import holt beide Banner
$db->data = null;
$pre = $svc->previewFile($file, 'jtl5');
$ok($pre['ok'] && $pre['changes'] !== [], 'Vorschau');
$r = $svc->apply(ConfigFile::parse($file)['file']['options'], $pre['revision'], array_column($pre['changes'], 'id'));
$ok($r['ok'], 'Import ' . $r['error']);
$now = $store->load();
$ok(count($now['banners']) === 2 && $now['banners'][0]['text'] === 'Eins' && $now['banners'][1]['show_on'] === ['home'] && $now['sel_header'] === '#kopf', 'beide Banner da');
$ok($svc->rollback($r['snapshot'])['ok'] && $store->load()['banners'] === [], 'Zurück = wieder leer');

// gleicher Stand > nix zu tun, IDs bleiben
$db->data = null;
$store->save($before);
$ok($svc->previewFile($file, 'jtl5')['changes'] === [], 'gleicher Stand');
$rev = $svc->readCurrent()['revision'];
$ok($svc->apply(['b2_text' => 'Neu'], $rev, ['b2_text'])['ok'] && $store->load()['banners'][1]['id'] === '9', 'ID bleibt');

// Kern würde umbiegen > gar nix
$old = $db->data;
$rev = $svc->readCurrent()['revision'];
$ok(!$svc->apply(['b1_text' => 'ok', 'b1_button_url' => 'javascript:alert(1)'], $rev, ['b1_text', 'b1_button_url'])['ok'] && $db->data === $old, 'böser Link stoppt alles');
@unlink($snap);
echo "OK $n Tests\n";
