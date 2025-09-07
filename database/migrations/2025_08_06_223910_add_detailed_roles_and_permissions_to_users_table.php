<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Rôle principal de l'utilisateur
            $table->enum('role', ['admin', 'committee_member', 'staff', 'advisor'])->default('committee_member')->after('email');
            
            // Comités assignés (JSON pour flexibilité)
            $table->json('assigned_committees')->nullable()->after('role');
            
            // Permissions spécifiques (JSON)
            $table->json('permissions')->nullable()->after('assigned_committees');
            
            // Authentification MFA
            $table->boolean('mfa_enabled')->default(false)->after('permissions');
            $table->string('mfa_secret')->nullable()->after('mfa_enabled');
            $table->timestamp('last_mfa_verification')->nullable()->after('mfa_secret');
            
            // Sécurité et audit
            $table->json('trusted_devices')->nullable()->after('last_mfa_verification');
            $table->timestamp('last_login_at')->nullable()->after('trusted_devices');
            $table->string('last_login_ip')->nullable()->after('last_login_at');
            $table->integer('failed_login_attempts')->default(0)->after('last_login_ip');
            $table->timestamp('locked_until')->nullable()->after('failed_login_attempts');
            
            // Session et préférences
            $table->json('session_preferences')->nullable()->after('locked_until');
            $table->boolean('is_active')->default(true)->after('session_preferences');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'assigned_committees', 
                'permissions',
                'mfa_enabled',
                'mfa_secret',
                'last_mfa_verification',
                'trusted_devices',
                'last_login_at',
                'last_login_ip',
                'failed_login_attempts',
                'locked_until',
                'session_preferences',
                'is_active'
            ]);
        });
    }
};
