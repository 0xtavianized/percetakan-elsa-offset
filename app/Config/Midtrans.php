<?php

namespace Config;

use Midtrans\Config as MidtransConfig;

class Midtrans
{
    public static function config()
    {
        \Midtrans\Config::$serverKey = 'SB-Mid-server-kFSdivzVNRJloVn7kXJxO9NL';
        \Midtrans\Config::$clientKey = 'SB-Mid-client-3tzrUI2pqvmp5oyY';
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = true;
    }
    
}
