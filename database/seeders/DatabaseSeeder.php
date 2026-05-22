<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\Inventory;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample patients
        $patients = [
            ['first_name' => 'John', 'last_name' => 'Doe', 'email' => 'john@example.com', 'phone' => '09123456789', 'address' => '123 Main St', 'category' => 'Adult', 'allergies' => 'None', 'medical_notes' => 'Regular patient'],
            ['first_name' => 'Jane', 'last_name' => 'Smith', 'email' => 'jane@example.com', 'phone' => '09876543210', 'address' => '456 Oak Ave', 'category' => 'Adult', 'allergies' => 'Penicillin', 'medical_notes' => ''],
            ['first_name' => 'Maria', 'last_name' => 'Santos', 'email' => 'maria@example.com', 'phone' => '09111234567', 'address' => '789 Pine St', 'category' => 'Senior', 'allergies' => 'None', 'medical_notes' => 'High blood pressure'],
            ['first_name' => 'Jose', 'last_name' => 'Cruz', 'email' => 'jose@example.com', 'phone' => '09221234567', 'address' => '321 Elm Rd', 'category' => 'Child', 'allergies' => 'Peanuts', 'medical_notes' => 'Asthma'],
        ];
        
        foreach ($patients as $patient) {
            Patient::create($patient);
        }

        // Create sample doctors
        $doctors = [
            ['name' => 'Dr. Anna Reyes', 'specialization' => 'General Physician', 'regular_checkup_fee' => 500, 'specialized_consultation_fee' => 800, 'clinic_schedule' => 'Mon-Fri 9AM-5PM', 'status' => 'Available'],
            ['name' => 'Dr. Mark Lopez', 'specialization' => 'Dentist', 'regular_checkup_fee' => 600, 'specialized_consultation_fee' => 1200, 'clinic_schedule' => 'Mon, Wed, Fri 10AM-6PM', 'status' => 'Available'],
            ['name' => 'Dr. Sarah Tan', 'specialization' => 'Pediatrician', 'regular_checkup_fee' => 550, 'specialized_consultation_fee' => 900, 'clinic_schedule' => 'Tue-Thu 8AM-4PM', 'status' => 'Available'],
            ['name' => 'Dr. Chris Dimagiba', 'specialization' => 'Dermatologist', 'regular_checkup_fee' => 700, 'specialized_consultation_fee' => 1500, 'clinic_schedule' => 'Mon-Sat 11AM-7PM', 'status' => 'On Leave'],
        ];
        
        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }

        // Create sample rooms
        $rooms = [
            ['room_name' => 'Consultation Room 1', 'room_type' => 'Consultation', 'is_available' => true],
            ['room_name' => 'Consultation Room 2', 'room_type' => 'Consultation', 'is_available' => true],
            ['room_name' => 'Dental Room', 'room_type' => 'Dental', 'is_available' => true],
            ['room_name' => 'Laboratory Room', 'room_type' => 'Laboratory', 'is_available' => true],
            ['room_name' => 'Procedure Room', 'room_type' => 'Procedure', 'is_available' => true],
        ];
        
        foreach ($rooms as $room) {
            Room::create($room);
        }

        // Create sample inventory
        $inventory = [
            ['item_name' => 'Gloves', 'stock_quantity' => 500, 'unit' => 'pairs', 'reorder_level' => 100],
            ['item_name' => 'Syringes', 'stock_quantity' => 200, 'unit' => 'pieces', 'reorder_level' => 50],
            ['item_name' => 'Face Masks', 'stock_quantity' => 1000, 'unit' => 'pieces', 'reorder_level' => 200],
            ['item_name' => 'Testing Kits', 'stock_quantity' => 50, 'unit' => 'kits', 'reorder_level' => 20],
            ['item_name' => 'Alcohol', 'stock_quantity' => 30, 'unit' => 'bottles', 'reorder_level' => 10],
            ['item_name' => 'Bandages', 'stock_quantity' => 150, 'unit' => 'rolls', 'reorder_level' => 30],
        ];
        
        foreach ($inventory as $item) {
            Inventory::create($item);
        }
    }
}