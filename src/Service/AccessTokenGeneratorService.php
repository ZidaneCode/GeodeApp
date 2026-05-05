<?php
namespace App\Service;

class AccessTokenGeneratorService
{
    private string $secret;
    private int $length;

    public function __construct(string $secret="zidanekkk", int $length = 15)
    {
        if (empty($secret)) {
            throw new \InvalidArgumentException('Token secret must be provided.');
        }
        $this->secret = $secret;
        $this->length = $length;
    }

    /**
     * Génère un token d'accès aléatoire de $this->length caractères
     * basé sur nom, email et une clé secrète.
     */
    public function generateRandomToken(string $firstName, string $lastName, string $email): string
    {
        // Étape 1 : Base d'identité utilisateur
        $identity = $this->normalize($firstName) . '|' . $this->normalize($lastName) . '|' . strtolower(trim($email));

        // Étape 2 : Génère un composant aléatoire cryptographique
        $random = bin2hex(random_bytes(16)); // 32 caractères hex aléatoires

        // Étape 3 : Crée un HMAC SHA-256 basé sur identité + random + clé secrète
        $raw = hash_hmac('sha256', $identity . '|' . $random, $this->secret, true);

        // Étape 4 : Encode en base64url
        $b64 = rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');

        // Étape 5 : Nettoie pour ne garder que des caractères alphanumériques
        $safe = preg_replace('/[^A-Za-z0-9]/', '', $b64);

        // Étape 6 : Tronque à la longueur voulue (15 par défaut)
        return substr($safe, 0, $this->length);
    }

    private function normalize(string $s): string
    {
        $s = trim($s);
        $normalized = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
        $normalized = preg_replace('/[^A-Za-z0-9]/', '', $normalized);
        return strtolower($normalized);
    }
}
