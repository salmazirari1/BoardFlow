<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation à la réunion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .meeting-details {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 10px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }
        .btn-accept {
            background-color: #28a745;
            color: white;
        }
        .btn-decline {
            background-color: #dc3545;
            color: white;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            font-size: 14px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Invitation à la réunion</h1>
        <p>Bonjour {{ $participant->user ? $participant->user->name : $participant->name }},</p>
        <p>Vous êtes invité(e) à participer à une réunion.</p>
    </div>

    <div class="meeting-details">
        <h2>{{ $meeting->title }}</h2>
        
        <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($meeting->date)->format('d/m/Y') }}</p>
        <p><strong>Heure :</strong> {{ $meeting->time }}</p>
        <p><strong>Durée :</strong> {{ $meeting->duration }} minutes</p>
        
        @if($meeting->location)
            <p><strong>Lieu :</strong> {{ $meeting->location }}</p>
        @endif
        
        @if($meeting->description)
            <p><strong>Description :</strong></p>
            <p>{{ $meeting->description }}</p>
        @endif
        
        <p><strong>Votre rôle :</strong> {{ $participant->role }}</p>
    </div>

    <div class="buttons">
        <a href="{{ $acceptUrl }}" class="btn btn-accept">✅ Accepter l'invitation</a>
        <a href="{{ $declineUrl }}" class="btn btn-decline">❌ Décliner l'invitation</a>
    </div>

    <div class="footer">
        <p>Cette invitation a été envoyée automatiquement par la plateforme ANEP Governance.</p>
        <p>Si vous avez des questions, veuillez contacter l'organisateur de la réunion.</p>
    </div>
</body>
</html> 