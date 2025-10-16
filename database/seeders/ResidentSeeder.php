<?php

namespace Database\Seeders;

use App\Models\Resident;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResidentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Resident::create([
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'middle_name' => 'Santos',
            'birth_date' => '1990-05-15',
            'gender' => 'male',
            'contact_number' => '09123456789',
            'email' => 'juan.delacruz@example.com',
            'address' => '123 Main Street, Barangay Sample',
            'civil_status' => 'married',
            'occupation' => 'Teacher',
        ]);

        Resident::create([
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'middle_name' => 'Garcia',
            'birth_date' => '1985-03-22',
            'gender' => 'female',
            'contact_number' => '09187654321',
            'email' => 'maria.santos@example.com',
            'address' => '456 Oak Avenue, Barangay Sample',
            'civil_status' => 'single',
            'occupation' => 'Nurse',
        ]);

        Resident::create([
            'first_name' => 'Pedro',
            'last_name' => 'Reyes',
            'middle_name' => 'Mendoza',
            'birth_date' => '1978-11-10',
            'gender' => 'male',
            'contact_number' => '09234567890',
            'email' => 'pedro.reyes@example.com',
            'address' => '789 Pine Road, Barangay Sample',
            'civil_status' => 'widowed',
            'occupation' => 'Farmer',
        ]);

        Resident::create([
            'first_name' => 'Ana',
            'last_name' => 'Gonzales',
            'middle_name' => 'Lopez',
            'birth_date' => '1995-07-08',
            'gender' => 'female',
            'contact_number' => '09345678901',
            'email' => 'ana.gonzales@example.com',
            'address' => '321 Elm Street, Barangay Sample',
            'civil_status' => 'single',
            'occupation' => 'Student',
        ]);

        Resident::create([
            'first_name' => 'Carlos',
            'last_name' => 'Martinez',
            'middle_name' => 'Rodriguez',
            'birth_date' => '1965-12-03',
            'gender' => 'male',
            'contact_number' => '09456789012',
            'email' => 'carlos.martinez@example.com',
            'address' => '654 Maple Lane, Barangay Sample',
            'civil_status' => 'married',
            'occupation' => 'Retired',
        ]);

        Resident::create([
            'first_name' => 'Elena',
            'last_name' => 'Torres',
            'middle_name' => 'Fernandez',
            'birth_date' => '2000-01-20',
            'gender' => 'female',
            'contact_number' => '09567890123',
            'email' => 'elena.torres@example.com',
            'address' => '987 Birch Boulevard, Barangay Sample',
            'civil_status' => 'single',
            'occupation' => 'Engineer',
        ]);

        Resident::create([
            'first_name' => 'Miguel',
            'last_name' => 'Hernandez',
            'middle_name' => 'Perez',
            'birth_date' => '1982-09-14',
            'gender' => 'male',
            'contact_number' => '09678901234',
            'email' => 'miguel.hernandez@example.com',
            'address' => '147 Cedar Court, Barangay Sample',
            'civil_status' => 'divorced',
            'occupation' => 'Driver',
        ]);

        Resident::create([
            'first_name' => 'Sofia',
            'last_name' => 'Ramirez',
            'middle_name' => 'Gutierrez',
            'birth_date' => '1992-04-30',
            'gender' => 'female',
            'contact_number' => '09789012345',
            'email' => 'sofia.ramirez@example.com',
            'address' => '258 Walnut Way, Barangay Sample',
            'civil_status' => 'married',
            'occupation' => 'Accountant',
        ]);

        Resident::create([
            'first_name' => 'Luis',
            'last_name' => 'Morales',
            'middle_name' => 'Ortiz',
            'birth_date' => '1970-06-25',
            'gender' => 'male',
            'contact_number' => '09890123456',
            'email' => 'luis.morales@example.com',
            'address' => '369 Spruce Street, Barangay Sample',
            'civil_status' => 'married',
            'occupation' => 'Mechanic',
        ]);

        Resident::create([
            'first_name' => 'Isabella',
            'last_name' => 'Castillo',
            'middle_name' => 'Santiago',
            'birth_date' => '2010-08-12',
            'gender' => 'female',
            'contact_number' => '09901234567',
            'email' => 'isabella.castillo@example.com',
            'address' => '741 Ash Avenue, Barangay Sample',
            'civil_status' => 'single',
            'occupation' => 'Student',
        ]);
    }
}
