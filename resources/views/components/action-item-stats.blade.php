@props(['actionItems', 'class' => ''])

@php
    $total = $actionItems->count();
    $completed = $actionItems->where('status', 'terminé')->count();
    $inProgress = $actionItems->where('status', 'en_cours')->count();
    $overdue = $actionItems->filter(function($item) {
        return $item->due_date && $item->due_date < now() && $item->status !== 'terminé';
    })->count();
    $highPriority = $actionItems->where('priority', 'critique')->count();
    $completionRate = $total > 0 ? round(($completed / $total) * 100) : 0;
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 {{ $class }}">
    <!-- Total Actions -->
    <div class="p-4 rounded-lg border border-blue-200 bg-blue-50 transition-all duration-200 hover:shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-blue-600">{{ $total }}</div>
            </div>
        </div>
        <div>
            <h3 class="font-medium text-sm text-gray-900">Total Actions</h3>
        </div>
    </div>

    <!-- Completed -->
    <div class="p-4 rounded-lg border border-green-200 bg-green-50 transition-all duration-200 hover:shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-green-600">{{ $completed }}</div>
            </div>
        </div>
        <div>
            <h3 class="font-medium text-sm text-gray-900">Terminées</h3>
            <p class="text-xs text-gray-500 mt-1">{{ $completionRate }}% du total</p>
        </div>
    </div>

    <!-- In Progress -->
    <div class="p-4 rounded-lg border border-yellow-200 bg-yellow-50 transition-all duration-200 hover:shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <div class="w-10 h-10 bg-yellow-50 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-yellow-600">{{ $inProgress }}</div>
            </div>
        </div>
        <div>
            <h3 class="font-medium text-sm text-gray-900">En Cours</h3>
        </div>
    </div>

    <!-- Overdue -->
    <div class="p-4 rounded-lg border border-red-200 bg-red-50 transition-all duration-200 hover:shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <div class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-red-600">{{ $overdue }}</div>
            </div>
        </div>
        <div>
            <h3 class="font-medium text-sm text-gray-900">En Retard</h3>
        </div>
    </div>

    <!-- High Priority -->
    <div class="p-4 rounded-lg border border-orange-200 bg-orange-50 transition-all duration-200 hover:shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-orange-600">{{ $highPriority }}</div>
            </div>
        </div>
        <div>
            <h3 class="font-medium text-sm text-gray-900">Priorité Critique</h3>
        </div>
    </div>
</div> 