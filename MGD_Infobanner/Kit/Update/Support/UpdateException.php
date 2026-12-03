<?php

declare(strict_types=1);

namespace Plugin\MGD_Infobanner\Kit\Update\Support;

// Fehler im Update-Ablauf. Meldungen enthalten nie Token, URLs mit Query oder Schlüssel
class UpdateException extends \RuntimeException
{
}
