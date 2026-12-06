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
        Schema::create('views', function (Blueprint $table) {
            $table->id();
            $table->morphs('viewable');
            $table->foreignId('ad_id')->nullable()->constrained()->cascadeOnUpdate()->onDelete('set null');
            $table->unsignedInteger('count')->default(0);
            $table->ipAddress('viewer');
            $table->timestamps();
        });
        
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->morphs('likeable');
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate();
            $table->timestamps();
        });

        Schema::create('clicks', function (Blueprint $table) {
            $table->id();
            $table->morphs('clickable');
            $table->unsignedInteger('count')->default(0);
            $table->ipAddress('viewer');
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
        Schema::dropIfExists('views');
        Schema::dropIfExists('likes');
        Schema::dropIfExists('clicks');
    }
};
