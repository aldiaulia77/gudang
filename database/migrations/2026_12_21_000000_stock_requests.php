<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('stock_requests', function (Blueprint $t) {
            $t->id(); $t->uuid('token')->unique(); $t->date('date');
            $t->foreignId('product_id')->constrained()->restrictOnDelete(); $t->unsignedInteger('qty');
            $t->string('receiver'); $t->string('purpose'); $t->text('note')->nullable();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->string('status')->default('pending')->index();
            $t->foreignId('decided_by')->nullable()->constrained('users')->restrictOnDelete(); $t->timestamps();
        });
    }
};
