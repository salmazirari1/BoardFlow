<?php

namespace App\Services;

use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\ImagickImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Log;

class MFAService
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Générer une nouvelle clé secrète MFA
     */
    public function generateSecret(): string
    {
        return $this->google2fa->generateSecretKey();
    }

    /**
     * Générer un QR code pour l'application d'authentification
     */
    public function generateQRCode(string $secret, string $email, string $issuer = 'ANEP Governance'): string
    {
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            $issuer,
            $email,
            $secret
        );

        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new ImagickImageBackEnd()
        );

        $writer = new PngWriter();
        $result = $writer->write($renderer->render($this->google2fa->getQRCodeProvider()->qrCode($qrCodeUrl)));

        return 'data:image/png;base64,' . base64_encode($result->getString());
    }

    /**
     * Vérifier un code TOTP
     */
    public function verifyCode(string $secret, string $code, int $window = 1): bool
    {
        try {
            return $this->google2fa->verifyKey($secret, $code, $window);
        } catch (\Exception $e) {
            Log::error('MFA verification error', [
                'error' => $e->getMessage(),
                'secret' => substr($secret, 0, 10) . '...',
                'code' => $code
            ]);
            return false;
        }
    }

    /**
     * Générer un code temporaire pour les tests (30 secondes)
     */
    public function generateTemporaryCode(string $secret): string
    {
        return $this->google2fa->getCurrentOtp($secret);
    }

    /**
     * Obtenir le temps restant avant le prochain code (en secondes)
     */
    public function getTimeRemaining(): int
    {
        return 30 - (time() % 30);
    }

    /**
     * Vérifier si un code est valide avec une fenêtre de tolérance
     */
    public function verifyCodeWithWindow(string $secret, string $code, int $window = 2): bool
    {
        // Vérifier le code actuel et les codes précédents/suivants
        for ($i = -$window; $i <= $window; $i++) {
            if ($this->google2fa->verifyKey($secret, $code, $i)) {
                return true;
            }
        }
        return false;
    }
}
