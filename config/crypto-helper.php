<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Cipher
    |--------------------------------------------------------------------------
    |
    | This value determines the default cipher to be used for encryption
    | and decryption. You may change it as needed.
    |
    */
    'cipher' => 'AES-128-ECB',

    /*
    |--------------------------------------------------------------------------
    | OpenSSL Options
    |--------------------------------------------------------------------------
    |
    | The options passed to OpenSSL during encryption and decryption.
    | The default is OPENSSL_RAW_DATA.
    |
    */
    'options' => OPENSSL_RAW_DATA,
];
