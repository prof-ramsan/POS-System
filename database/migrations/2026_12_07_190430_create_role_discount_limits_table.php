
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_discount_limits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('role_id')
                ->constrained('roles')
                ->cascadeOnDelete();

            $table->string('discount_type', 20);
            $table->decimal('maximum_value', 12, 2);

            $table->timestamps();

            $table->unique(
                ['role_id', 'discount_type'],
                'role_discount_limits_role_type_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_discount_limits');
    }
};
