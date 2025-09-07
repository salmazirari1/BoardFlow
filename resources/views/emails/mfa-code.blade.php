<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code de vérification MFA - ANEP</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #2d3748;
        }
        .code-section {
            background-color: #f7fafc;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            margin: 25px 0;
        }
        .code-label {
            font-size: 14px;
            color: #4a5568;
            margin-bottom: 10px;
            font-weight: 500;
        }
        .mfa-code {
            font-size: 32px;
            font-weight: bold;
            color: #2b6cb0;
            letter-spacing: 4px;
            font-family: 'Courier New', monospace;
            background-color: #ebf8ff;
            padding: 15px 25px;
            border-radius: 6px;
            display: inline-block;
            margin: 10px 0;
        }
        .instructions {
            background-color: #fff5f5;
            border-left: 4px solid #f56565;
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 6px 6px 0;
        }
        .instructions h3 {
            margin: 0 0 15px 0;
            color: #c53030;
            font-size: 16px;
        }
        .instructions ul {
            margin: 0;
            padding-left: 20px;
        }
        .instructions li {
            margin-bottom: 8px;
            color: #4a5568;
        }
        .qr-section {
            background-color: #f0fff4;
            border: 1px solid #c6f6d5;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
            text-align: center;
        }
        .qr-section h3 {
            margin: 0 0 15px 0;
            color: #22543d;
            font-size: 16px;
        }
        .secret-key {
            font-family: 'Courier New', monospace;
            background-color: #edf2f7;
            padding: 10px;
            border-radius: 4px;
            color: #2d3748;
            font-size: 14px;
            word-break: break-all;
        }
        .footer {
            background-color: #2d3748;
            color: white;
            padding: 25px 30px;
            text-align: center;
            font-size: 14px;
        }
        .footer p {
            margin: 5px 0;
            opacity: 0.8;
        }
        .warning {
            background-color: #fffaf0;
            border: 1px solid #f6ad55;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
            color: #744210;
            font-size: 14px;
        }
        .warning strong {
            color: #c05621;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 Authentification Multi-Facteurs</h1>
            <p>Plateforme de Gouvernance Documentaire ANEP</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                Bonjour <strong>{{ $userName }}</strong>,
            </div>
            
            <p>Votre compte administrateur a été créé avec succès sur la plateforme de gouvernance documentaire ANEP. Pour des raisons de sécurité, l'authentification multi-facteurs (MFA) est obligatoire pour les administrateurs.</p>
            
            <div class="code-section">
                <div class="code-label">Votre code de vérification MFA :</div>
                <div class="mfa-code">{{ $mfaCode }}</div>
                <p style="margin: 10px 0 0 0; font-size: 12px; color: #718096;">
                    Ce code est temporaire et changera toutes les 30 secondes
                </p>
            </div>
            
            <div class="instructions">
                <h3>📱 Instructions de configuration :</h3>
                <ul>
                    <li>Téléchargez une application d'authentification (Google Authenticator, Authy, Microsoft Authenticator)</li>
                    <li>Scannez le QR code ci-dessous ou entrez manuellement la clé secrète</li>
                    <li>Utilisez le code généré par l'application pour vous connecter</li>
                    <li>Conservez ce code en lieu sûr pour les tests initiaux</li>
                </ul>
            </div>
            
            @if($qrCodeUrl)
            <div class="qr-section">
                <h3>📋 QR Code pour configuration :</h3>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qrCodeUrl) }}" 
                     alt="QR Code MFA" 
                     style="border: 1px solid #ddd; border-radius: 8px; margin: 10px 0;">
                <p style="margin: 10px 0 0 0; font-size: 12px; color: #718096;">
                    Scannez ce QR code avec votre application d'authentification
                </p>
            </div>
            @endif
            
            @if($secret)
            <div class="qr-section">
                <h3>🔑 Clé secrète (si scan impossible) :</h3>
                <div class="secret-key">{{ $secret }}</div>
                <p style="margin: 10px 0 0 0; font-size: 12px; color: #718096;">
                    Entrez manuellement cette clé dans votre application d'authentification
                </p>
            </div>
            @endif
            
            <div class="warning">
                <strong>⚠️ Important :</strong> Ne partagez jamais ce code ou cette clé secrète avec quiconque. 
                L'équipe ANEP ne vous demandera jamais ces informations par email ou téléphone.
            </div>
            
            <p style="margin-top: 30px; color: #4a5568;">
                Si vous rencontrez des difficultés, contactez l'équipe technique ANEP.
            </p>
        </div>
        
        <div class="footer">
            <p><strong>Plateforme de Gouvernance Documentaire ANEP</strong></p>
            <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre</p>
            <p>© {{ date('Y') }} ANEP. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html> 