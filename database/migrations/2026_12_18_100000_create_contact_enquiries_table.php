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
        Schema::create('contact_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 32)->unique();

            // Future: authenticated submitter / assigned staff member.
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();

            // Submitted data.
            $table->string('name', 100);
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->string('subject', 150);
            $table->string('category', 30)->default('general');
            $table->text('message');

            // Workflow.
            $table->string('status', 20)->default('new');
            $table->text('admin_notes')->nullable();

            // Future-proofing: school_id, admission_id, utm data, etc.
            $table->json('meta')->nullable();

            // Request fingerprint (spam analysis / abuse handling).
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();

            // Lifecycle timestamps (analytics: response / resolution time).
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
            $table->index(['category', 'created_at']);
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_enquiries');
    }
};
