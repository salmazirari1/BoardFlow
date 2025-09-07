<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\Committee;
// use Barryvdh\DomPDF\ServiceProvider as DomPDFServiceProvider;
// use Barryvdh\DomPDF\Facade\Pdf as PdfFacade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // $this->app->register(DomPDFServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Partager les données d'en-tête (utilisateur + notifications) avec toutes les vues authentifiées
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();

                $notifications = Notification::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(function ($notif) {
                        return [
                            'id' => $notif->id,
                            'type' => $notif->type ?? 'system',
                            'title' => $notif->title ?? 'Notification',
                            'message' => $notif->message ?? '',
                            'timestamp' => $notif->created_at,
                            'isRead' => (bool) ($notif->is_read ?? false),
                            'priority' => $notif->priority ?? 'medium',
                            'committee' => $notif->committee_type ?? null,
                        ];
                    })
                    ->toArray();

                // Préparer la liste des comités pour le sélecteur d'en-tête
                $iconMap = [
                    'audit' => 'Shield',
                    'governance' => 'Settings',
                    'strategic' => 'Target',
                    'board' => 'Crown',
                ];
                $colorMap = [
                    'audit' => 'text-blue-600',
                    'governance' => 'text-green-600',
                    'strategic' => 'text-purple-600',
                    'board' => 'text-amber-600',
                ];
                $bgColorMap = [
                    'audit' => 'bg-blue-100',
                    'governance' => 'bg-green-100',
                    'strategic' => 'bg-purple-100',
                    'board' => 'bg-amber-100',
                ];

                $committees = Committee::query()
                    ->orderBy('id')
                    ->get()
                    ->map(function ($committee) use ($iconMap, $colorMap, $bgColorMap) {
                        $type = $committee->type ?? 'audit';
                        return [
                            'id' => $committee->id,
                            'value' => $type,
                            'name' => $committee->name,
                            'label' => $committee->name,
                            'type' => $type,
                            'description' => $committee->description,
                            'icon' => $iconMap[$type] ?? 'Shield',
                            'color' => $colorMap[$type] ?? 'text-blue-600',
                            'bg_color' => $bgColorMap[$type] ?? 'bg-blue-100',
                        ];
                    })
                    ->toArray();

                $headerData = [
                    'committees' => $committees,
                    'notifications' => $notifications,
                    'user' => [
                        'name' => $user->name,
                        'role' => $user->role ?? 'user',
                        'avatar' => $user->avatar ?? null,
                    ],
                ];

                $view->with('headerData', $headerData);
            }
        });

        // if (!class_exists('Pdf')) {
        //     class_alias(PdfFacade::class, 'Pdf');
        // }
    }
}