<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner\src;

use JTL\Shop;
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
            $type = Shop::getPageType();
            $parts = Placement::collect(
                $data['banners'],
                $type === \PAGE_STARTSEITE,
                in_array($type, [\PAGE_WARENKORB, \PAGE_BESTELLVORGANG, \PAGE_BESTELLABSCHLUSS], true)
            );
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
        } catch (\Throwable $e) {
            // Banner darf nie den Shop kaputt machen
            Shop::Container()->getLogService()->warning('MGD Infobanner: ' . $e->getMessage());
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
