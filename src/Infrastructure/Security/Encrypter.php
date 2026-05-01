<?php
declare(strict_types=1);

namespace TubeDeskSpace\Infrastructure\Security;

use RuntimeException;

final class Encrypter
{
    private string $key;

    public function __construct(string $base64Key, private string $cipher = 'aes-256-gcm')
    {
        $key = base64_decode($base64Key, true);
        if ($key === false || strlen($key) !== 32) {
            throw new RuntimeException('APP_KEY inválida. Gere com: php -r "echo base64_encode(random_bytes(32));"');
        }
        $this->key = $key;
    }

    public function encrypt(string $plaintext): string
    {
        $iv  = random_bytes(12);
        $tag = '';
        $ct  = openssl_encrypt($plaintext, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv, $tag);
        if ($ct === false) throw new RuntimeException('Falha ao criptografar.');
        return base64_encode($iv . $tag . $ct);
    }

    public function decrypt(string $payload): string
    {
        $raw = base64_decode($payload, true);
        if ($raw === false || strlen($raw) < 28) throw new RuntimeException('Payload inválido.');
        $iv  = substr($raw, 0, 12);
        $tag = substr($raw, 12, 16);
        $ct  = substr($raw, 28);
        $pt  = openssl_decrypt($ct, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv, $tag);
        if ($pt === false) throw new RuntimeException('Falha ao descriptografar.');
        return $pt;
    }
}
