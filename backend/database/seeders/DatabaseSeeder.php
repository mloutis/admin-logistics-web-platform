<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('requesting_units')->insert([
            'unit_code' => 'RU001',
            'unit_name' => 'Marketing Operations'
        ]);

        DB::table('room_types')->insert([
            'room_type_id' => 'RT01',
            'room_type_description' => 'Meeting room'
        ]);

        DB::table('rooms')->insert([
            'room_id' => 'R001',
            'room_designation' => 'Training Room A',
            'reservation_type' => 'Internal',
            'room_type_id' => 'RT01'
        ]);

        DB::table('room_requests')->insert([
            'room_request_id' => 'RR20260115',
            'request_date' => '2026-01-15',
            'unit_code' => 'RU001'
        ]);

        DB::table('reservations')->insert([
            'reservation_id' => 'RSV20260115',
            'reservation_start_date' => '2026-01-20',
            'reservation_end_date' => '2026-01-20',
            'reservation_start_time' => '09:00:00',
            'reservation_end_time' => '12:00:00',
            'room_id' => 'R001',
            'room_request_id' => 'RR20260115'
        ]);

        DB::table('service_items')->insert([
            'service_item_id' => 'SI01',
            'service_item_description' => 'Video projector'
        ]);

        DB::table('service_requests')->insert([
            'service_request_id' => 'SR20260115',
            'service_request_date' => '2026-01-15',
            'reservation_id' => 'RSV20260115'
        ]);

        DB::table('agents')->insert([
            'agent_id' => 'AG001',
            'agent_last_name' => 'Smith',
            'agent_first_name' => 'John',
            'agent_address' => 'Regional office'
        ]);

        DB::table('vehicle_types')->insert([
            'vehicle_type_id' => 'VT01',
            'vehicle_type_description' => 'Service vehicle'
        ]);

        DB::table('suppliers')->insert([
            'supplier_id' => 'SUP01',
            'supplier_address' => '120 Logistics Avenue',
            'supplier_phone' => '+1-000-000-0000'
        ]);

        DB::table('vehicles')->insert([
            'vehicle_registration' => 'VH001',
            'vehicle_type_id' => 'VT01',
            'supplier_id' => 'SUP01'
        ]);

        DB::table('vehicle_requests')->insert([
            'vehicle_request_id' => 'VR20260115',
            'vehicle_request_date' => '2026-01-15',
            'reservation_id' => 'RSV20260115',
            'agent_id' => 'AG001'
        ]);

        DB::table('purchase_orders')->insert([
            'purchase_order_id' => 'PO20260115',
            'purchase_order_date' => '2026-01-16',
            'external_room_start_date' => '2026-01-20',
            'external_room_end_date' => '2026-01-20',
            'vehicle_rental_start_date' => '2026-01-20',
            'vehicle_rental_end_date' => '2026-01-20',
            'room_request_id' => 'RR20260115',
            'service_request_id' => 'SR20260115',
            'vehicle_request_id' => 'VR20260115',
            'supplier_id' => 'SUP01'
        ]);

        DB::table('invoices')->insert([
            'invoice_id' => 'INV20260125',
            'invoice_date' => '2026-01-25',
            'room_rental_price' => 150.00,
            'reservation_id' => 'RSV20260115',
            'supplier_id' => 'SUP01',
            'service_request_id' => 'SR20260115',
            'vehicle_request_id' => 'VR20260115'
        ]);

        DB::table('delivery_notes')->insert([
            'delivery_note_id' => 'DN20260120',
            'delivery_note_date' => '2026-01-20',
            'supplier_id' => 'SUP01',
            'invoice_id' => 'INV20260125',
            'service_request_id' => 'SR20260115'
        ]);
    }
}
