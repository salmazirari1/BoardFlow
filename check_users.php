<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Vérification des utilisateurs ===\n";
$users = \App\Models\User::all();
echo "Nombre d'utilisateurs: " . $users->count() . "\n";

foreach ($users as $user) {
    echo "ID: {$user->id}, Email: {$user->email}, Name: {$user->name}\n";
}

// Créer l'utilisateur test s'il n'existe pas
if (!\App\Models\User::where('email', 'test@example.com')->exists()) {
    echo "\n=== Création de l'utilisateur test ===\n";
    $user = \App\Models\User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
        'email_verified_at' => now(),
    ]);
    echo "Utilisateur créé: {$user->email}\n";
} else {
    echo "\nUtilisateur test@example.com existe déjà.\n";
}

echo "\n=== Test de la route /committees/json ===\n";
$controller = new \App\Http\Controllers\CommitteeController();
$response = $controller->indexJson();
echo "Status: " . $response->getStatusCode() . "\n";
echo "Content: " . $response->getContent() . "\n"; 