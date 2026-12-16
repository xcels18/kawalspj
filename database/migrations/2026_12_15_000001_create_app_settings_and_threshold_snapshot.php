<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('app_settings')) {
            Schema::create('app_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });

            DB::table('app_settings')->insert([
                'key' => 'billing_recommendation_min_percent',
                'value' => '80',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasTable('billing_recommendations') && !Schema::hasColumn('billing_recommendations', 'min_eligibility_percent')) {
            Schema::table('billing_recommendations', function (Blueprint $table) {
                $table->decimal('min_eligibility_percent', 5, 1)->default(80.0)->after('persentase_capaian');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('billing_recommendations') && Schema::hasColumn('billing_recommendations', 'min_eligibility_percent')) {
            Schema::table('billing_recommendations', function (Blueprint $table) {
                $table->dropColumn('min_eligibility_percent');
            });
        }

        Schema::dropIfExists('app_settings');
    }
};
