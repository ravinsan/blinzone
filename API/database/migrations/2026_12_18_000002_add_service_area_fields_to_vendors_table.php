+<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add service_area (1 = pan_india, 2 = local_area), pin_code, and local_address to vendors table.
     */
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            if (!Schema::hasColumn('vendors', 'service_area')) {
                $table->smallInteger('service_area')
                    ->default(1)
                    ->comment('1: pan_india, 2: local_area')
                    ->after('delivery_time');
            }

            if (!Schema::hasColumn('vendors', 'pin_code')) {
                $table->string('pin_code', 100)
                    ->nullable()
                    ->comment('Local service area pin code; used when service_area = 2 (local_area)')
                    ->after('service_area');
            }

            if (!Schema::hasColumn('vendors', 'local_address')) {
                $table->text('local_address')
                    ->nullable()
                    ->comment('Local service area address; used when service_area = 2 (local_area)')
                    ->after('pin_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            foreach (['local_address', 'pin_code', 'service_area'] as $column) {
                if (Schema::hasColumn('vendors', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
