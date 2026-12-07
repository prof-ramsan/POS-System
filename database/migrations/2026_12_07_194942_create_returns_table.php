
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('returns', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')
                ->unique()
                ->constrained('sales')
                ->restrictOnDelete();

            // User who requested the return.
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Manager/Admin who approved or rejected it.
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('return_number', 50)->unique();
            $table->dateTime('return_date');

            $table->text('reason')->nullable();

            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('refund_amount', 12, 2)->default(0);

            $table->string('refund_method', 30)->nullable();

            $table->string('status', 20)->default('pending');
            $table->dateTime('approved_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
