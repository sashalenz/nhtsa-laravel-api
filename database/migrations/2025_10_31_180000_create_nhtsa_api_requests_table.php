<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nhtsa_api_requests', static function (Blueprint $table): void {
            $table->id();
            $table->string('vin')->index();
            $table->string('vehicle_descriptor')->nullable();
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->unsignedSmallInteger('model_year')->nullable();
            $table->json('values')->nullable();
            $table->nullableMorphs('requestable');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nhtsa_api_requests');
    }
};

