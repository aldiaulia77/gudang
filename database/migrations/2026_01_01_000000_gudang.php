<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint as B;
use Illuminate\Support\Facades\Schema as S;
return new class extends Migration {
    public function up(): void {
        S::table('users', fn(B $t) => $t->string('role')->default('petugas')->index());
        S::create('categories', function (B $t) { $t->id(); $t->string('code')->nullable()->unique(); $t->string('name'); $t->text('description')->nullable(); $t->timestamps(); });
        S::create('suppliers', function (B $t) { $t->id(); $t->string('code')->nullable()->unique(); $t->string('name')->index(); $t->text('address')->nullable(); $t->string('phone')->nullable(); $t->string('email')->nullable(); $t->timestamps(); });
        S::create('products', function (B $t) { $t->id(); $t->string('code')->nullable()->unique(); $t->string('name')->index(); $t->foreignId('category_id')->constrained()->restrictOnDelete(); $t->string('unit'); $t->unsignedInteger('stock')->default(0); $t->unsignedInteger('min_stock')->default(0); $t->decimal('buy_price', 15, 2)->default(0); $t->string('location')->nullable(); $t->string('photo')->nullable(); $t->timestamps(); });
        foreach (['stock_in', 'stock_out'] as $n) {
            S::create($n.'s', function (B $t) use ($n) {
                $t->id(); $t->string('number')->nullable()->unique(); $t->uuid('token')->unique(); $t->date('date')->index();
                if ($n === 'stock_in') $t->foreignId('supplier_id')->constrained()->restrictOnDelete();
                else { $t->string('receiver'); $t->string('purpose'); }
                $t->text('note')->nullable(); $t->foreignId('user_id')->constrained()->restrictOnDelete(); $t->timestamp('cancelled_at')->nullable(); $t->timestamps();
            });
            S::create($n.'_details', function (B $t) use ($n) { $t->id(); $t->foreignId($n.'_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->constrained()->restrictOnDelete(); $t->unsignedInteger('qty'); $t->timestamps(); });
        }
    }
};
