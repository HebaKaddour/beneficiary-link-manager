<?php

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
Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('link_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('full_name');
            $table->string('national_id', 10)->index();
            $table->string('nationality');
            $table->date('birth_date')->nullable();
            $table->integer('age')->nullable();

            $table->string('identity_type');

            $table->string('gender');

           $table->string('marital_status');

            $table->string('job');

            $table->index('phone', 20);
            $table->string('city');

            $table->string('national_address');

            $table->decimal('salary', 10, 2)->nullable();
            $table->decimal('social_security', 10, 2)->nullable();
            $table->decimal('retirement', 10, 2)->nullable();
            $table->decimal('citizen_account', 10, 2)->nullable();
            $table->decimal('dependents_income', 10, 2)->nullable();
            $table->decimal('other_income', 10, 2)->nullable();

            $table->index('request_type');

            $table->string('health_status')->nullable();
            $table->string('housing_type');
            $table->decimal('rent_amount', 10, 2)->nullable();

            $table->unsignedInteger('family_members');
            $table->unsignedTinyInteger('wives_count')->default(1);

         //   $table->string('attachment')->nullable();

            $table->enum('status', ['pending', 'reviewed', 'accepted', 'rejected'])
                ->default('pending')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};
