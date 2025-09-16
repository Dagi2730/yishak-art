<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only applicable to SQLite where enum is emulated via CHECK constraint
        if (config('database.default') !== 'sqlite') {
            return;
        }

        // Rebuild orders table with a CHECK that includes 'price-request'
        Schema::rename('orders', 'orders_old');

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('user_name');
            $table->string('user_email');
            $table->json('items');
            $table->decimal('total_amount', 10, 2);
            // emulate enum with CHECK
            $table->string('status');
            $table->json('shipping_address')->nullable();
            $table->json('contact_info')->nullable();
            $table->text('notes')->nullable();

            $table->string('payment_screenshot')->nullable();
            $table->string('payment_transaction_id')->nullable();
            $table->string('payment_status');

            $table->timestamps();
        });

        // Add CHECK constraints for SQLite
        DB::statement("CREATE TEMP TRIGGER orders_status_check_insert BEFORE INSERT ON orders
            FOR EACH ROW BEGIN
                SELECT CASE WHEN NEW.status NOT IN ('pending','confirmed','processing','shipped','delivered','cancelled','price-request','accepted','completed')
                    THEN RAISE(ABORT, 'CHECK constraint failed: status') END;
            END;
        ");

        DB::statement("CREATE TEMP TRIGGER orders_status_check_update BEFORE UPDATE OF status ON orders
            FOR EACH ROW BEGIN
                SELECT CASE WHEN NEW.status NOT IN ('pending','confirmed','processing','shipped','delivered','cancelled','price-request','accepted','completed')
                    THEN RAISE(ABORT, 'CHECK constraint failed: status') END;
            END;
        ");

        DB::statement("CREATE TEMP TRIGGER orders_payment_status_check_insert BEFORE INSERT ON orders
            FOR EACH ROW BEGIN
                SELECT CASE WHEN NEW.payment_status NOT IN ('pending','verified','rejected')
                    THEN RAISE(ABORT, 'CHECK constraint failed: payment_status') END;
            END;
        ");

        DB::statement("CREATE TEMP TRIGGER orders_payment_status_check_update BEFORE UPDATE OF payment_status ON orders
            FOR EACH ROW BEGIN
                SELECT CASE WHEN NEW.payment_status NOT IN ('pending','verified','rejected')
                    THEN RAISE(ABORT, 'CHECK constraint failed: payment_status') END;
            END;
        ");

        // Copy data from old table mapping any unknown statuses to 'pending'
        DB::statement("INSERT INTO orders (id, user_id, user_name, user_email, items, total_amount, status, shipping_address, contact_info, notes, payment_screenshot, payment_transaction_id, payment_status, created_at, updated_at)
            SELECT id, user_id, user_name, user_email, items, total_amount,
                CASE WHEN status IN ('pending','confirmed','processing','shipped','delivered','cancelled','price-request','accepted','completed') THEN status ELSE 'pending' END as status,
                shipping_address, contact_info, notes, payment_screenshot, payment_transaction_id,
                CASE WHEN payment_status IN ('pending','verified','rejected') THEN payment_status ELSE 'pending' END as payment_status,
                created_at, updated_at
            FROM orders_old");

        Schema::drop('orders_old');
    }

    public function down(): void
    {
        // No-op for SQLite rebuild
    }
};


