
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')
                ->unique()
                ->constrained('sales')
                ->restrictOnDelete();

            $table->string('payment_method', 30);

            $table->decimal('amount_received', 12, 2);
            $table->decimal('amount_applied', 12, 2);
            $table->decimal('change_amount', 12, 2)->default(0);

            $table->dateTime('payment_date');

            $table->string('reference', 100)->nullable();
            $table->string('status', 20)->default('completed');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
