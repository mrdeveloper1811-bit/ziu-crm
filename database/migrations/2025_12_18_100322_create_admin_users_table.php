<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admin_users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('contact_no', 10);
            $table->string('password');  // Will be saved as encrypted hash
            // super_admin', 'admin', 'telecaller
            $table->enum('role', ['super_admin', 'admin', 'telecaller'])->default('telecaller');
           
            // Laravel handles created_at/updated_at automatically
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_users');
    }
};
