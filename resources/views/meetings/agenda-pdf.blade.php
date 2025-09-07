<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111827; }
        h1 { font-size: 20px; margin: 0 0 8px 0; }
        h2 { font-size: 14px; margin: 16px 0 8px 0; }
        .meta { color: #6B7280; margin-bottom: 16px; }
        .item { border: 1px solid #E5E7EB; padding: 8px; border-radius: 6px; margin-bottom: 8px; }
        .row { display: flex; justify-content: space-between; }
        .title { font-weight: bold; }
        .notes { color: #374151; margin-top: 6px; }
        .small { font-size: 11px; color: #6B7280; }
    </style>
</head>
<body>
    <h1>Agenda — {{ $meeting->title }}</h1>
    <div class="meta">
        Comité: {{ $meeting->committee->name ?? '-' }} — Date: {{ optional($meeting->date)->format('d/m/Y') }} — Heure: {{ $meeting->time ?? '--:--' }} — Lieu: {{ $meeting->location ?? '-' }}
    </div>

    @php $total = 0; @endphp
    @foreach($items as $i)
        @php $total += (int)($i['duration'] ?? 0); @endphp
        <div class="item">
            <div class="row">
                <div class="title">{{ $i['order'] ?? '-' }}. {{ $i['title'] ?? '' }}</div>
                <div>{{ (int)($i['duration'] ?? 0) }} min</div>
            </div>
            <div class="small">Intervenant: {{ $i['speaker'] ?? '-' }} — Type: {{ $i['type'] ?? '-' }}</div>
            @if(!empty($i['documents']))
                <div class="small">Documents: {{ collect($i['documents'])->pluck('name')->join(', ') }}</div>
            @endif
            @if(!empty($i['notes']))
                <div class="notes">{{ $i['notes'] }}</div>
            @endif
        </div>
    @endforeach

    <h2>Durée totale: {{ $total }} min</h2>
</body>
</html>