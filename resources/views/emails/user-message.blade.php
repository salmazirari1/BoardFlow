<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111827;">
    <div style="max-width:600px;margin:0 auto;padding:24px;border:1px solid #E5E7EB;border-radius:8px;">
        <h2 style="margin:0 0 12px 0;">{{ $subjectLine }}</h2>
        @if(!empty($committee))
            <p style="margin:0 0 8px 0;color:#6B7280;">Comité: <strong>{{ ucfirst($committee) }}</strong></p>
        @endif
        @if(!empty($senderName))
            <p style="margin:0 0 16px 0;color:#6B7280;">De: <strong>{{ $senderName }}</strong></p>
        @endif
        <div style="padding:12px 0;white-space:pre-wrap;line-height:1.5;">{!! nl2br(e($content)) !!}</div>
        <hr style="border:none;border-top:1px solid #E5E7EB;margin:24px 0;" />
        <p style="font-size:12px;color:#6B7280;">Ceci est un message interne transmis par la plateforme ANEP.</p>
    </div>
  </body>
</html>
