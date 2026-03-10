<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Divisions
        DB::unprepared("
            INSERT INTO `divisions` (`type`, `name`) VALUES
            ('hospitals', 'Dhaka'),
            ('hospitals', 'Chattogram'),
            ('hospitals', 'Rajshahi'),
            ('hospitals', 'Khulna'),
            ('hospitals', 'Barishal'),
            ('hospitals', 'Sylhet'),
            ('hospitals', 'Rangpur'),
            ('hospitals', 'Mymensingh'),
            ('doctors', 'Dhaka'),
            ('doctors', 'Chattogram'),
            ('doctors', 'Rajshahi'),
            ('doctors', 'Khulna'),
            ('doctors', 'Barishal'),
            ('doctors', 'Sylhet'),
            ('doctors', 'Rangpur'),
            ('doctors', 'Mymensingh');
        ");

        // Specialities
        DB::unprepared("
            INSERT INTO `specialities` (`name`, `division_id`) VALUES
            ('Acupuncture', 9),
            ('Cardiology', 9),
            ('Dermatology', 9),
            ('Neurology', 9);
        ");

        // Hospitals
        DB::unprepared("
            INSERT INTO `hospitals` (`name`, `division_id`, `address`, `mobile`) VALUES
            ('Aalok Healthcare Kachukhet', 1, 'Rajanighandha Tower (4th & 5th Floor), Kachukhet, Dhaka', '01725694669'),
            ('City Hospital, Dhaka', 1, '123 City Road, Dhaka', '01711223344');
        ");

        // Doctors
        DB::unprepared("
            INSERT INTO `doctors` (`name`, `email`, `mobile`, `bm_dc_number`, `degree`, `training`, `workplace`, `designation`, `trxid`, `feedback`, `image`) VALUES
            ('Dr. Ferdousi Begum', 'ferdousi@example.com', '01787319453', '22558899', 'BDS, MS, BCS (Health)', NULL, 'Rangpur Medical College & Hospital', 'Associate Professor & Head of Department (Conservative Dentistry & Endodontics) Unit Head (Dental Unit)', '12345678', 'Google', NULL),
            ('Dr. Rahim Ahmed', 'rahim@example.com', '01799887766', '33445566', 'MBBS, FCPS', 'Cardiology Fellowship', 'City Hospital, Chattogram', 'Consultant Cardiologist', '87654321', 'Facebook', NULL);
        ");

        // Chambers
        DB::unprepared("
            INSERT INTO `chambers` (`doctor_id`, `name`, `address`, `appointment_number`, `visiting_hour`) VALUES
            (1, 'Elegant Dentistry, Rangpur', 'Canopus Building (4th Floor), 39/7, RDRS More, Dhap, Jail Road, Rangpur', '01764889923', '2pm to 3pm (Monday & Wednesday)'),
            (2, 'Heart Care Clinic, Chattogram', '456 Heart Road, Chattogram', '01755667788', '5pm to 8pm (Tue & Thu)');
        ");

        // Doctor-Hospital relation
        DB::unprepared("
            INSERT INTO `doctor_hopital` (`doctor_id`, `Hospital_id`) VALUES
            (1, 1),
            (2, 2);
        ");

        // Doctor-Speciality relation
        DB::unprepared("
            INSERT INTO `doctor_speciality` (`doctor_id`, `speciality_id`) VALUES
            (1, 1),
            (2, 2);
        ");
    }
}
