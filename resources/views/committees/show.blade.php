@extends('layouts.app')

@section('content')
@php
    $committeeTypes = [
        'audit' => [
            'title' => "Comité d'Audit",
            'subtitle' => 'Contrôle et supervision financière',
            'color' => 'bg-blue-600',
            'icon' => 'M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z', // shield
            'actions' => ['Nouveau Rapport', 'Analyse Risques', 'Conformité']
        ],
        'governance' => [
            'title' => 'Comité de Gouvernance',
            'subtitle' => 'Politiques et procédures',
            'color' => 'bg-green-600',
            'icon' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z', // settings
            'actions' => ['Nouvelle Politique', 'Workflow', 'Approbation']
        ],
        'strategic' => [
            'title' => 'Comité des Orientations Stratégiques',
            'subtitle' => 'Vision et stratégie long terme',
            'color' => 'bg-purple-600',
            'icon' => 'M12 2v20M2 12h20', // target
            'actions' => ['Plan Stratégique', 'Timeline', 'Objectifs']
        ],
        'board' => [
            'title' => "Conseil d'Administration",
            'subtitle' => 'Direction exécutive',
            'color' => 'bg-amber-600',
            'icon' => 'M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z', // crown
            'actions' => ['Résumé Exécutif', 'Décisions', 'Gouvernance']
        ],
    ];
    $type = strtolower(Str::slug($committee->type ?? 'audit'));
    $config = $committeeTypes[$type] ?? $committeeTypes['audit'];
    $tabs = [
        ['key' => 'overview', 'label' => "Vue d'ensemble", 'icon' => 'BarChart3'],
        ['key' => 'documents', 'label' => 'Documents', 'icon' => 'FileText'],
        ['key' => 'workflow', 'label' => 'Workflow', 'icon' => 'GitBranch'],
        ['key' => 'members', 'label' => 'Membres', 'icon' => 'Users'],
        ['key' => 'calendar', 'label' => 'Calendrier', 'icon' => 'Calendar'],
    ];
    $activeTab = request('tab', 'overview');
@endphp
<div class="bg-surface border-b border-border">
    <div class="max-w-7xl mx-auto px-6 py-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 {{ $config['color'] }} rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="{{ $config['icon'] }}" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-heading font-bold text-2xl text-text-primary">{{ $committee->name }}</h1>
                    <p class="font-body text-sm text-text-secondary">{{ $config['subtitle'] }}</p>
                </div>
            </div>
            <div class="lg:w-80">
                <span class="block text-xs text-text-secondary">Type : <span class="font-semibold">{{ ucfirst($committee->type) }}</span></span>
            </div>
        </div>
        <div class="mt-6 flex flex-wrap gap-3">
            @foreach($config['actions'] as $action)
                <button class="border border-border rounded-lg px-4 py-2 text-sm font-semibold text-text-primary hover:bg-primary hover:text-primary-foreground flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 5v14M5 12h14"/></svg>
                    {{ $action }}
                </button>
            @endforeach
            <button class="border-none bg-transparent text-text-secondary hover:text-text-primary px-4 py-2 rounded-lg flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="16" y1="8" x2="8" y2="16"/><line x1="8" y1="8" x2="16" y2="16"/></svg>
                Plus d'actions
            </button>
        </div>
    </div>
</div>
<!-- Tabs -->
<div class="bg-surface border-b border-border">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex space-x-6 pt-4">
            @foreach($tabs as $tab)
                <a href="?type={{ $type }}&tab={{ $tab['key'] }}" class="flex items-center gap-2 px-4 py-2 rounded-t-lg font-semibold transition-smooth {{ $activeTab === $tab['key'] ? 'text-primary border-b-2 border-primary bg-muted' : 'text-text-secondary hover:text-primary' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        @if($tab['icon']==='BarChart3')<path d="M3 3v18h18"/><path d="M9 17V9M15 17V13"/>@endif
                        @if($tab['icon']==='FileText')<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>@endif
                        @if($tab['icon']==='GitBranch')<path d="M6 3v12"/><circle cx="6" cy="18" r="3"/><path d="M6 15v-2a2 2 0 0 1 2-2h8"/><circle cx="18" cy="6" r="3"/>@endif
                        @if($tab['icon']==='Users')<path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>@endif
                        @if($tab['icon']==='Calendar')<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>@endif
                    </svg>
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</div>
<!-- Tab Content -->
<div class="max-w-7xl mx-auto px-6 py-10">
    @if($activeTab === 'overview')
        {{-- Metrics dynamiques selon le type de comité --}}
        @php
            $metricsByType = [
                'audit' => [
                    ['label' => 'Rapports en cours', 'value' => 8, 'change' => '+2', 'trend' => 'up', 'icon' => 'M3 3v18h18 M9 17V9M15 17V13', 'color' => 'text-blue-600', 'bg' => 'bg-blue-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                    ['label' => 'Risques identifiés', 'value' => 23, 'change' => '-5', 'trend' => 'down', 'icon' => 'M7 2 17 2 17 22 7 22 7 2 M12 8 12 12 M12 16 12 16', 'color' => 'text-red-600', 'bg' => 'bg-red-100', 'trendColor' => 'text-error', 'trendIcon' => 'M19 13H5v-2h14v2z'],
                    ['label' => 'Conformité', 'value' => '94%', 'change' => '+3%', 'trend' => 'up', 'icon' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z', 'color' => 'text-green-600', 'bg' => 'bg-green-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                    ['label' => 'Actions correctives', 'value' => 12, 'change' => '0', 'trend' => 'stable', 'icon' => 'M3 3h18v18H3V3zm6 8l3 3 6-6', 'color' => 'text-amber-600', 'bg' => 'bg-amber-100', 'trendColor' => 'text-text-secondary', 'trendIcon' => 'M5 12h14'],
                ],
                'governance' => [
                    ['label' => 'Politiques actives', 'value' => 156, 'change' => '+8', 'trend' => 'up', 'icon' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20', 'color' => 'text-green-600', 'bg' => 'bg-green-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                    ['label' => 'En révision', 'value' => 24, 'change' => '-3', 'trend' => 'down', 'icon' => 'M12 20h9', 'color' => 'text-blue-600', 'bg' => 'bg-blue-100', 'trendColor' => 'text-error', 'trendIcon' => 'M19 13H5v-2h14v2z'],
                    ['label' => 'Approbations', 'value' => 18, 'change' => '+6', 'trend' => 'up', 'icon' => 'M9 12l2 2 4-4', 'color' => 'text-purple-600', 'bg' => 'bg-purple-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                    ['label' => 'Workflows actifs', 'value' => 7, 'change' => '+1', 'trend' => 'up', 'icon' => 'M6 3v12', 'color' => 'text-amber-600', 'bg' => 'bg-amber-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                ],
                'strategic' => [
                    ['label' => 'Objectifs 2025', 'value' => 32, 'change' => '+4', 'trend' => 'up', 'icon' => 'M12 2v20M2 12h20', 'color' => 'text-purple-600', 'bg' => 'bg-purple-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                    ['label' => 'Progression', 'value' => '67%', 'change' => '+12%', 'trend' => 'up', 'icon' => 'M23 3v18', 'color' => 'text-green-600', 'bg' => 'bg-green-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                    ['label' => 'Projets actifs', 'value' => 15, 'change' => '+2', 'trend' => 'up', 'icon' => 'M6 3v12', 'color' => 'text-blue-600', 'bg' => 'bg-blue-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                    ['label' => 'Jalons atteints', 'value' => '89%', 'change' => '+5%', 'trend' => 'up', 'icon' => 'M12 2v20', 'color' => 'text-amber-600', 'bg' => 'bg-amber-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                ],
                'board' => [
                    ['label' => 'Décisions prises', 'value' => 47, 'change' => '+8', 'trend' => 'up', 'icon' => 'M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z', 'color' => 'text-amber-600', 'bg' => 'bg-amber-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                    ['label' => 'En attente', 'value' => 12, 'change' => '-2', 'trend' => 'down', 'icon' => 'M12 20h9', 'color' => 'text-blue-600', 'bg' => 'bg-blue-100', 'trendColor' => 'text-error', 'trendIcon' => 'M19 13H5v-2h14v2z'],
                    ['label' => 'Résolutions', 'value' => 28, 'change' => '+5', 'trend' => 'up', 'icon' => 'M9 12l2 2 4-4', 'color' => 'text-green-600', 'bg' => 'bg-green-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                    ['label' => 'Participation', 'value' => '92%', 'change' => '+3%', 'trend' => 'up', 'icon' => 'M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2', 'color' => 'text-purple-600', 'bg' => 'bg-purple-100', 'trendColor' => 'text-success', 'trendIcon' => 'M5 12l5 5 10-10'],
                ],
            ];
            $metrics = $metricsByType[$type] ?? $metricsByType['audit'];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            @foreach($metrics as $metric)
                <div class="bg-card border border-border rounded-lg p-6 hover:elevation-1 transition-smooth">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 {{ $metric['bg'] }} rounded-lg flex items-center justify-center {{ $metric['color'] }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="{{ $metric['icon'] }}" />
                            </svg>
                        </div>
                        <div class="flex items-center space-x-1 {{ $metric['trendColor'] }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="{{ $metric['trendIcon'] }}" />
                            </svg>
                            <span class="font-data text-xs font-medium">{{ $metric['change'] }}</span>
                        </div>
                    </div>
                    <p class="font-heading font-bold text-2xl text-text-primary mb-1">{{ $metric['value'] }}</p>
                    <p class="font-body text-sm text-text-secondary">{{ $metric['label'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-10">
            <div>
                <div class="bg-card border border-border rounded-lg p-6 mb-8">
                    <h2 class="font-heading font-semibold text-xl text-text-primary mb-2">Documents du Comité</h2>
                    <p class="font-body text-sm text-text-secondary mb-4">Gestion centralisée des documents de gouvernance</p>
                    @php
                        $docsByType = [
                            'audit' => [
                                ['label' => "Rapports d'audit", 'count' => 24, 'icon' => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>', 'color' => 'text-blue-600'],
                                ['label' => 'Matrices de risques', 'count' => 12, 'icon' => '<polygon points="7 2 17 2 17 22 7 22 7 2"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12" y2="16"/>', 'color' => 'text-red-600'],
                                ['label' => 'Documents réglementaires', 'count' => 18, 'icon' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z"/>', 'color' => 'text-green-600'],
                                ['label' => 'Actions correctives', 'count' => 8, 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><polyline points="9 11 12 14 22 4"/>', 'color' => 'text-amber-600'],
                            ],
                            'governance' => [
                                ['label' => 'Politiques', 'count' => 42, 'icon' => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>', 'color' => 'text-green-600'],
                                ['label' => 'Procédures', 'count' => 19, 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'text-blue-600'],
                                ['label' => 'Approbations', 'count' => 7, 'icon' => '<path d="M9 12l2 2 4-4"/>', 'color' => 'text-purple-600'],
                                ['label' => 'Workflows', 'count' => 3, 'icon' => '<path d="M6 3v12"/>', 'color' => 'text-amber-600'],
                            ],
                            'strategic' => [
                                ['label' => 'Plans stratégiques', 'count' => 5, 'icon' => '<path d="M12 2v20M2 12h20"/>', 'color' => 'text-purple-600'],
                                ['label' => 'Objectifs', 'count' => 11, 'icon' => '<path d="M23 3v18"/>', 'color' => 'text-green-600'],
                                ['label' => 'Projets', 'count' => 15, 'icon' => '<path d="M6 3v12"/>', 'color' => 'text-blue-600'],
                                ['label' => 'Jalons', 'count' => 9, 'icon' => '<path d="M12 2v20"/>', 'color' => 'text-amber-600'],
                            ],
                            'board' => [
                                ['label' => 'Décisions', 'count' => 47, 'icon' => '<path d="M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z"/>', 'color' => 'text-amber-600'],
                                ['label' => 'Résolutions', 'count' => 28, 'icon' => '<path d="M9 12l2 2 4-4"/>', 'color' => 'text-green-600'],
                                ['label' => 'PV', 'count' => 12, 'icon' => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>', 'color' => 'text-blue-600'],
                                ['label' => 'Participation', 'count' => 92, 'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/>', 'color' => 'text-purple-600'],
                            ],
                        ];
                        $docs = $docsByType[$type] ?? $docsByType['audit'];
                    @endphp
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        @foreach($docs as $doc)
                            <div class="bg-muted rounded-lg p-4 flex flex-col items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 {{ $doc['color'] }} mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">{!! $doc['icon'] !!}</svg>
                                <span class="font-bold text-lg text-text-primary">{{ $doc['count'] }}</span>
                                <span class="text-xs text-text-secondary">{{ $doc['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <button class="w-full mt-2 border border-primary text-primary rounded-lg py-2 font-semibold hover:bg-primary hover:text-primary-foreground transition">Voir tous les documents</button>
                </div>
            </div>
            <div>
                @php
                    $workflowByType = [
                        'audit' => [
                            ['label' => 'Planification', 'icon' => '<circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/>', 'color' => 'bg-success text-success-foreground', 'count' => 8, 'active' => true],
                            ['label' => 'Collecte', 'icon' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="6" x2="12" y2="12"/><line x1="12" y1="12" x2="16" y2="14"/>', 'color' => 'bg-primary text-primary-foreground', 'count' => 12, 'active' => false],
                            ['label' => 'Analyse', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 6, 'active' => false],
                            ['label' => 'Rapport', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><polyline points="9 11 12 14 22 4"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 4, 'active' => false],
                        ],
                        'governance' => [
                            ['label' => 'Rédaction', 'icon' => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>', 'color' => 'bg-green-600 text-white', 'count' => 5, 'active' => true],
                            ['label' => 'Approbation', 'icon' => '<path d="M9 12l2 2 4-4"/>', 'color' => 'bg-purple-600 text-white', 'count' => 3, 'active' => false],
                            ['label' => 'Publication', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 2, 'active' => false],
                        ],
                        'strategic' => [
                            ['label' => 'Définition', 'icon' => '<path d="M12 2v20M2 12h20"/>', 'color' => 'bg-purple-600 text-white', 'count' => 4, 'active' => true],
                            ['label' => 'Mise en œuvre', 'icon' => '<path d="M23 3v18"/>', 'color' => 'bg-green-600 text-white', 'count' => 7, 'active' => false],
                            ['label' => 'Suivi', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 3, 'active' => false],
                        ],
                        'board' => [
                            ['label' => 'Préparation', 'icon' => '<path d="M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z"/>', 'color' => 'bg-amber-600 text-white', 'count' => 6, 'active' => true],
                            ['label' => 'Décision', 'icon' => '<path d="M9 12l2 2 4-4"/>', 'color' => 'bg-green-600 text-white', 'count' => 8, 'active' => false],
                            ['label' => 'Suivi', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 2, 'active' => false],
                        ],
                    ];
                    $workflow = $workflowByType[$type] ?? [];
                    $progress = count($workflow) ? round((array_search(true, array_column($workflow, 'active')) + 1) / count($workflow) * 100) : 0;
                @endphp
                <div class="bg-card border border-border rounded-lg p-6">
                    <h2 class="font-heading font-semibold text-xl text-text-primary mb-2">Workflow du Comité</h2>
                    <p class="font-body text-sm text-text-secondary mb-4">Résumé des étapes du workflow</p>
                    <div class="flex items-center justify-between mb-4">
                        @foreach($workflow as $i => $step)
                            <div class="flex flex-col items-center flex-1">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $step['color'] }} mb-1 border {{ $step['active'] ? 'border-primary' : 'border-border' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">{!! $step['icon'] !!}</svg>
                                </div>
                                <span class="font-body text-xs text-text-secondary">{{ $step['label'] }}</span>
                            </div>
                            @if($i < count($workflow) - 1)
                                <div class="flex-1 h-0.5 mx-1 {{ $step['active'] ? 'bg-primary' : 'bg-border' }} opacity-50"></div>
                            @endif
                        @endforeach
                    </div>
                    <div class="w-full bg-muted rounded-full h-2 mb-2">
                        <div class="bg-primary h-2 rounded-full transition-all" style="width: {{ $progress }}%"></div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-text-secondary">Progression</span>
                        <span class="text-xs font-semibold text-primary">{{ $progress }}%</span>
                    </div>
                    <div class="mt-4 text-right">
                        <a href="?tab=workflow" class="text-primary text-xs font-semibold hover:underline">Voir le détail du workflow</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if($activeTab === 'workflow')
        {{-- le bloc dynamique du workflow, déjà corrigé précédemment --}}
        @php
            $workflowByType = [
                'audit' => [
                    ['label' => 'Planification', 'icon' => '<circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/>', 'color' => 'bg-success text-success-foreground', 'count' => 8, 'active' => true],
                    ['label' => 'Collecte', 'icon' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="6" x2="12" y2="12"/><line x1="12" y1="12" x2="16" y2="14"/>', 'color' => 'bg-primary text-primary-foreground', 'count' => 12, 'active' => false],
                    ['label' => 'Analyse', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 6, 'active' => false],
                    ['label' => 'Rapport', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><polyline points="9 11 12 14 22 4"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 4, 'active' => false],
                ],
                'governance' => [
                    ['label' => 'Rédaction', 'icon' => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>', 'color' => 'bg-green-600 text-white', 'count' => 5, 'active' => true],
                    ['label' => 'Approbation', 'icon' => '<path d="M9 12l2 2 4-4"/>', 'color' => 'bg-purple-600 text-white', 'count' => 3, 'active' => false],
                    ['label' => 'Publication', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 2, 'active' => false],
                ],
                'strategic' => [
                    ['label' => 'Définition', 'icon' => '<path d="M12 2v20M2 12h20"/>', 'color' => 'bg-purple-600 text-white', 'count' => 4, 'active' => true],
                    ['label' => 'Mise en œuvre', 'icon' => '<path d="M23 3v18"/>', 'color' => 'bg-green-600 text-white', 'count' => 7, 'active' => false],
                    ['label' => 'Suivi', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 3, 'active' => false],
                ],
                'board' => [
                    ['label' => 'Préparation', 'icon' => '<path d="M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z"/>', 'color' => 'bg-amber-600 text-white', 'count' => 6, 'active' => true],
                    ['label' => 'Décision', 'icon' => '<path d="M9 12l2 2 4-4"/>', 'color' => 'bg-green-600 text-white', 'count' => 8, 'active' => false],
                    ['label' => 'Suivi', 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'bg-muted text-text-secondary', 'count' => 2, 'active' => false],
                ],
            ];
            $workflow = $workflowByType[$type] ?? $workflowByType['audit'];
            $progress = count($workflow) ? round((array_search(true, array_column($workflow, 'active')) + 1) / count($workflow) * 100) : 0;
        @endphp
        @if(count($workflow))
        <div class="max-w-4xl mx-auto py-10">
            <h2 class="font-heading font-semibold text-2xl text-text-primary mb-6">Workflow du Comité</h2>
            <div class="flex items-center justify-between mb-8">
                @foreach($workflow as $i => $step)
                    <div class="flex flex-col items-center flex-1">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $step['color'] }} mb-2 border-2 {{ $step['active'] ? 'border-primary' : 'border-border' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">{!! $step['icon'] !!}</svg>
                        </div>
                        <span class="font-body text-xs text-text-secondary">{{ $step['label'] }}</span>
                        <span class="font-data text-xs text-text-primary">{{ $step['count'] }} éléments</span>
                    </div>
                    @if($i < count($workflow) - 1)
                        <div class="flex-1 h-0.5 mx-2 {{ $step['active'] ? 'bg-primary' : 'bg-border' }} opacity-50"></div>
                    @endif
                @endforeach
            </div>
            <div class="w-full bg-muted rounded-full h-3 mb-6">
                <div class="bg-primary h-3 rounded-full transition-all" style="width: {{ $progress }}%"></div>
            </div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-text-secondary">Progression du workflow</span>
                <span class="text-sm font-semibold text-primary">{{ $progress }}%</span>
            </div>
            <div class="flex gap-4 mt-8">
                <button class="border border-primary text-primary rounded-lg px-6 py-2 font-semibold hover:bg-primary hover:text-primary-foreground flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 5v14M5 12h14"/></svg>
                    Nouvelle étape
                </button>
                <button class="border border-border text-text-secondary rounded-lg px-6 py-2 font-semibold hover:bg-muted flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="16" y1="8" x2="8" y2="16"/><line x1="8" y1="8" x2="16" y2="16"/></svg>
                    Configurer
                </button>
            </div>
        </div>
        @else
        <div class="max-w-4xl mx-auto py-20 text-center text-text-secondary text-lg">
            Aucun workflow défini pour ce comité.
        </div>
        @endif
    @endif
    @if($activeTab === 'documents')
        @php
            $docsByType = [
                'audit' => [
                    ['label' => "Rapports d'audit", 'count' => 24, 'icon' => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>', 'color' => 'text-blue-600'],
                    ['label' => 'Matrices de risques', 'count' => 12, 'icon' => '<polygon points="7 2 17 2 17 22 7 22 7 2"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12" y2="16"/>', 'color' => 'text-red-600'],
                    ['label' => 'Documents réglementaires', 'count' => 18, 'icon' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z"/>', 'color' => 'text-green-600'],
                    ['label' => 'Actions correctives', 'count' => 8, 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><polyline points="9 11 12 14 22 4"/>', 'color' => 'text-amber-600'],
                ],
                'governance' => [
                    ['label' => 'Politiques', 'count' => 42, 'icon' => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>', 'color' => 'text-green-600'],
                    ['label' => 'Procédures', 'count' => 19, 'icon' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>', 'color' => 'text-blue-600'],
                    ['label' => 'Approbations', 'count' => 7, 'icon' => '<path d="M9 12l2 2 4-4"/>', 'color' => 'text-purple-600'],
                    ['label' => 'Workflows', 'count' => 3, 'icon' => '<path d="M6 3v12"/>', 'color' => 'text-amber-600'],
                ],
                'strategic' => [
                    ['label' => 'Plans stratégiques', 'count' => 5, 'icon' => '<path d="M12 2v20M2 12h20"/>', 'color' => 'text-purple-600'],
                    ['label' => 'Objectifs', 'count' => 11, 'icon' => '<path d="M23 3v18"/>', 'color' => 'text-green-600'],
                    ['label' => 'Projets', 'count' => 15, 'icon' => '<path d="M6 3v12"/>', 'color' => 'text-blue-600'],
                    ['label' => 'Jalons', 'count' => 9, 'icon' => '<path d="M12 2v20"/>', 'color' => 'text-amber-600'],
                ],
                'board' => [
                    ['label' => 'Décisions', 'count' => 47, 'icon' => '<path d="M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z"/>', 'color' => 'text-amber-600'],
                    ['label' => 'Résolutions', 'count' => 28, 'icon' => '<path d="M9 12l2 2 4-4"/>', 'color' => 'text-green-600'],
                    ['label' => 'PV', 'count' => 12, 'icon' => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>', 'color' => 'text-blue-600'],
                    ['label' => 'Participation', 'count' => 92, 'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/>', 'color' => 'text-purple-600'],
                ],
            ];
            $docs = $docsByType[$type] ?? $docsByType['audit'];
            $recentDocs = [
                // Exemples mockés, à remplacer par des données réelles plus tard
                ['title' => 'Rapport Audit Q4 2024.pdf', 'status' => 'Approuvé', 'size' => '2.4 MB', 'author' => 'Marie Dubois', 'date' => '20 juil., 18:30', 'color' => 'success'],
                ['title' => 'Matrice Risques 2024.xlsx', 'status' => 'En attente', 'size' => '1.1 MB', 'author' => 'Ali Benali', 'date' => '18 juil., 10:12', 'color' => 'warning'],
                ['title' => 'Procédure RGPD.pdf', 'status' => 'Révisé', 'size' => '800 KB', 'author' => 'Sonia Khelifi', 'date' => '15 juil., 09:00', 'color' => 'info'],
            ];
            $view = request('view', 'grid');
            $sort = request('sort', 'recent');
        @endphp
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h2 class="font-heading font-semibold text-xl text-text-primary">Documents du Comité</h2>
                    <p class="font-body text-sm text-text-secondary">Gestion centralisée des documents de gouvernance</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex items-center bg-muted rounded-lg p-1">
                        <a href="?tab=documents&view=grid" class="px-3 py-1 rounded-lg {{ $view === 'grid' ? 'bg-primary text-primary-foreground' : 'text-text-secondary' }}">Grille</a>
                        <a href="?tab=documents&view=list" class="px-3 py-1 rounded-lg {{ $view === 'list' ? 'bg-primary text-primary-foreground' : 'text-text-secondary' }}">Liste</a>
                    </div>
                    <form method="get" class="inline">
                        <input type="hidden" name="tab" value="documents">
                        <select name="sort" class="bg-surface border border-border rounded-lg px-3 py-2 text-sm font-body text-text-primary focus:outline-none" onchange="this.form.submit()">
                            <option value="recent" {{ $sort === 'recent' ? 'selected' : '' }}>Plus récents</option>
                            <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>Nom</option>
                            <option value="size" {{ $sort === 'size' ? 'selected' : '' }}>Taille</option>
                            <option value="author" {{ $sort === 'author' ? 'selected' : '' }}>Auteur</option>
                        </select>
                    </form>
                </div>
            </div>
            <!-- Catégories -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($docs as $doc)
                    <div class="bg-card border border-border rounded-lg p-4 flex flex-col items-center cursor-pointer hover:elevation-1 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 {{ $doc['color'] }} mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">{!! $doc['icon'] !!}</svg>
                        <span class="font-bold text-lg text-text-primary">{{ $doc['count'] }}</span>
                        <span class="text-xs text-text-secondary">{{ $doc['label'] }}</span>
                    </div>
                @endforeach
            </div>
            <!-- Documents récents -->
            <div class="bg-card border border-border rounded-lg mt-8">
                <div class="p-6 border-b border-border flex items-center justify-between">
                    <h3 class="font-heading font-semibold text-lg text-text-primary">Documents Récents</h3>
                    <button class="border border-primary text-primary rounded-lg px-4 py-2 font-semibold hover:bg-primary hover:text-primary-foreground flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 5v14M5 12h14"/></svg>
                        Ajouter Document
                    </button>
                </div>
                <div class="divide-y divide-border">
                    @foreach($recentDocs as $doc)
                        <div class="p-4 hover:bg-muted/50 transition-smooth flex items-center space-x-4">
                            <div class="w-10 h-10 bg-muted rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center space-x-2 mb-1">
                                    <p class="font-body font-medium text-sm text-text-primary truncate">{{ $doc['title'] }}</p>
                                    <span class="px-2 py-1 rounded-full text-xs font-caption bg-{{ $doc['color'] }}/10 text-{{ $doc['color'] }}">{{ $doc['status'] }}</span>
                                </div>
                                <div class="flex items-center space-x-4 text-xs text-text-secondary">
                                    <span class="font-data">{{ $doc['size'] }}</span>
                                    <span class="font-body">par {{ $doc['author'] }}</span>
                                    <span class="font-data">{{ $doc['date'] }}</span>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button class="text-text-secondary hover:text-primary"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/></svg></button>
                                <button class="text-text-secondary hover:text-primary"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/></svg></button>
                                <button class="text-text-secondary hover:text-primary"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="16" y1="8" x2="8" y2="16"/><line x1="8" y1="8" x2="16" y2="16"/></svg></button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="p-4 border-t border-border">
                    <button class="w-full border border-primary text-primary rounded-lg py-2 font-semibold hover:bg-primary hover:text-primary-foreground transition">Voir tous les documents</button>
                </div>
            </div>
        </div>
    @endif
    @if($activeTab === 'members')
        @php
            $membersByType = [
                'audit' => [
                    ['name' => 'Marie Dubois', 'role' => 'Présidente', 'avatar' => 'M', 'email' => 'marie.dubois@anep.ma', 'status' => 'active'],
                    ['name' => 'Ali Benali', 'role' => 'Membre', 'avatar' => 'A', 'email' => 'ali.benali@anep.ma', 'status' => 'active'],
                    ['name' => 'Sonia Khelifi', 'role' => 'Secrétaire', 'avatar' => 'S', 'email' => 'sonia.khelifi@anep.ma', 'status' => 'inactive'],
                ],
                'governance' => [
                    ['name' => 'Yacine Bensalem', 'role' => 'Président', 'avatar' => 'Y', 'email' => 'yacine.bensalem@anep.ma', 'status' => 'active'],
                    ['name' => 'Salma Amrani', 'role' => 'Membre', 'avatar' => 'S', 'email' => 'salma.amrani@anep.ma', 'status' => 'active'],
                ],
                'strategic' => [
                    ['name' => 'Nadia Toumi', 'role' => 'Présidente', 'avatar' => 'N', 'email' => 'nadia.toumi@anep.ma', 'status' => 'active'],
                    ['name' => 'Karim Ziani', 'role' => 'Membre', 'avatar' => 'K', 'email' => 'karim.ziani@anep.ma', 'status' => 'active'],
                ],
                'board' => [
                    ['name' => 'Omar Boudiaf', 'role' => 'Président', 'avatar' => 'O', 'email' => 'omar.boudiaf@anep.ma', 'status' => 'active'],
                    ['name' => 'Lina Gacem', 'role' => 'Membre', 'avatar' => 'L', 'email' => 'lina.gacem@anep.ma', 'status' => 'active'],
                ],
            ];
            $members = $membersByType[$type] ?? [];
            $view = request('view', 'grid');
        @endphp
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h2 class="font-heading font-semibold text-xl text-text-primary">Membres du Comité</h2>
                    <p class="font-body text-sm text-text-secondary">Gestion des membres et rôles du comité</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex items-center bg-muted rounded-lg p-1">
                        <a href="?tab=members&view=grid" class="px-3 py-1 rounded-lg {{ $view === 'grid' ? 'bg-primary text-primary-foreground' : 'text-text-secondary' }}">Grille</a>
                        <a href="?tab=members&view=list" class="px-3 py-1 rounded-lg {{ $view === 'list' ? 'bg-primary text-primary-foreground' : 'text-text-secondary' }}">Liste</a>
                    </div>
                    <button class="border border-primary text-primary rounded-lg px-4 py-2 font-semibold hover:bg-primary hover:text-primary-foreground flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 5v14M5 12h14"/></svg>
                        Inviter un membre
                    </button>
                </div>
            </div>
            @if($view === 'grid')
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($members as $member)
                    <div class="bg-card border border-border rounded-xl p-6 flex flex-col items-center gap-3 hover:elevation-1 transition">
                        <div class="w-14 h-14 rounded-full bg-primary text-white flex items-center justify-center text-2xl font-bold">{{ $member['avatar'] }}</div>
                        <div class="text-center">
                            <div class="font-heading font-semibold text-lg text-text-primary">{{ $member['name'] }}</div>
                            <div class="text-xs text-text-secondary mb-1">{{ $member['role'] }}</div>
                            <div class="text-xs text-text-secondary">{{ $member['email'] }}</div>
                        </div>
                        <div class="flex gap-2 mt-2">
                            <span class="px-2 py-1 rounded-full text-xs font-caption {{ $member['status'] === 'active' ? 'bg-success/10 text-success' : 'bg-error/10 text-error' }}">{{ $member['status'] === 'active' ? 'Actif' : 'Inactif' }}</span>
                            <button class="text-text-secondary hover:text-primary"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="16" y1="8" x2="8" y2="16"/><line x1="8" y1="8" x2="16" y2="16"/></svg></button>
                        </div>
                    </div>
                @endforeach
            </div>
            @else
            <div class="bg-card border border-border rounded-xl divide-y divide-border">
                @foreach($members as $member)
                    <div class="flex items-center gap-4 p-4">
                        <div class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center text-xl font-bold">{{ $member['avatar'] }}</div>
                        <div class="flex-1 min-w-0">
                            <div class="font-heading font-semibold text-base text-text-primary">{{ $member['name'] }}</div>
                            <div class="text-xs text-text-secondary mb-1">{{ $member['role'] }}</div>
                            <div class="text-xs text-text-secondary">{{ $member['email'] }}</div>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-caption {{ $member['status'] === 'active' ? 'bg-success/10 text-success' : 'bg-error/10 text-error' }}">{{ $member['status'] === 'active' ? 'Actif' : 'Inactif' }}</span>
                        <button class="text-text-secondary hover:text-primary"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="16" y1="8" x2="8" y2="16"/><line x1="8" y1="8" x2="16" y2="16"/></svg></button>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
    @endif
    @if($activeTab === 'calendar')
        @php
            $meetingsByType = [
                'audit' => [
                    ['title' => 'Réunion Audit Q3', 'date' => '2024-08-10 10:00', 'location' => 'Salle 1', 'participants' => ['Marie Dubois', 'Ali Benali'], 'status' => 'à venir'],
                    ['title' => 'Analyse Risques', 'date' => '2024-07-20 14:00', 'location' => 'Salle 2', 'participants' => ['Marie Dubois', 'Sonia Khelifi'], 'status' => 'terminée'],
                ],
                'governance' => [
                    ['title' => 'Réunion Gouvernance', 'date' => '2024-08-15 09:00', 'location' => 'Salle 3', 'participants' => ['Yacine Bensalem', 'Salma Amrani'], 'status' => 'à venir'],
                ],
                'strategic' => [
                    ['title' => 'Séance Stratégique', 'date' => '2024-09-01 11:00', 'location' => 'Salle 4', 'participants' => ['Nadia Toumi', 'Karim Ziani'], 'status' => 'à venir'],
                ],
                'board' => [
                    ['title' => 'Conseil d’Administration', 'date' => '2024-08-25 16:00', 'location' => 'Salle 5', 'participants' => ['Omar Boudiaf', 'Lina Gacem'], 'status' => 'à venir'],
                ],
            ];
            $meetings = $meetingsByType[$type] ?? [];
            $view = request('view', 'list');
        @endphp
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h2 class="font-heading font-semibold text-xl text-text-primary">Calendrier du Comité</h2>
                    <p class="font-body text-sm text-text-secondary">Gestion des réunions et événements du comité</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex items-center bg-muted rounded-lg p-1">
                        <a href="?tab=calendar&view=list" class="px-3 py-1 rounded-lg {{ $view === 'list' ? 'bg-primary text-primary-foreground' : 'text-text-secondary' }}">Liste</a>
                        <a href="?tab=calendar&view=calendar" class="px-3 py-1 rounded-lg {{ $view === 'calendar' ? 'bg-primary text-primary-foreground' : 'text-text-secondary' }}">Calendrier</a>
                    </div>
                    <button class="border border-primary text-primary rounded-lg px-4 py-2 font-semibold hover:bg-primary hover:text-primary-foreground flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 5v14M5 12h14"/></svg>
                        Programmer une réunion
                    </button>
                </div>
            </div>
            @if($view === 'list')
            <div class="bg-card border border-border rounded-xl divide-y divide-border">
                @forelse($meetings as $meeting)
                    <div class="flex items-center gap-4 p-4">
                        <div class="w-12 h-12 rounded-lg bg-primary text-white flex items-center justify-center text-xl font-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-heading font-semibold text-base text-text-primary">{{ $meeting['title'] }}</div>
                            <div class="text-xs text-text-secondary mb-1">{{ date('d/m/Y H:i', strtotime($meeting['date'])) }} — {{ $meeting['location'] }}</div>
                            <div class="text-xs text-text-secondary">Participants : {{ implode(', ', $meeting['participants']) }}</div>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-caption {{ $meeting['status'] === 'à venir' ? 'bg-success/10 text-success' : 'bg-muted text-text-secondary' }}">{{ ucfirst($meeting['status']) }}</span>
                        <button class="text-text-secondary hover:text-primary"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="16" y1="8" x2="8" y2="16"/><line x1="8" y1="8" x2="16" y2="16"/></svg></button>
                    </div>
                @empty
                    <div class="text-center text-text-secondary py-12">Aucune réunion programmée.</div>
                @endforelse
            </div>
            @else
            <div class="bg-card border border-border rounded-xl p-8 flex flex-col items-center justify-center min-h-[300px]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-primary mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <div class="font-heading font-semibold text-lg text-text-primary mb-2">Vue calendrier à venir</div>
                <div class="text-sm text-text-secondary">L’intégration du calendrier interactif sera disponible prochainement.</div>
            </div>
            @endif
        </div>
    @endif
    {{-- Les autres tabs seront ajoutés ensuite --}}
</div>
@endsection 
