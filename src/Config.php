<?php

namespace Oyedele\CryptoHelper;

class Config
{
    /**
     * Default config values (for non-Laravel usage).
     */
    private static array $defaults = [
        'cipher'  => 'AES-128-ECB',
        'options' => OPENSSL_RAW_DATA,
    ];

    /**
     * Store overrides set at runtime.
     */
    private static array $overrides = [];

    /**
     * Set a config value at runtime.
     */
    public static function set(string $key, mixed $value): void
    {
        self::$overrides[$key] = $value;
    }

    /**
     * Get a config value, falling back to defaults.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        // Priority 1: explicit override
        if (array_key_exists($key, self::$overrides)) {
            return self::$overrides[$key];
        }

        // Priority 2: built-in defaults
        if (array_key_exists($key, self::$defaults)) {
            return self::$defaults[$key];
        }

        // Priority 3: fallback param
        return $default;
    }
}
