<?php

namespace Oyedele\CryptoHelper;

class CryptoHelper
{
    public static function encrypt(string $data, ?string $key = null): string|false
    {
        $cipher  = self::getConfig('cipher', 'AES-128-ECB');
        $options = self::getConfig('options', OPENSSL_RAW_DATA);
        $key     = $key ?? self::getConfig('key');

        if (!$key) {
            throw new \InvalidArgumentException('Encryption key is required.');
        }

        return base64_encode(
            openssl_encrypt(
                data: $data,
                cipher_algo: $cipher,
                passphrase: $key,
                options: $options
            )
        );
    }

    public static function decrypt(string $data, ?string $key = null): string|false
    {
        $cipher  = self::getConfig('cipher', 'AES-128-ECB');
        $options = self::getConfig('options', OPENSSL_RAW_DATA);
        $key     = $key ?? self::getConfig('key');

        if (!$key) {
            throw new \InvalidArgumentException('Decryption key is required.');
        }

        return openssl_decrypt(
            base64_decode($data),
            cipher_algo: $cipher,
            passphrase: $key,
            options: $options
        );
    }

    private static function getConfig(string $key, mixed $default = null): mixed
    {
        if (function_exists('config')) {
            return config("crypto-helper.$key", $default);
        }

        return Config::get($key, $default);
    }
}
