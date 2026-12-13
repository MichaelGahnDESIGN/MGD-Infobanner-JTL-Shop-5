<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner\src;

use Plugin\MGD_Infobanner\Core\Config;
use Plugin\MGD_Infobanner\Kit\Platform\Jtl\ConfigSnapshotStore;

/**
 * Konfiguration Export/Import: Banner Liste <> flache Optionen b1_text, b2_color1 ...
 */
final class BannerConfigStore extends ConfigSnapshotStore
{
    public function __construct(private readonly Store $store, string $snapFile)
    {
        parent::__construct($snapFile);
    }

    public function values(): array
    {
        $data = $this->store->load();
        $out = ['sel_header' => $data['sel_header'], 'sel_footer' => $data['sel_footer']];
        foreach ($data['banners'] as $i => $banner) {
            unset($banner['id']);
            foreach ($banner as $key => $value) {
                $out['b' . ($i + 1) . '_' . $key] = $value;
            }
        }

        return $out;
    }

    public function save(array $values): bool
    {
        try {
            $data = $this->store->load();
            $rows = self::rows($values);
            $banners = [];
            $last = $rows === [] ? 0 : max(array_keys($rows));
            for ($n = 1; $n <= $last; $n++) {
                // ID bleibt, OPC Portlets zeigen darauf
                $banners[] = ['id' => $data['banners'][$n - 1]['id'] ?? ''] + ($rows[$n] ?? []) + Config::defaults();
            }
            // komplett leere Banner am Ende weg, sonst bleiben nach "Zurück" Leichen liegen
            $blank = array_diff_key(Config::defaults(), ['id' => 1]);
            while ($banners !== [] && array_diff_key($banners[count($banners) - 1], ['id' => 1]) == $blank) {
                array_pop($banners);
            }
            $this->store->save([
                'banners' => $banners,
                'sel_header' => $values['sel_header'] ?? '',
                'sel_footer' => $values['sel_footer'] ?? '',
            ]);

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Würde der Kern beim Speichern was umbiegen? Dann lieber gar nix übernehmen
     *
     * @param array<string,mixed> $values
     * @return array<string,mixed>|null
     */
    public static function check(array $values): ?array
    {
        foreach (self::rows($values) as $n => $row) {
            $clean = Config::sanitize($row + Config::defaults());
            foreach ($row as $key => $value) {
                $same = is_string($value) && str_starts_with($value, '#') ? strcasecmp($value, (string) $clean[$key]) === 0 : $value === $clean[$key];
                if ($n > Config::MAX_BANNERS || !$same) {
                    return null;
                }
            }
        }
        foreach (['sel_header', 'sel_footer'] as $key) {
            if (isset($values[$key]) && Config::selector($values[$key]) !== $values[$key]) {
                return null;
            }
        }

        return $values;
    }

    /** @return array<int,array<string,mixed>> Banner Nummer => Felder */
    private static function rows(array $values): array
    {
        $rows = [];
        foreach ($values as $id => $value) {
            if (preg_match('/^b(\d{1,2})_([a-z0-9_]+)$/D', (string) $id, $m) === 1 && array_key_exists($m[2], Config::defaults()) && $m[2] !== 'id') {
                $rows[(int) $m[1]][$m[2]] = $value;
            }
        }
        ksort($rows);

        return $rows;
    }
}
