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
    Schema::create('scripts', function (Blueprint $table) {
        $table->id();
        $table->string('title');       // スクリプトの段階（例：受付突破、担当者トークなど）
        $table->text('content');       // 実際のトーク内容
        $table->integer('order')->default(0); // 表示順
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scripts');
    }
};
