export interface User {
  id?: number;
  name?: string;
  email?: string;
  password?: string;
}

export interface RequestingUnit {
  unit_code: string;
  unit_name: string;
}

export interface RoomRequest {
  room_request_id: string;
  request_date: string;
  unit_code: string;
}

export interface Reservation {
  reservation_id: string;
  reservation_start_date: string;
  reservation_end_date: string;
  reservation_start_time: string;
  reservation_end_time: string;
  room_id: string;
  room_request_id: string;
}

export interface Room {
  room_id: string;
  room_designation: string;
  reservation_type: string;
  room_type_id: string;
}

export interface RoomType {
  room_type_id: string;
  room_type_description: string;
}

export interface ServiceRequest {
  service_request_id: string;
  service_request_date: string;
  reservation_id: string;
}

export interface ServiceItem {
  service_item_id: string;
  service_item_description: string;
}

export interface VehicleRequest {
  vehicle_request_id: string;
  vehicle_request_date: string;
  reservation_id: string;
  agent_id: string;
}

export interface Vehicle {
  vehicle_registration: string;
  vehicle_type_id: string;
  supplier_id: string;
}

export interface Agent {
  agent_id: string;
  agent_last_name: string;
  agent_first_name: string;
  agent_address: string;
}

export interface VehicleType {
  vehicle_type_id: string;
  vehicle_type_description: string;
}

export interface PurchaseOrder {
  purchase_order_id: string;
  purchase_order_date: string;
  external_room_start_date?: string;
  external_room_end_date?: string;
  vehicle_rental_start_date?: string;
  vehicle_rental_end_date?: string;
  room_request_id?: string;
  service_request_id?: string;
  vehicle_request_id?: string;
  supplier_id: string;
}

export interface Invoice {
  invoice_id: string;
  invoice_date: string;
  room_rental_price?: number;
  reservation_id?: string;
  supplier_id: string;
  service_request_id?: string;
  vehicle_request_id?: string;
}

export interface Supplier {
  supplier_id: string;
  supplier_address: string;
  supplier_phone: string;
}

export interface DeliveryNote {
  delivery_note_id: string;
  delivery_note_date: string;
  supplier_id: string;
  invoice_id?: string;
  service_request_id: string;
}

export interface ResourceDefinition {
  label: string;
  endpoint: string;
  primaryKey: string;
  fields: string[];
}
