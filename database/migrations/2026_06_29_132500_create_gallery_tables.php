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
        Schema::create('gallery_catalogues', function (Blueprint $table) {
            $table->id();
            $table->integer('parent_id')->default(0);
            $table->integer('lft')->default(0);
            $table->integer('rgt')->default(0);
            $table->integer('level')->default(0);
            $table->string('image')->nullable();
            $table->string('icon')->nullable();
            $table->text('album')->nullable();
            $table->tinyInteger('publish')->default(1);
            $table->integer('order')->default(0);
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->tinyInteger('follow')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('gallery_catalogue_language', function (Blueprint $table) {
            $table->unsignedBigInteger('gallery_catalogue_id');
            $table->unsignedBigInteger('language_id');
            $table->foreign('gallery_catalogue_id', 'fk_gcl_catalogue_id')->references('id')->on('gallery_catalogues')->onDelete('cascade');
            $table->foreign('language_id', 'fk_gcl_lang_id')->references('id')->on('languages')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical')->nullable();
            $table->timestamps();

            $table->primary(['gallery_catalogue_id', 'language_id'], 'gcl_primary');
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->integer('gallery_catalogue_id')->default(0);
            $table->string('image')->nullable();
            $table->string('icon')->nullable();
            $table->text('album')->nullable();
            $table->tinyInteger('publish')->default(1);
            $table->integer('order')->default(0);
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->tinyInteger('follow')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('gallery_language', function (Blueprint $table) {
            $table->unsignedBigInteger('gallery_id');
            $table->unsignedBigInteger('language_id');
            $table->foreign('gallery_id', 'fk_gl_gal_id')->references('id')->on('galleries')->onDelete('cascade');
            $table->foreign('language_id', 'fk_gl_lang_id')->references('id')->on('languages')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical')->nullable();
            $table->timestamps();

            $table->primary(['gallery_id', 'language_id'], 'gl_primary');
        });

        Schema::create('gallery_catalogue_gallery', function (Blueprint $table) {
            $table->unsignedBigInteger('gallery_catalogue_id');
            $table->unsignedBigInteger('gallery_id');
            $table->foreign('gallery_catalogue_id', 'fk_gcg_catalogue_id')->references('id')->on('gallery_catalogues')->onDelete('cascade');
            $table->foreign('gallery_id', 'fk_gcg_gal_id')->references('id')->on('galleries')->onDelete('cascade');

            $table->primary(['gallery_catalogue_id', 'gallery_id'], 'gcg_primary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_catalogue_gallery');
        Schema::dropIfExists('gallery_language');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('gallery_catalogue_language');
        Schema::dropIfExists('gallery_catalogues');
    }
};
