<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner\src;

use JTL\Helpers\Form;
use Plugin\MGD_Infobanner\Core\AdminForm;
use Plugin\MGD_Infobanner\Kit\Ui\Look;

/**
 * Backend Tab "Banner"
 */
final class AdminPage
{
    public function __construct(private readonly Store $store, private readonly string $base, private readonly int $pluginId)
    {
    }

    public function render(int $menuID): string
    {
        $notice = '';
        $open = '';
        // nur unser Formular, mit Token Prüfung
        if (($_POST['mgd_infobanner'] ?? '') === (string) $this->pluginId) {
            if (!Form::validateToken()) {
                $notice = '<p class="mgd-ui-wait" role="alert">Nicht gespeichert: Die Sitzung ist abgelaufen. Bitte lade die Seite neu.</p>';
            } elseif (!AdminForm::complete($_POST)) {
                $notice = '<p class="mgd-ui-wait" role="alert">Nicht gespeichert: Der Server hat nicht alle Felder bekommen (PHP-Einstellung max_input_vars). Deine Banner sind unverändert.</p>';
            } else {
                $post = $_POST;
                $banners = AdminForm::fromPost($post);
                $open = AdminForm::openId($post, $banners);
                $this->store->save([
                    'banners' => $banners,
                    'sel_header' => $post['sel_header'] ?? '',
                    'sel_footer' => $post['sel_footer'] ?? '',
                ]);
                // damit der Shop die neuen Banner sofort zeigt
                \JTL\Shop::Container()->getCache()->flushTags([\CACHING_GROUP_PLUGIN, \CACHING_GROUP_TEMPLATE]);
                $notice = '<p class="mgd-ui-hint" role="status">Gespeichert.</p>';
            }
        }
        $data = $this->store->load();
        $hidden = Form::getTokenInput()
            . '<input type="hidden" name="mgd_infobanner" value="' . $this->pluginId . '">'
            . '<input type="hidden" name="kPlugin" value="' . $this->pluginId . '">'
            . '<input type="hidden" name="kPluginAdminMenu" value="' . $menuID . '">';

        return Look::inline($this->asset('frontend/css/infobanner.css') . $this->asset('assets/infobanner-admin.css'))
            . '<div class="mgd-ui"><header class="mgd-ui-head"><div><h2>Infobanner</h2><p>Hinweis-Zeilen mit Text und Knopf, überall im Shop.</p></div>'
            . '<div class="mgd-ui-head__actions">' . Look::modeSwitch() . '</div></header>' . $notice
            . AdminForm::render(
                $data['banners'],
                '',
                $hidden,
                static fn (string $id): string => 'Selbst platzieren: Im OnPage Composer das Portlet <strong>MGD Infobanner</strong> (Gruppe „MGD Tools“) auf die Seite ziehen und dort dieses Banner auswählen.',
                AdminForm::selectorCard($data['sel_header'], $data['sel_footer']),
                null,
                $open
            )
            . '</div><script>' . str_replace('</', '<\/', $this->asset('assets/infobanner-admin.js')) . '</script>';
    }

    private function asset(string $file): string
    {
        return str_replace('</style', '', (string) @file_get_contents($this->base . $file)) . "\n";
    }
}
