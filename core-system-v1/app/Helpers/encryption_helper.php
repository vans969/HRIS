<?php

/**
 * Encrypt a string to be used in URL (safe & clean)
 *
 * @param string $string
 * @return string
 */
function encrypt_url(string $string): string
{
    $encrypter = \Config\Services::encrypter();
    $encrypted = $encrypter->encrypt($string);
    // URL-safe base64: + => -, / => _, = removed
    return rtrim(strtr(base64_encode($encrypted), '+/', '-_'), '=');
}

/**
 * Decrypt a string that was encrypted by encrypt_url()
 *
 * @param string $string
 * @return string|null
 */
function decrypt_url(string $string): ?string
{
    try {
        $encrypter = \Config\Services::encrypter();
        // Pad with = to make base64 valid again
        $string = strtr($string, '-_', '+/');
        $padding = strlen($string) % 4;
        if ($padding > 0) {
            $string .= str_repeat('=', 4 - $padding);
        }
        return $encrypter->decrypt(base64_decode($string));
    } catch (\Exception $e) {
        return null;
    }
}

function decrypt_from_ci3_static_iv(string $string): ?string
{
    try {
       $security = parse_ini_file(APPPATH . 'Helpers/security.ini');
        $secret_key = $security["encryption_key"];
        $secret_iv = $security["iv"];
        $encrypt_method = $security["encryption_mechanism"]; // Harus 'AES-256-CBC'

        // Sama seperti di CI3
        $key = hash("sha256", $secret_key);
        $iv = substr(hash("sha256", $secret_iv), 0, 16);

        $decrypted = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        return $decrypted;
    } catch (\Exception $e) {
        log_message('error', 'Decrypt CI3 Gagal: ' . $e->getMessage());
        return null;
    }
}


