<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Het tarief uit de staffel dat het bedrijf heeft verdiend. Het zakt zodra
 * de omzet over een grens gaat en wordt op 1 januari herzien. Leeg tot de
 * eerste betaalde verkoop.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table): void {
            $table->decimal('fee_tier_percentage', 5, 2)->nullable()->after('fee_percentage');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table): void {
            $table->dropColumn('fee_tier_percentage');
        });
    }
};
