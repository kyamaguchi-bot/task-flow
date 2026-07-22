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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // タスク名
            $table->string('title');

            // 内容
            $table->text('description')->nullable();

            // ステータス
            $table->string('status')->default('未着手');

            // 優先度
            $table->string('priority')->default('中');

            // 担当者
            $table->unsignedBigInteger('assignee_id')->nullable();

            // 期限
            $table->date('due_date')->nullable();

            // 完了日時
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
