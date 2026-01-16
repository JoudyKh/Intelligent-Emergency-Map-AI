<?php

use App\Models\Message;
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
        Schema::create('message_states', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Message::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('json')->nullable();
            $table->string('emergency_type')->nullable();
            $table->string('emergency_sub_type')->nullable();
            $table->text('missing_info')->nullable();
            $table->text('report')->nullable();
            $table->string('severity')->nullable();
            $table->string('status')->nullable();
            $table->string('priority')->nullable();
            $table->boolean('assigned')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message_states');
    }
};
