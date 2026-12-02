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
        Schema::create('coins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('abbreviation');
            $table->json('caption');
            $table->json('description');
            $table->foreignId('algorithm_id')->nullable()->constrained()->cascadeOnUpdate();
            $table->unsignedFloat('profit', 12, 8)->nullable();
            $table->unsignedDouble('difficulty', 24, 2)->nullable();
            $table->unsignedTinyInteger('fee')->default(0);
            $table->unsignedDouble('reward_block', 16, 8)->nullable();
            $table->unsignedTinyInteger('merged_group')->nullable();
            $table->boolean('paymentable')->default(false);
            $table->smallInteger('target')->nullable();
            $table->timestamps();
        });

        Schema::create('coin_rates', function (Blueprint $table) {
            $table->foreignId('coin_id')->constrained()->cascadeOnUpdate();
            $table->unsignedFloat('rate', 16, 8);
            $table->timestamp('created_at')->useCurrent();
            $table->primary(['coin_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coins');
        Schema::dropIfExists('coin_rates');
    }
};
