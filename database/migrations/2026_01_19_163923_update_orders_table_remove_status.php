<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Удаляем внешний ключ на статусы
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['status_id']);
            $table->dropColumn('status_id');
            $table->dropColumn('address');
            $table->dropColumn('type');
            
            // Добавляем новые поля
            $table->string('furniture_type')->after('id');
            $table->integer('quantity')->after('furniture_type');
            $table->decimal('total_price', 10, 2)->after('payment');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['furniture_type', 'quantity', 'total_price']);
            $table->string('address');
            $table->string('type');
            $table->foreignId('status_id')->constrained()->onDelete('cascade');
        });
    }
};