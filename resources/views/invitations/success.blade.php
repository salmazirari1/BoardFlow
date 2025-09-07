<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation traitée</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            text-align: center;
        }
        .success-card {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 30px;
            margin: 20px 0;
        }
        .meeting-info {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px;
        }
    </style>
</head>
<body>
    <div class="success-card">
        <h1>✅ {{ $message }}</h1>
        <p>Merci pour votre réponse.</p>
    </div>

    <div class="meeting-info">
        <h2>Détails de la réunion</h2>
        <p><strong>Titre :</strong> {{ $meeting->title }}</p>
        <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($meeting->date)->format('d/m/Y') }}</p>
        <p><strong>Heure :</strong> {{ $meeting->time }}</p>
        <p><strong>Durée :</strong> {{ $meeting->duration }} minutes</p>
        @if($meeting->location)
            <p><strong>Lieu :</strong> {{ $meeting->location }}</p>
        @endif
    </div>

    <div>
        <a href="{{ url('/') }}" class="btn">Retour à l'accueil</a>
    </div>
</body>
</html> 