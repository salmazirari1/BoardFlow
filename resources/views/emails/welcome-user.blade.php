<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bienvenue sur ANEP Governance</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #1f2937; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9fafb; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 14px; }
        .credentials { background: #dbeafe; border: 1px solid #3b82f6; padding: 15px; margin: 15px 0; border-radius: 5px; }
        .warning { background: #fef3c7; border: 1px solid #f59e0b; padding: 15px; margin: 15px 0; border-radius: 5px; }
        .button { display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ANEP Governance</h1>
            <p>Bienvenue sur la plateforme</p>
        </div>
        
        <div class="content">
            <h2>Bonjour {{ $user->name }},</h2>
            
            <p>Votre demande d'accès à la plateforme ANEP Governance a été approuvée. Votre compte a été créé avec succès.</p>
            
            <div class="credentials">
                <h3>Vos identifiants de connexion :</h3>
                <ul>
                    <li><strong>URL de connexion :</strong> <a href="{{ url('/enhanced-login') }}">{{ url('/enhanced-login') }}</a></li>
                    <li><strong>Email :</strong> {{ $user->email }}</li>
                    <li><strong>Mot de passe temporaire :</strong> {{ $temporaryPassword }}</li>
                </ul>
            </div>
            
            <div class="warning">
                <h3>⚠️ Important :</h3>
                <p>Pour des raisons de sécurité, vous devrez changer votre mot de passe lors de votre première connexion.</p>
            </div>
            
            <h3>Vos accès :</h3>
            <ul>
                <li><strong>Rôle :</strong> Personnel Administratif</li>
                <li><strong>Comités assignés :</strong> 
                    @foreach($user->assigned_committees as $committee)
                        {{ $committee }}{{ !$loop->last ? ', ' : '' }}
                    @endforeach
                </li>
                <li><strong>Permissions :</strong> Gestion des documents, préparation des réunions, planification</li>
            </ul>
            
            <p>Une fois connecté, vous pourrez :</p>
            <ul>
                <li>Accéder aux documents de vos comités assignés</li>
                <li>Participer aux réunions</li>
                <li>Gérer les actions et tâches</li>
                <li>Consulter les rapports et statistiques</li>
            </ul>
            
            <p style="text-align: center;">
                <a href="{{ url('/enhanced-login') }}" class="button">Se connecter maintenant</a>
            </p>
            
            <p>Si vous avez des questions ou besoin d'aide, n'hésitez pas à contacter l'équipe d'administration.</p>
        </div>
        
        <div class="footer">
            <p>Ce message a été envoyé automatiquement par la plateforme ANEP Governance.</p>
            <p>© {{ date('Y') }} ANEP Governance. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
