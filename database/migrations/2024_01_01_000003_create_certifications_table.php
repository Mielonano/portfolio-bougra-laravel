<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: certifications table
 *
 * Stores professional certifications for the portfolio owner.
 * - title: the name of the certification
 * - organization: the issuing body
 * - year: the year obtained (must be realistic: 1990 to current year)
 * - credential_url: optional link to verify the certificate online
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('title', 200);           // e.g. "Google Analytics Certification"
            $table->string('organization', 150);    // e.g. "Google"
            $table->smallInteger('year');           // e.g. 2023
            $table->string('credential_url')->nullable(); // URL to verify (optional)

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
