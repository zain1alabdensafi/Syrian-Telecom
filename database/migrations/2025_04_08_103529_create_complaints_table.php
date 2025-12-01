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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('type_complaint',[
                'internet',
                'line'
            ]);
            $table->enum('type', [
                'SlowInternet',
                'ServiceDisconnection',
                'SmartNetworkCalls',
                'FeatureFeeAlthoughItsFreeAdvance',
                'SendOnly',
                'Disconnected',
                'ReverseWithAnotherNumber',
                'AnnualAmounts',
                'InternationalCalls',
                'NoCorrectionDespiteService',
                'ReceiveOnly',
                'FeatureFee',
                'TransferFee',
                'NoInternetSignal',
                'ChargeChangeFee',
                'Internet',
                'Disturbance',
                'LocalCalls',
                'InterferenceWithAnotherNumber',
                'DistanceCharge',
                'SlowService',
                'InternetServiceDisconnection',
                'SubscriptionFee',
                'ReplacementFee',
                'CellularCalls',
                'DSLSubscriptionFee',
                'InternetComplaintFromAPrivateServiceProvider',
                'ServiceNotActivatedOnTheNetwork',
                'DuplicateService',
                'ServiceNotAppearingOnTheNetwork',
                'ServiceNotAppearingOnTheBill',
                'ServiceCancellationRequestNotExecuted',
            ]);
            $table->string('service_number')->nullable();
            $table->string('service_name')->nullable();
            $table->enum('preference',['low','high','normal']);
            $table->string('description');
            $table->enum('status',['waiting','in_progress','resolved'])->default('waiting');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
