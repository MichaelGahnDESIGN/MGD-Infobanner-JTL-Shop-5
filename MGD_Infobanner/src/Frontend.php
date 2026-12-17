<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner\src;

use JTL\Shop;
use Plugin\MGD_Infobanner\Core\Config;
use Plugin\MGD_Infobanner\Core\Placement;

/**
 * Globale Banner in die fertige Shopseite setzen (Smarty Outputfilter)
 */
final class Frontend
{
    private const HEADERS = ['#jtl-nav-wrapper', 'header#header', 'header'];
    private const FOOTERS = ['#footer', 'footer'];

    private bool $done = false;

    public function __construct(private readonly Store $store)
    {
    }

    /** @param array<string,mixed> $args */
    public function insert(array $args): void
    {
        $doc = $args['document'] ?? null;
        if ($this->done || !is_object($doc)) {
            return;
        }
        try {
            // nur ganze Seiten, keine Schnipsel aus Ajax
            if ($doc->find('#main-wrapper')->length === 0 && $doc->find('#footer')->length === 0) {
                return;
            }
            $this->done = true;
            $data = $this->store->load();
            $parts = Placement::collect($data['banners'], $this->page());
            $body = $doc->find('body');
            if (isset($parts['top'])) {
                $body->prepend($parts['top']);
            }
            if (isset($parts['below_header'])) {
                $header = $this->first($doc, $data['sel_header'], self::HEADERS);
                $header !== null ? $header->after($parts['below_header']) : $body->prepend($parts['below_header']);
            }
            if (isset($parts['above_footer'])) {
                $footer = $this->first($doc, $data['sel_footer'], self::FOOTERS);
                $footer !== null ? $footer->before($parts['above_footer']) : $body->append($parts['above_footer']);
            }
            if (isset($parts['bottom_fixed'])) {
                $body->append($parts['bottom_fixed']);
            }
            $this->insertShopPositions($doc, $parts);
        } catch (\Throwable $e) {
            // Banner darf nie den Shop kaputt machen
            Shop::Container()->getLogService()->warning('MGD Infobanner: ' . $e->getMessage());
        }
    }

    /** was ist das für eine Seite @return array{types:list<string>,path:string} */
    private function page(): array
    {
        $type = Shop::getPageType();
        $map = [
            'home' => [\PAGE_STARTSEITE],
            'product' => [\PAGE_ARTIKEL],
            'category' => [\PAGE_ARTIKELLISTE],
            'content' => [\PAGE_EIGENE],
            'account' => [\PAGE_MEINKONTO, \PAGE_LOGIN, \PAGE_REGISTRIERUNG, \PAGE_BESTELLSTATUS, \PAGE_WUNSCHLISTE],
            'cart' => [\PAGE_WARENKORB],
            'checkout' => [\PAGE_WARENKORB, \PAGE_BESTELLVORGANG, \PAGE_BESTELLABSCHLUSS],
        ];

        return [
            'types' => array_keys(array_filter($map, static fn (array $list): bool => in_array($type, $list, true))),
            'path' => Config::relativePath((string) ($_SERVER['REQUEST_URI'] ?? '/'), (string) parse_url(Shop::getURL(), PHP_URL_PATH)),
        ];
    }

    /** @param array<string,string> $parts */
    private function insertShopPositions(object $doc, array $parts): void
    {
        // NOVA und daraus abgeleitete Templates: Nur passende Shop-Elemente verwenden.
        $targets = [
            'product_before_buy' => [['#buy_form #add-to-cart', '#add-to-cart', '#buy_form'], 'before'],
            'product_after_buy' => [['#buy_form #add-to-cart', '#add-to-cart', '#buy_form'], 'after'],
            'cart_before_items' => [['#cart-form', '#cart-content', '#content'], 'before'],
            'cart_after_items' => [['#cart-form', '#cart-content', '#content'], 'after'],
        ];
        foreach (array_intersect_key($targets, $parts) as $position => [$selectors, $method]) {
            $target = $this->first($doc, '', $selectors);
            if ($target !== null) {
                $target->{$method}($parts[$position]);
            }
        }
    }

    /** @param list<string> $selectors */
    private function first(object $doc, string $own, array $selectors): ?object
    {
        foreach ($own !== '' ? [$own, ...$selectors] : $selectors as $selector) {
            $hit = $doc->find($selector);
            if ($hit->length > 0) {
                return $hit->eq(0);
            }
        }

        return null;
    }
}
