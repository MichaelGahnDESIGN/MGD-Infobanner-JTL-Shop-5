<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner;

use JTL\Events\Dispatcher;
use JTL\Plugin\Bootstrapper;
use JTL\Shop;
use JTL\Smarty\JTLSmarty;
use Plugin\MGD_Infobanner\Kit\Platform\Jtl\JtlKit;
use Plugin\MGD_Infobanner\Kit\Platform\Jtl\Setup;
use Plugin\MGD_Infobanner\src\AdminPage;
use Plugin\MGD_Infobanner\src\BannerConfigStore;
use Plugin\MGD_Infobanner\src\Frontend;
use Plugin\MGD_Infobanner\src\Store;

// MGD Infobanner für JTL-Shop 5 - Kit unter Kit/ (Updates, Weitere Plugins, Automatische Updates)
final class Bootstrap extends Bootstrapper
{
    public function installed(): void
    {
        parent::installed();
        $this->kit()?->ping(true);
    }

    public function enabled(): void
    {
        parent::enabled();
        $this->kit()?->ping(true);
    }

    public function updated($oldVersion, $newVersion): void
    {
        parent::updated($oldVersion, $newVersion);
        // beim Update kennt das Plugin-Objekt noch die alte Version > neue mitgeben
        Setup::forShop($this->getPlugin(), ['licenseEnabled' => false, 'version' => (string) $newVersion])?->ping(true);
    }

    // abmelden bei theme.michael-gahn.de, Datenordner nur weg wenn Daten löschen
    public function uninstalled(bool $deleteData = true): void
    {
        $this->kit()?->uninstall($deleteData);
        parent::uninstalled($deleteData);
    }

    public function boot(Dispatcher $dispatcher): void
    {
        parent::boot($dispatcher);
        // Konto verbinden: Domain-Prüfung /?mgd_verify=… beantworten (Baukasten 1.20)
        Setup::answerVerify();
        // globale Banner nur im Shop
        if (Shop::isFrontend()) {
            $frontend = new Frontend(new Store($this->getDB()));
            $dispatcher->listen('shop.hook.' . \HOOK_SMARTY_OUTPUTFILTER, [$frontend, 'insert']);
        }
        // nur Admin-Bereich, nie für Besucher im Shop, nie beim Wawi-Abgleich - max 1x am Tag
        if (Setup::isBackend()) {
            $this->kit()?->ping();
        }
    }

    /** Tabs Übersicht / Updates / Weitere Plugins aus info.xml */
    public function renderAdminMenuTab(string $tabName, int $menuID, JTLSmarty $smarty): string
    {
        $kit = $this->kit();
        // Konfig Import zuerst abarbeiten, sonst zeigt der Banner Reiter noch den alten Stand
        $kit?->config();
        if ($tabName === 'Banner') {
            return (new AdminPage(new Store($this->getDB()), $this->getPlugin()->getPaths()->getBasePath(), $this->getPlugin()->getID()))->render($menuID);
        }
        // Updates Tab = Übersicht, da steckt der Update-Bereich drin
        $tab = $tabName === 'Updates' ? JtlKit::TAB_DASHBOARD : $tabName;

        return Setup::renderTab($kit, $tab, $menuID) ?? parent::renderAdminMenuTab($tabName, $menuID, $smarty);
    }

    // Lizenz bleibt AUS bis es Pro gibt
    private function kit(): ?JtlKit
    {
        // Banner liegen in eigener Tabelle > eigener Konfig Speicher
        return Setup::forShop($this->getPlugin(), ['licenseEnabled' => false,
            'configStore' => fn (string $snapFile) => new BannerConfigStore(new Store($this->getDB()), $snapFile),
            'configSanitize' => BannerConfigStore::check(...),
        ]);
    }
}
