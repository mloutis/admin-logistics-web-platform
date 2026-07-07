<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requesting_units', function (Blueprint $table) {
            $table->string('unit_code', 6)->primary();
            $table->string('unit_name', 100);
        });

        Schema::create('room_types', function (Blueprint $table) {
            $table->string('room_type_id', 10)->primary();
            $table->string('room_type_description', 100);
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->string('room_id', 10)->primary();
            $table->string('room_designation', 100);
            $table->string('reservation_type', 50);
            $table->string('room_type_id', 10);
            $table->foreign('room_type_id')->references('room_type_id')->on('room_types');
        });

        Schema::create('room_requests', function (Blueprint $table) {
            $table->string('room_request_id', 20)->primary();
            $table->date('request_date');
            $table->string('unit_code', 6);
            $table->foreign('unit_code')->references('unit_code')->on('requesting_units');
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->string('reservation_id', 20)->primary();
            $table->date('reservation_start_date');
            $table->date('reservation_end_date');
            $table->time('reservation_start_time');
            $table->time('reservation_end_time');
            $table->string('room_id', 10);
            $table->string('room_request_id', 20);
            $table->foreign('room_id')->references('room_id')->on('rooms');
            $table->foreign('room_request_id')->references('room_request_id')->on('room_requests');
        });

        Schema::create('service_items', function (Blueprint $table) {
            $table->string('service_item_id', 20)->primary();
            $table->string('service_item_description', 150);
        });

        Schema::create('service_requests', function (Blueprint $table) {
            $table->string('service_request_id', 20)->primary();
            $table->date('service_request_date');
            $table->string('reservation_id', 20);
            $table->foreign('reservation_id')->references('reservation_id')->on('reservations');
        });

        Schema::create('agents', function (Blueprint $table) {
            $table->string('agent_id', 20)->primary();
            $table->string('agent_last_name', 100);
            $table->string('agent_first_name', 100);
            $table->string('agent_address', 200)->nullable();
        });

        Schema::create('vehicle_types', function (Blueprint $table) {
            $table->string('vehicle_type_id', 10)->primary();
            $table->string('vehicle_type_description', 100);
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->string('supplier_id', 20)->primary();
            $table->string('supplier_address', 200);
            $table->string('supplier_phone', 30);
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->string('vehicle_registration', 30)->primary();
            $table->string('vehicle_type_id', 10);
            $table->string('supplier_id', 20)->nullable();
            $table->foreign('vehicle_type_id')->references('vehicle_type_id')->on('vehicle_types');
            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers');
        });

        Schema::create('vehicle_requests', function (Blueprint $table) {
            $table->string('vehicle_request_id', 20)->primary();
            $table->date('vehicle_request_date');
            $table->string('reservation_id', 20);
            $table->string('agent_id', 20);
            $table->foreign('reservation_id')->references('reservation_id')->on('reservations');
            $table->foreign('agent_id')->references('agent_id')->on('agents');
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->string('purchase_order_id', 20)->primary();
            $table->date('purchase_order_date');
            $table->date('external_room_start_date')->nullable();
            $table->date('external_room_end_date')->nullable();
            $table->date('vehicle_rental_start_date')->nullable();
            $table->date('vehicle_rental_end_date')->nullable();
            $table->string('room_request_id', 20)->nullable();
            $table->string('service_request_id', 20)->nullable();
            $table->string('vehicle_request_id', 20)->nullable();
            $table->string('supplier_id', 20);
            $table->foreign('room_request_id')->references('room_request_id')->on('room_requests');
            $table->foreign('service_request_id')->references('service_request_id')->on('service_requests');
            $table->foreign('vehicle_request_id')->references('vehicle_request_id')->on('vehicle_requests');
            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers');
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->string('invoice_id', 20)->primary();
            $table->date('invoice_date');
            $table->decimal('room_rental_price', 12, 2)->nullable();
            $table->string('reservation_id', 20)->nullable();
            $table->string('supplier_id', 20);
            $table->string('service_request_id', 20)->nullable();
            $table->string('vehicle_request_id', 20)->nullable();
            $table->foreign('reservation_id')->references('reservation_id')->on('reservations');
            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers');
            $table->foreign('service_request_id')->references('service_request_id')->on('service_requests');
            $table->foreign('vehicle_request_id')->references('vehicle_request_id')->on('vehicle_requests');
        });

        Schema::create('delivery_notes', function (Blueprint $table) {
            $table->string('delivery_note_id', 20)->primary();
            $table->date('delivery_note_date');
            $table->string('supplier_id', 20);
            $table->string('invoice_id', 20)->nullable();
            $table->string('service_request_id', 20);
            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers');
            $table->foreign('invoice_id')->references('invoice_id')->on('invoices');
            $table->foreign('service_request_id')->references('service_request_id')->on('service_requests');
        });

        Schema::create('contains', function (Blueprint $table) {
            $table->string('service_request_id', 20);
            $table->string('service_item_id', 20);
            $table->integer('requested_quantity');
            $table->primary(['service_request_id', 'service_item_id']);
            $table->foreign('service_request_id')->references('service_request_id')->on('service_requests');
            $table->foreign('service_item_id')->references('service_item_id')->on('service_items');
        });

        Schema::create('delivers', function (Blueprint $table) {
            $table->string('service_item_id', 20);
            $table->string('delivery_note_id', 20);
            $table->integer('delivered_quantity');
            $table->primary(['service_item_id', 'delivery_note_id']);
            $table->foreign('service_item_id')->references('service_item_id')->on('service_items');
            $table->foreign('delivery_note_id')->references('delivery_note_id')->on('delivery_notes');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->string('service_item_id', 20);
            $table->string('purchase_order_id', 20);
            $table->integer('ordered_quantity');
            $table->primary(['service_item_id', 'purchase_order_id']);
            $table->foreign('service_item_id')->references('service_item_id')->on('service_items');
            $table->foreign('purchase_order_id')->references('purchase_order_id')->on('purchase_orders');
        });

        Schema::create('bills_service', function (Blueprint $table) {
            $table->string('service_item_id', 20);
            $table->string('invoice_id', 20);
            $table->integer('invoiced_quantity');
            $table->decimal('unit_price_excl_tax', 12, 2);
            $table->primary(['service_item_id', 'invoice_id']);
            $table->foreign('service_item_id')->references('service_item_id')->on('service_items');
            $table->foreign('invoice_id')->references('invoice_id')->on('invoices');
        });

        Schema::create('concerns_vehicle', function (Blueprint $table) {
            $table->string('vehicle_request_id', 20);
            $table->string('vehicle_registration', 30);
            $table->string('vehicle_nature', 100);
            $table->primary(['vehicle_request_id', 'vehicle_registration']);
            $table->foreign('vehicle_request_id')->references('vehicle_request_id')->on('vehicle_requests');
            $table->foreign('vehicle_registration')->references('vehicle_registration')->on('vehicles');
        });

        Schema::create('uses', function (Blueprint $table) {
            $table->string('agent_id', 20);
            $table->string('vehicle_registration', 30);
            $table->string('agent_nature', 100);
            $table->date('vehicle_departure_date');
            $table->date('vehicle_return_date');
            $table->time('departure_time');
            $table->time('return_time');
            $table->string('destination', 150);
            $table->integer('departure_km');
            $table->integer('return_km');
            $table->primary(['agent_id', 'vehicle_registration', 'vehicle_departure_date', 'departure_time']);
            $table->foreign('agent_id')->references('agent_id')->on('agents');
            $table->foreign('vehicle_registration')->references('vehicle_registration')->on('vehicles');
        });

        Schema::create('bills_vehicle', function (Blueprint $table) {
            $table->string('vehicle_registration', 30);
            $table->string('invoice_id', 20);
            $table->decimal('vehicle_rental_price', 12, 2);
            $table->primary(['vehicle_registration', 'invoice_id']);
            $table->foreign('vehicle_registration')->references('vehicle_registration')->on('vehicles');
            $table->foreign('invoice_id')->references('invoice_id')->on('invoices');
        });

        Schema::create('orders_vehicle', function (Blueprint $table) {
            $table->string('vehicle_registration', 30);
            $table->string('purchase_order_id', 20);
            $table->primary(['vehicle_registration', 'purchase_order_id']);
            $table->foreign('vehicle_registration')->references('vehicle_registration')->on('vehicles');
            $table->foreign('purchase_order_id')->references('purchase_order_id')->on('purchase_orders');
        });
    }

    public function down(): void
    {
        foreach ([
            'orders_vehicle', 'bills_vehicle', 'uses', 'concerns_vehicle', 'bills_service',
            'orders', 'delivers', 'contains', 'delivery_notes', 'invoices', 'purchase_orders',
            'vehicle_requests', 'vehicles', 'suppliers', 'vehicle_types', 'agents',
            'service_requests', 'service_items', 'reservations', 'room_requests', 'rooms',
            'room_types', 'requesting_units'
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
