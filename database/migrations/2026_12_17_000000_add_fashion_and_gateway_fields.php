<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('fabric')->nullable()->after('size_guide');
            $table->string('occasion')->nullable()->after('fabric');
            $table->string('stitching_type')->nullable()->after('occasion');
            $table->text('wash_care')->nullable()->after('stitching_type');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('awb_number')->nullable()->after('tracking_url');
            $table->string('shipbest_shipment_id')->nullable()->after('awb_number');
            $table->json('shipment_meta')->nullable()->after('shipbest_shipment_id');
        });

        Schema::create('payment_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('gateway');
            $table->string('event_id')->unique();
            $table->string('event_type');
            $table->json('payload');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_events');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['awb_number', 'shipbest_shipment_id', 'shipment_meta']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['fabric', 'occasion', 'stitching_type', 'wash_care']);
        });
    }
};
