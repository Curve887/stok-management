<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('staff')->after('password');
            $table->index('role');
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('part_code', 50)->unique();
            $table->string('item_name');
            $table->text('description')->nullable();
            $table->string('uom', 20)->default('pcs');
            $table->unsignedInteger('minimum_stock')->default(0);
            $table->unsignedInteger('current_stock')->default(0);
            $table->string('location')->nullable();
            $table->timestamps();

            $table->index(['current_stock', 'minimum_stock'], 'items_low_stock_index');
            $table->index('item_name');
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();

            $table->index('supplier_name');
        });

        Schema::create('stock_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('qty');
            $table->decimal('price', 15, 2)->default(0);
            $table->date('received_date');
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['item_id', 'received_date']);
            $table->index('received_date');
            $table->index('created_by');
        });

        Schema::create('stock_outs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('qty');
            $table->string('used_for')->nullable();
            $table->text('remarks')->nullable();
            $table->date('used_date');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['item_id', 'used_date']);
            $table->index('used_date');
            $table->index('created_by');
        });

        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->string('adjustment_type', 20);
            $table->unsignedInteger('qty');
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['item_id', 'created_at']);
            $table->index('created_by');
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('activity', 100);
            $table->text('description')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('stock_adjustments');
        Schema::dropIfExists('stock_outs');
        Schema::dropIfExists('stock_ins');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('items');

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }
};
