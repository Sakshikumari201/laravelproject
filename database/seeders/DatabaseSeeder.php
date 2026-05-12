<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CourtCase;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Roles
        $judgeRole = Role::create(['name' => 'judge']);
        $lawyerRole = Role::create(['name' => 'lawyer']);
        $staffRole = Role::create(['name' => 'staff']);
        $litigantRole = Role::create(['name' => 'litigant']);
        $adminRole = Role::create(['name' => 'admin']);

        // Create Admin
        $admin = User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@court.gov',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole($adminRole);

        // Create a Judge
        $judge = User::factory()->create([
            'name' => 'Hon. Justice Smith',
            'email' => 'judge@court.gov',
            'password' => bcrypt('password'),
        ]);
        $judge->assignRole($judgeRole);

        // Create a Lawyer
        $lawyer = User::factory()->create([
            'name' => 'Counsel Jane Doe',
            'email' => 'lawyer@legal.com',
            'password' => bcrypt('password'),
        ]);
        $lawyer->assignRole($lawyerRole);

        // Create some sample cases
        CourtCase::create([
            'case_number' => 'CV-2026-001',
            'title' => 'Smith vs. Johnson Corp',
            'type' => 'Civil',
            'status' => 'active',
            'judge_id' => $judge->id,
            'registered_by' => $lawyer->id,
            'description' => 'Contractual dispute regarding construction services.'
        ]);
    }
}
