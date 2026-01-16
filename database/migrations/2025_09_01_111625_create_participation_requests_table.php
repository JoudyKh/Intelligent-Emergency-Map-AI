<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Report;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('participation_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Report::class,'report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignIdFor(User::class,'initiator_id')->constrained('users')->cascadeOnDelete();
            $table->foreignIdFor(User::class,'responder_id')->constrained('users')->cascadeOnDelete();
            $table->string('status');
            $table->unique(['report_id', 'responder_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participation_requests');
    }
};
