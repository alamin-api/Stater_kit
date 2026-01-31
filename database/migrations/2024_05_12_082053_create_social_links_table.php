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
        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('linkable_type')->comment('Tenant, User');
            $table->unsignedBigInteger('linkable_id');

            $table->string('platform', 50)->comment('e.g., Twitter, LinkedIn');
            $table->string('url');
            $table->integer('sort_order')->default(0);

            $table->timestamps();

            $table->index(['linkable_type', 'linkable_id']);
            $table->index('platform');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_links');
    }
};
