<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student; // <-- Make sure this is here!

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    Student::factory(10)->create();
}
}