<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

/**
 * The one place that talks to Midtrans Snap. Kept small so tests can swap it for a fake.
 */
class MidtransSnap
{
    /** Both keys are needed: the server key to create a token, the client key for snap.js. */
    public function isConfigured(): bool
    {
        return filled(config('midtrans.server_key')) && filled(config('midtrans.client_key'));
    }

    /** Snap token for a transaction; throws when Midtrans refuses it. */
    public function token(array $transaction): string
    {
        self::configure();
        // Point payment notifications at this app, so nothing has to be set in the Midtrans dashboard.
        Config::$overrideNotifUrl = route('midtrans.callback');

        return Snap::getSnapToken($transaction);
    }

    public static function configure(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = (bool) config('midtrans.is_sanitized');
        Config::$is3ds = (bool) config('midtrans.is_3ds');
    }
}
