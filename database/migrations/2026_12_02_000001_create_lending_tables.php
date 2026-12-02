<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedInteger('deposit_cents')->default(0);
            $t->unsignedInteger('late_fee_cents')->default(0); // per day
            $t->timestamps();
        });
        Schema::create('loans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('item_id')->constrained()->cascadeOnDelete();
            $t->string('borrower');
            $t->string('phone')->nullable();
            $t->date('lent_on');
            $t->date('due_on');
            $t->date('returned_on')->nullable();
            $t->unsignedInteger('fee_cents')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
        Schema::dropIfExists('items');
    }
};
