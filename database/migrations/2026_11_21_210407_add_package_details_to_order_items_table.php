
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('package_id')
                ->nullable()
                ->after('service_id')
                ->constrained('packages')
                ->nullOnDelete();

            $table->string('nama_paket', 100)->nullable();
            $table->decimal('berat_paket', 8, 2)->nullable();
            $table->decimal('harga_paket', 12, 2)->nullable();
            $table->decimal('berat_tambahan', 8, 2)->default(0);
            $table->decimal('harga_tambahan', 12, 2)->default(0);
            $table->decimal('biaya_tambahan', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('package_id');

            $table->dropColumn([
                'nama_paket',
                'berat_paket',
                'harga_paket',
                'berat_tambahan',
                'harga_tambahan',
                'biaya_tambahan',
            ]);
        });
    }
};
