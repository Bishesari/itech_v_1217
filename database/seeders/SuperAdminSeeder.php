<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- ایجاد Superadmin ---
        $superadmin = User::create([
            'user_name' => 'Yasser',
            'password' => Hash::make('123456'), // تغییر پسورد بعد از اجرا ضروری است
            'is_active' => true,
            'is_superadmin' => true,
        ]);


        // --- ایجاد پروفایل اولیه ---
        Profile::create([
            'user_id' => $superadmin->id,
            'identifier_type' => 'national_id',
            'n_code' => '2063531218', // مقدار پیش‌فرض
            'f_name_fa' => 'یاسر',
            'l_name_fa' => 'بیشه سری',
        ]);

        // --- ایجاد یک contact اولیه ---
        $contact = Contact::firstOrCreate([
            'contact_value' => '09177755924',
            'type' => 'mobile',
            'is_verified' => true,
            'is_active' => true,
        ]);

        // attach contact به کاربر
        $superadmin->contacts()->attach($contact->id, ['is_primary' => true]);

    }
}
