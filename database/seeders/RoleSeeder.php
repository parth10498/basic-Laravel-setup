<?php

namespace Database\Seeders;

use App\Models\Role;
use Exception;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try{
            $roles = ['admin', 'user'];

            DB::transaction(function () use ($roles) {
                foreach ($roles as $role) {
                    Role::firstOrCreate([
                        'name' => $role,
                        'guard_name' => 'web',
                    ]);
                }
            });
        }catch(Exception $e){

        }
    }
}
