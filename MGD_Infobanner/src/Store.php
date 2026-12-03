<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner\src;

use JTL\DB\DbInterface;
use Plugin\MGD_Infobanner\Core\Config;

/**
 * Speicher: alles als JSON in Zeile 1
 */
final class Store
{
    public function __construct(private readonly DbInterface $db)
    {
    }

    /** @return array{banners:list<array<string,mixed>>,sel_header:string,sel_footer:string} */
    public function load(): array
    {
        $raw = [];
        try {
            $row = $this->db->getSingleObject('SELECT data FROM xplugin_mgd_infobanner WHERE id = 1');
            $raw = $row !== null ? json_decode((string) $row->data, true) : [];
        } catch (\Throwable) {
            // Tabelle fehlt > Shop läuft trotzdem weiter
        }
        $raw = is_array($raw) ? $raw : [];

        return [
            'banners' => Config::sanitizeList($raw['banners'] ?? []),
            'sel_header' => Config::selector($raw['sel_header'] ?? ''),
            'sel_footer' => Config::selector($raw['sel_footer'] ?? ''),
        ];
    }

    /** @param array<string,mixed> $data */
    public function save(array $data): void
    {
        $json = json_encode([
            'banners' => Config::sanitizeList($data['banners'] ?? []),
            'sel_header' => Config::selector($data['sel_header'] ?? ''),
            'sel_footer' => Config::selector($data['sel_footer'] ?? ''),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $this->db->queryPrepared(
            'INSERT INTO xplugin_mgd_infobanner (id, data) VALUES (1, :d) ON DUPLICATE KEY UPDATE data = :u',
            ['d' => $json, 'u' => $json]
        );
    }

    /** @return array<string,mixed>|null */
    public function find(string $id): ?array
    {
        foreach ($this->load()['banners'] as $b) {
            if ($b['id'] === $id) {
                return $b;
            }
        }

        return null;
    }
}
