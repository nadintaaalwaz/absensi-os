<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $siteA = 'PT Maju Jaya - Surabaya';
        $siteB = 'RS Sehat Sentosa - Kediri';

        $data = [
            ['OS-001', 'Budi Santoso',   $siteA],
            ['OS-002', 'Kim Jisoo',    $siteA],
            ['OS-003', 'Arsya Maheswara',  $siteA],
            ['OS-004', 'Namiya Diraya',   $siteB],
            ['OS-005', 'Rudi Hartono',   $siteB],
            ['OS-006', 'Mala Artadinata', $siteB],
        ];

        foreach ($data as [$code, $name, $site]) {
            Employee::updateOrCreate(['code' => $code], ['name' => $name, 'site' => $site]);
        }
    }
}