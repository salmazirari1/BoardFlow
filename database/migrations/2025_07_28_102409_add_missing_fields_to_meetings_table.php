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
        Schema::table('meetings', function (Blueprint $table) {
            $table->time('time')->nullable()->after('date');
            $table->integer('duration')->nullable()->after('time');
            $table->string('location')->nullable()->after('duration');
            $table->enum('status', ['draft', 'confirmed', 'cancelled'])->default('draft')->after('location');
            $table->enum('type', ['regular', 'extraordinary', 'quarterly', 'monthly'])->default('regular')->after('status');
            $table->enum('preparation_status', ['pending', 'in-progress', 'complete'])->default('pending')->after('type');
            $table->integer('participants_count')->default(0)->after('preparation_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            $table->dropColumn([
                'time',
                'duration',
                'location',
                'status',
                'type',
                'preparation_status',
                'participants_count'
            ]);
        });
    }
};
