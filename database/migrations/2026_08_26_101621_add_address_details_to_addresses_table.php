<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->string('house_number')->nullable()->after('full_address');
            $table->string('road')->nullable()->after('house_number');
            $table->string('locality')->nullable()->after('road');
            $table->string('city')->nullable()->after('locality');
            $table->string('district')->nullable()->after('city');
            $table->string('state')->nullable()->after('district');
            $table->string('postal_code')->nullable()->after('state');
            $table->string('country')->nullable()->after('postal_code');
        });
    }

    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropColumn([
                'house_number',
                'road',
                'locality',
                'city',
                'district',
                'state',
                'postal_code',
                'country',
            ]);
        });
    }
};