<?php
// Migration = creates the table structure and table columns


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
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('income_id');
            // can have a value or can be empty
            $table->string('number')->nullable();
            $table->date('date');
            $table->date('last_change_date');
            // can have a value or can be empty
            $table->date('date_close')->nullable();
            $table->string('supplier_article')->nullable();
            $table->string('tech_size')->nullable();
            $table->bigInteger('barcode');
            $table->integer('quantity');
            $table->decimal('total_price', 10, 2);
            $table->string('warehouse_name');
            $table->bigInteger('nm_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
