import { ResourceDefinition } from './models';

export const RESOURCE_DEFINITIONS: ResourceDefinition[] = [
  { label: 'Requesting Units', endpoint: 'requesting-units', primaryKey: 'unit_code', fields: ['unit_code', 'unit_name'] },
  { label: 'Room Types', endpoint: 'room-types', primaryKey: 'room_type_id', fields: ['room_type_id', 'room_type_description'] },
  { label: 'Rooms', endpoint: 'rooms', primaryKey: 'room_id', fields: ['room_id', 'room_designation', 'reservation_type', 'room_type_id'] },
  { label: 'Room Requests', endpoint: 'room-requests', primaryKey: 'room_request_id', fields: ['room_request_id', 'request_date', 'unit_code'] },
  { label: 'Reservations', endpoint: 'reservations', primaryKey: 'reservation_id', fields: ['reservation_id', 'reservation_start_date', 'reservation_end_date', 'reservation_start_time', 'reservation_end_time', 'room_id', 'room_request_id'] },
  { label: 'Service Items', endpoint: 'service-items', primaryKey: 'service_item_id', fields: ['service_item_id', 'service_item_description'] },
  { label: 'Service Requests', endpoint: 'service-requests', primaryKey: 'service_request_id', fields: ['service_request_id', 'service_request_date', 'reservation_id'] },
  { label: 'Vehicle Types', endpoint: 'vehicle-types', primaryKey: 'vehicle_type_id', fields: ['vehicle_type_id', 'vehicle_type_description'] },
  { label: 'Vehicles', endpoint: 'vehicles', primaryKey: 'vehicle_registration', fields: ['vehicle_registration', 'vehicle_type_id', 'supplier_id'] },
  { label: 'Agents', endpoint: 'agents', primaryKey: 'agent_id', fields: ['agent_id', 'agent_last_name', 'agent_first_name', 'agent_address'] },
  { label: 'Vehicle Requests', endpoint: 'vehicle-requests', primaryKey: 'vehicle_request_id', fields: ['vehicle_request_id', 'vehicle_request_date', 'reservation_id', 'agent_id'] },
  { label: 'Suppliers', endpoint: 'suppliers', primaryKey: 'supplier_id', fields: ['supplier_id', 'supplier_address', 'supplier_phone'] },
  { label: 'Purchase Orders', endpoint: 'purchase-orders', primaryKey: 'purchase_order_id', fields: ['purchase_order_id', 'purchase_order_date', 'external_room_start_date', 'external_room_end_date', 'vehicle_rental_start_date', 'vehicle_rental_end_date', 'room_request_id', 'service_request_id', 'vehicle_request_id', 'supplier_id'] },
  { label: 'Invoices', endpoint: 'invoices', primaryKey: 'invoice_id', fields: ['invoice_id', 'invoice_date', 'room_rental_price', 'reservation_id', 'supplier_id', 'service_request_id', 'vehicle_request_id'] },
  { label: 'Delivery Notes', endpoint: 'delivery-notes', primaryKey: 'delivery_note_id', fields: ['delivery_note_id', 'delivery_note_date', 'supplier_id', 'invoice_id', 'service_request_id'] }
];
