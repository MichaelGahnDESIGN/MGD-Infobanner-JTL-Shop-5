<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner\Kit\Update\Http;

final class HttpResponse
{
    public function __construct(public readonly int $status, public readonly string $body = '')
    {
    }
}
