<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('team_role', 20)->nullable()->index()->after('email');
            $table->jsonb('assigned_schools')->default('[]')->after('team_role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['team_role']);
            $table->dropColumn(['team_role', 'assigned_schools']);
        });
    }
};
