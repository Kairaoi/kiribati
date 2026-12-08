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
        Schema::table('file_circulations', function (Blueprint $table) {
            $table->enum('status', ['Pending',
                                    'Received',
                                    'Pending Dispatch',
                                    'Pending Review', 
                                    'Pending Receipt',
                                    'Pending Approval',
                                    'Pending UFS Circulation',
                                    'Pending UFS',
                                    'Reviewed', 
                                    'UFS Approved',
                                    'UFS Rejected',
                                    'Approved',
                                    'Cancelled',
                                    'Dispatched',
                                    'Returned for Amendment',
                                    'Pending Signature',
                                    'Pending SRO Signature',
                                    'Pending HOD Signature',
                                    'Signature Cancelled',
                                    'Pending SRO Review',
                                    'Complete',
                                    'Closed',
                                    'Filed'
                    ])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('file_circulations', function (Blueprint $table) {
            //
        });
    }
};
