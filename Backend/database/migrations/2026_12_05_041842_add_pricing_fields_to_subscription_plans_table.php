<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table): void {
            $table->unsignedInteger('included_students')->nullable()->after('max_students');
            $table->decimal('unit_rate_monthly', 12, 2)->nullable()->after('yearly_price');
            $table->decimal('unit_rate_yearly', 12, 2)->nullable()->after('unit_rate_monthly');
            $table->boolean('is_trial')->default(false)->after('is_popular');
        });

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE subscription_plans ALTER COLUMN max_students DROP NOT NULL');
            DB::statement('ALTER TABLE subscription_plans ALTER COLUMN max_students DROP DEFAULT');
        } elseif ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement('ALTER TABLE subscription_plans MODIFY max_students INT UNSIGNED NULL DEFAULT NULL');
        } else {
            Schema::table('subscription_plans', function (Blueprint $table): void {
                $table->unsignedInteger('max_students')->nullable()->default(null)->change();
            });
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('UPDATE subscription_plans SET max_students = 200 WHERE max_students IS NULL');
            DB::statement('ALTER TABLE subscription_plans ALTER COLUMN max_students SET DEFAULT 200');
            DB::statement('ALTER TABLE subscription_plans ALTER COLUMN max_students SET NOT NULL');
        } elseif ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement('UPDATE subscription_plans SET max_students = 200 WHERE max_students IS NULL');
            DB::statement('ALTER TABLE subscription_plans MODIFY max_students INT UNSIGNED NOT NULL DEFAULT 200');
        } else {
            DB::table('subscription_plans')->whereNull('max_students')->update(['max_students' => 200]);
            Schema::table('subscription_plans', function (Blueprint $table): void {
                $table->unsignedInteger('max_students')->nullable(false)->default(200)->change();
            });
        }

        Schema::table('subscription_plans', function (Blueprint $table): void {
            $table->dropColumn([
                'included_students',
                'unit_rate_monthly',
                'unit_rate_yearly',
                'is_trial',
            ]);
        });
    }
};
