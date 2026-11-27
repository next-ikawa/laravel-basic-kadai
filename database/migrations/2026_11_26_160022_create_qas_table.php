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
    Schema::create('qas', function (Blueprint $table) {
        $table->id();
        $table->string('category')->nullable(); // カテゴリ（例：料金、断り文句、競合比較）
        $table->string('question');             // 相手からの質問・反論
        $table->text('answer');                 // 切り返しトーク（回答）
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qas');
    }
};
