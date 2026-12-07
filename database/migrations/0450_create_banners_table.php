<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banner_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('max_active');
            $table->unsignedInteger('price');
            $table->timestamps();
        });

        Schema::create('banner_group_formats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banner_group_id')->constrained()->cascadeOnUpdate();
            $table->string('device', 20);
            $table->unsignedSmallInteger('aspect_width');
            $table->unsignedSmallInteger('aspect_height');
            $table->timestamps();

            $table->unique(['banner_group_id', 'device']);
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banner_group_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate();
            $table->string('name');
            $table->string('url');
            $table->date('starts_at');
            $table->date('ends_at')->nullable();
            $table->boolean('moderation')->default(true);
            $table->timestamps();

            $table->index(['banner_group_id', 'starts_at', 'ends_at']);
        });

        Schema::create('banner_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banner_id')->constrained()->cascadeOnDelete();
            $table->string('device', 20);
            $table->string('path');
            $table->timestamps();

            $table->unique(['banner_id', 'device']);
        });

        Schema::create('clicks', function (Blueprint $table) {
            $table->id();
            $table->morphs('clickable');
            $table->unsignedInteger('count')->default(0);
            $table->ipAddress('ip');
            $table->json('meta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('banner_images');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('banner_group_formats');
        Schema::dropIfExists('banner_groups');
    }
};
