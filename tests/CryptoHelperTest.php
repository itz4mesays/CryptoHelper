<?php

namespace Oyedele\CryptoHelper\Tests;

use Oyedele\CryptoHelper\Config;
use Oyedele\CryptoHelper\CryptoHelper;
use PHPUnit\Framework\TestCase;

class CryptoHelperTest extends TestCase
{
    private string $key = 'enter-key-here';

    protected function setUp(): void
    {
        Config::set('key', $this->key);
        Config::set('cipher', 'AES-128-ECB');
        Config::set('options', OPENSSL_RAW_DATA);
    }

    public function testEncryptionAndDecryptionWorks(): void
    {
        $original  = 'hello world';
        $encrypted = CryptoHelper::encrypt($original); // no key passed, picks from Config
        $decrypted = CryptoHelper::decrypt($encrypted); // same here

        $this->assertSame($original, $decrypted);
    }

    public function testEncryptEmptyString(): void
    {
        $encrypted = CryptoHelper::encrypt('');
        $this->assertNotEmpty($encrypted);
    }

    public function testDecryptInvalidStringReturnsFalse(): void
    {
        $decrypted = CryptoHelper::decrypt('this-is-an-invalid-data');
        $this->assertFalse($decrypted);
    }
}
