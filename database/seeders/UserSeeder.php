<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');
        $now = now();

        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@hamromenu.com'],
            [
                'name' => 'Admin User',
                'password' => $password,
                'phone' => '+977-9841000000',
                'role' => 'super_admin',
                'email_verified_at' => $now,
                'is_active' => true,
            ]
        );

        $owners = [
            ['name' => 'Ram Sharma', 'email' => 'ram@demo.com', 'phone' => '+977-9841234567'],
            ['name' => 'Sita Thapa', 'email' => 'sita@demo.com', 'phone' => '+977-9841234568'],
            ['name' => 'Hari Gurung', 'email' => 'hari@demo.com', 'phone' => '+977-9841234569'],
            ['name' => 'Maya Shrestha', 'email' => 'maya@demo.com', 'phone' => '+977-9841234570'],
            ['name' => 'Bikash Tamang', 'email' => 'bikash@demo.com', 'phone' => '+977-9841234571'],
            ['name' => 'Anjali Maharjan', 'email' => 'anjali@demo.com', 'phone' => '+977-9841234572'],
            ['name' => 'Deepak Rai', 'email' => 'deepak@demo.com', 'phone' => '+977-9841234573'],
            ['name' => 'Priya Yadav', 'email' => 'priya@demo.com', 'phone' => '+977-9841234574'],
        ];

        $ownerUsers = [];
        foreach ($owners as $owner) {
            $ownerUsers[] = User::updateOrCreate(
                ['email' => $owner['email']],
                [
                    'name' => $owner['name'],
                    'password' => $password,
                    'phone' => $owner['phone'],
                    'role' => 'restaurant_owner',
                    'email_verified_at' => $now,
                    'is_active' => true,
                ]
            );
        }

        $managers = [
            ['name' => 'Rajesh Karki', 'email' => 'rajesh@demo.com', 'phone' => '+977-9841234580'],
            ['name' => 'Nirmal Thapa', 'email' => 'nirmal@demo.com', 'phone' => '+977-9841234581'],
        ];

        $managerUsers = [];
        foreach ($managers as $manager) {
            $managerUsers[] = User::updateOrCreate(
                ['email' => $manager['email']],
                [
                    'name' => $manager['name'],
                    'password' => $password,
                    'phone' => $manager['phone'],
                    'role' => 'manager',
                    'email_verified_at' => $now,
                    'is_active' => true,
                ]
            );
        }

        $staffMembers = [
            ['name' => 'Suman Dai', 'email' => 'suman@demo.com', 'phone' => '+977-9841234590'],
            ['name' => 'Kamala Devi', 'email' => 'kamala@demo.com', 'phone' => '+977-9841234591'],
            ['name' => 'Ram Bahadur', 'email' => 'ram2@demo.com', 'phone' => '+977-9841234592'],
        ];

        $staffUsers = [];
        foreach ($staffMembers as $staff) {
            $staffUsers[] = User::updateOrCreate(
                ['email' => $staff['email']],
                [
                    'name' => $staff['name'],
                    'password' => $password,
                    'phone' => $staff['phone'],
                    'role' => 'staff',
                    'email_verified_at' => $now,
                    'is_active' => true,
                ]
            );
        }

        $customers = [
            ['name' => 'Aarav Patel', 'email' => 'aarav@demo.com', 'phone' => '+977-9841234600'],
            ['name' => 'Sneha Magar', 'email' => 'sneha@demo.com', 'phone' => '+977-9841234601'],
            ['name' => 'Rohit Joshi', 'email' => 'rohit@demo.com', 'phone' => '+977-9841234602'],
        ];

        $customerUsers = [];
        foreach ($customers as $customer) {
            $customerUsers[] = User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'password' => $password,
                    'phone' => $customer['phone'],
                    'role' => 'customer',
                    'email_verified_at' => $now,
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Users seeded successfully.');
    }
}
