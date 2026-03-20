<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try{
            DB::transaction(function () {
                // Create user-
                
                $user = User::firstOrCreate(
                    ['email' => 'admin@yopmail.com'],
                    [
                        'name' => 'admin',
                        'password' => Hash::make('Admin@123'),
                        'type' => UserType::ADMIN->value,
                    ]
                );

                // Ensure role exists
                $role = Role::where('name' ,'admin')->first();

                // Assign role
                $user->assignRole($role);
            });

            // Clear permission cache
            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        }catch(Exception $e){
            // dd($e->getMessage());
        }
    }
}
