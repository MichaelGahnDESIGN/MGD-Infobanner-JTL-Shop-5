<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner\Portlets\MGDInfobanner;

use JTL\OPC\InputType;
use JTL\OPC\Portlet;
use JTL\OPC\PortletInstance;
use Plugin\MGD_Infobanner\Core\AdminForm;
use Plugin\MGD_Infobanner\Core\Config;
use Plugin\MGD_Infobanner\Core\Renderer;
use Plugin\MGD_Infobanner\src\Store;

/**
 * OPC Portlet - Banner frei auf Seiten ziehen
 */
class MGDInfobanner extends Portlet
{
    /** @return array<string,mixed> */
    public function getPropertyDesc(): array
    {
        $saved = ['' => 'Eigene Angaben (Felder unten)'];
        foreach ((new Store($this->db))->load()['banners'] as $b) {
            $saved[$b['id']] = 'Gespeichert: ' . ($b['name'] !== '' ? $b['name'] : $b['id']);
        }
        $example = AdminForm::blank(true);
        $presets = ['' => 'Eigene Farben (unten)'];
        foreach (Config::presets() as $key => $p) {
            $presets[$key] = $p['label'];
        }
        $d = Config::defaults();
        $color = static fn (string $label, string $key): array => ['type' => InputType::COLOR, 'label' => $label, 'default' => $d[$key], 'width' => 33];

        return [
            'banner' => ['type' => InputType::SELECT, 'label' => 'Banner', 'options' => $saved, 'default' => ''],
            'prefix' => ['label' => 'Fetter Anfang', 'default' => $example['prefix']],
            'text' => ['type' => InputType::TEXTAREA, 'label' => 'Text', 'default' => $example['text']],
            'button_label' => ['label' => 'Knopf-Beschriftung (leer = kein Knopf)', 'default' => $example['button_label'], 'width' => 50],
            'button_url' => ['label' => 'Knopf-Link (https://…, /seite, mailto: oder tel:)', 'default' => $example['button_url'], 'width' => 50],
            'button_new_tab' => ['type' => InputType::CHECKBOX, 'label' => 'Link in neuem Tab öffnen', 'width' => 50],
            'closable' => ['type' => InputType::CHECKBOX, 'label' => 'Besucher dürfen schließen', 'width' => 50],
            'start' => ['label' => 'Zeigen ab (leer = sofort), z. B. 05.12.2026 10:00', 'default' => '', 'width' => 50],
            'end' => ['label' => 'Zeigen bis (leer = dauerhaft), z. B. 31.12.2026', 'default' => '', 'width' => 50],
            'layout' => ['type' => InputType::SELECT, 'label' => 'Anordnung', 'options' => AdminForm::LABELS['layout'], 'default' => 'center', 'width' => 50],
            'preset' => ['type' => InputType::SELECT, 'label' => 'Farbvorlage', 'options' => $presets, 'default' => '', 'width' => 50],
            'gradient' => ['type' => InputType::SELECT, 'label' => 'Verlauf', 'options' => AdminForm::LABELS['gradient'], 'default' => 'middle'],
            'color1' => $color('Hintergrundfarbe 1', 'color1'),
            'color2' => $color('Hintergrundfarbe 2', 'color2'),
            'text_color' => $color('Schriftfarbe', 'text_color'),
            'button_bg' => $color('Knopf-Farbe', 'button_bg'),
            'button_color' => $color('Knopf-Schrift', 'button_color'),
        ];
    }

    public function getPreviewHtml(PortletInstance $instance): string
    {
        $html = $this->banner($instance, false);
        if ($html === '') {
            $html = '<p style="padding:24px;border:1px dashed #999;text-align:center;">MGD Infobanner: noch nichts zu zeigen. Text eintragen oder ein aktives Banner wählen.</p>';
        }
        // CSS direkt dazu, sonst sieht die Vorschau im Editor nackt aus
        $css = (string) @file_get_contents($this->getBasePath() . '../../frontend/css/infobanner.css');

        return $this->getPreviewRootHtml($instance, 'div', '<style>' . str_replace('</', '', $css) . '</style><div inert>' . $html . '</div>');
    }

    public function getFinalHtml(PortletInstance $instance, bool $inContainer = true): string
    {
        return $this->banner($instance, true);
    }

    private function banner(PortletInstance $instance, bool $final): string
    {
        $id = Config::id($instance->getProperty('banner'));
        if ($id !== '') {
            $stored = (new Store($this->db))->find($id);

            if ($stored === null || !$stored['active']) {
                return '';
            }
            // im Editor immer zeigen, auch wenn zeitlich noch nicht dran
            if (!$final) {
                $stored['start'] = $stored['end'] = '';
            }

            return Renderer::render($stored);
        }
        $data = [];
        foreach (array_keys(Config::defaults()) as $key) {
            $value = $instance->getProperty($key);
            if ($value !== null) {
                $data[$key] = $value;
            }
        }
        $preset = Config::presets()[(string) $instance->getProperty('preset')] ?? null;
        if ($preset !== null) {
            unset($preset['label']);
            $data = array_replace($data, $preset);
        }
        if (!$final) {
            $data['closable'] = false;
            $data['start'] = $data['end'] = '';
        } else {
            // Datum vertippt > nix zeigen statt für immer
            foreach (['start', 'end'] as $key) {
                if (trim((string) ($data[$key] ?? '')) !== '' && Config::date($data[$key]) === '') {
                    return '';
                }
            }
        }

        return Renderer::render($data);
    }
}
