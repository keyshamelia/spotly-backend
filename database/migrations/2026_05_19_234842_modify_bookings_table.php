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
    Schema::table('bookings', function (Blueprint $table) {
        // Hapus kolom lama yang ga dipakai
        $table->dropColumn(['duration_amount', 'duration_unit', 'booking_date', 'is_deleted']);

        // Tambah kolom baru
        $table->string('customer_name')->after('room_id');
        $table->string('customer_phone')->after('customer_name');
        $table->enum('pricing_type', ['harian', 'bulanan', 'tahunan'])->after('customer_phone');
        $table->integer('qty')->after('pricing_type');

        // Ganti tipe kolom status jadi enum
        $table->enum('status', ['pending', 'confirmed', 'rejected', 'cancelled'])
              ->default('pending')->change();

        // SoftDeletes (tambah kolom deleted_at)
        $table->softDeletes();
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->dropColumn(['customer_name', 'customer_phone', 'pricing_type', 'qty', 'deleted_at']);
        $table->integer('duration_amount')->nullable();
        $table->string('duration_unit')->nullable();
        $table->date('booking_date')->nullable();
        $table->boolean('is_deleted')->default(false);
    });
}
};