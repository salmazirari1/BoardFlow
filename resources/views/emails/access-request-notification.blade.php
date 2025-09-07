<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Demande d'accès {{ $action }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #1f2937; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9fafb; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 14px; }
        .status-approved { color: #059669; font-weight: bold; }
        .status-rejected { color: #dc2626; font-weight: bold; }
        .details { background: white; padding: 15px; margin: 15px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ANEP Governance</h1>
            <p>Demande d'accès {{ $action }}</p>
        </div>
        
        <div class="content">
            <h2>Bonjour,</h2>
            
            <p>Une demande d'accès à la plateforme ANEP Governance a été <span class="status-{{ $accessRequest->status === 'approved' ? 'approved' : 'rejected' }}">{{ $action }}</span>.</p>
            
            <div class="details">
                <h3>Détails de la demande :</h3>
                <ul>
                    <li><strong>Nom :</strong> {{ $accessRequest->name }}</li>
                    <li><strong>Email :</strong> {{ $accessRequest->email }}</li>
                    <li><strong>Poste :</strong> {{ $accessRequest->position }}</li>
                    <li><strong>Comités demandés :</strong> {{ $accessRequest->committees_names }}</li>
                    <li><strong>Raison :</strong> {{ $accessRequest->reason }}</li>
                    <li><strong>Date de demande :</strong> {{ $accessRequest->created_at->format('d/m/Y à H:i') }}</li>
                    <li><strong>Traîtée le :</strong> {{ $accessRequest->processed_at->format('d/m/Y à H:i') }}</li>
                </ul>
                
                @if($accessRequest->admin_notes)
                    <p><strong>Notes de l'administrateur :</strong> {{ $accessRequest->admin_notes }}</p>
                @endif
            </div>
            
            @if($accessRequest->status === 'approved')
                <p>Un compte utilisateur a été créé automatiquement avec les identifiants suivants :</p>
                <ul>
                    <li><strong>Email :</strong> {{ $accessRequest->email }}</li>
                    <li><strong>Mot de passe temporaire :</strong> password123</li>
                </ul>
                <p><strong>Important :</strong> L'utilisateur devra changer son mot de passe lors de sa première connexion.</p>
            @endif
            
            <p>Vous pouvez consulter tous les détails dans l'interface d'administration.</p>
        </div>
        
        <div class="footer">
            <p>Ce message a été envoyé automatiquement par la plateforme ANEP Governance.</p>
            <p>© {{ date('Y') }} ANEP Governance. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
