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
        Schema::create('recruitments', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->tinyInteger('publish')->default(1);
            $table->integer('order')->default(0);
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->date('expiry_date')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('recruitment_language', function (Blueprint $table) {
            $table->unsignedBigInteger('recruitment_id');
            $table->unsignedBigInteger('language_id');
            $table->foreign('recruitment_id', 'fk_rl_rec_id')->references('id')->on('recruitments')->onDelete('cascade');
            $table->foreign('language_id', 'fk_rl_lang_id')->references('id')->on('languages')->onDelete('cascade');
            $table->string('name');
            $table->string('type')->nullable();
            $table->string('province')->nullable();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical')->nullable();
            $table->timestamps();

            $table->primary(['recruitment_id', 'language_id'], 'rl_primary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recruitment_language');
        Schema::dropIfExists('recruitments');
    }
};
