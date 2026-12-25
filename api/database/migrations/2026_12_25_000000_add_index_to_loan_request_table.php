<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lookup index for the per-user loan request checks used by
 * LoanController::allloanCenterlists() and LoanController::sendrequest().
 *
 * A UNIQUE index on (user_id, loan_id) is intentionally NOT used: a rejected
 * request (status 2) lets the user apply for the same loan plan again, which
 * requires a second row for the same pair. Duplicate active requests are
 * prevented in the controller, which checks the latest request before insert.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('loan_request')) {
            return;
        }

        Schema::table('loan_request', function (Blueprint $table) {
            $table->index(['user_id', 'loan_id'], 'loan_request_user_id_loan_id_index');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('loan_request')) {
            return;
        }

        Schema::table('loan_request', function (Blueprint $table) {
            $table->dropIndex('loan_request_user_id_loan_id_index');
        });
    }
};
