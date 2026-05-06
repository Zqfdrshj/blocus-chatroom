<?php
    // ENCRYP.PHP
    include_once "config.php";

    // Create sha256 keys from master key
    function derive_keys($key)
    {
        $enc_key = hash('sha256', $key . 'enc', true);
        $mac_key = hash('sha256', $key . 'mac', true);

        return [$enc_key, $mac_key];
    }

    // Encrypt the data with sha256 keys
    function encrypt($data)
    {
        list($enc_key, $mac_key) = derive_keys(KEY);

        $cipher = ENCRYPTION_METHOD;
        $ivlen = openssl_cipher_iv_length($cipher);
        $iv = random_bytes($ivlen);

        $ciphertext_raw = openssl_encrypt($data, $cipher, $enc_key, OPENSSL_RAW_DATA, $iv);

        $hmac = hash_hmac('sha256', $ciphertext_raw, $mac_key, true);

        return base64_encode($iv . $hmac . $ciphertext_raw);
    }

    // Decipher the provided encrypter data
    function decrypt($data)
    {
        list($enc_key, $mac_key) = derive_keys(KEY);

        $cipher = ENCRYPTION_METHOD;
        $c = base64_decode($data);

        $ivlen = openssl_cipher_iv_length($cipher);

        $iv = substr($c, 0, $ivlen);
        $hmac = substr($c, $ivlen, 32);
        $ciphertext_raw = substr($c, $ivlen + 32);

        $calcmac = hash_hmac('sha256', $ciphertext_raw, $mac_key, true);

        if (!hash_equals($hmac, $calcmac)) {
        return false;
    }

        return openssl_decrypt($ciphertext_raw, $cipher, $enc_key, OPENSSL_RAW_DATA, $iv);
    }
?>
