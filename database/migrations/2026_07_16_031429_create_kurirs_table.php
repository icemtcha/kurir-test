<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('kurirs', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('handphone');
        $table->string('plat_nomor')->nullable();
        $table->tinyInteger('level')->default(1);
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('kurirs');
    }
};
