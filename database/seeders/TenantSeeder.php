<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\Subscription;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserRole;
use App\Enums\SubscriptionStatus;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. إنشاء المستخدم (المالك)
        $user = User::create([
            'name'     => 'Abu Ahmed',
            'email'    => 'owner@restaurant.com',
            'phone'    => '07700000000',
            'password' => Hash::make('password'), // كلمة المرور: password
            'role'     => UserRole::OWNER,
        ]);

        // 2. إنشاء المطعم وربطه بالمالك
        $restaurant = Restaurant::create([
            'owner_id'        => $user->id,
            'name'            => 'مطعم الخير',
            'slug'            => 'alkhair-restaurant',
            'is_active'       => true,
            'primary_color'   => '#FF5733',
            'whatsapp_number' => '07700000000',
        ]);

        // 3. تحديث المستخدم لربطه بالمطعم (لحل العلاقة الدائرية)
        // $user->update(['restaurant_id' => $restaurant->id]);

        // 4. إنشاء اشتراك تجريبي (Trial) لمدة 14 يوم
        Subscription::create([
            'restaurant_id' => $restaurant->id,
            'status'        => SubscriptionStatus::TRIAL,
            'starts_at'     => now(),
            'ends_at'       => now()->addDays(14),
            'trial_ends_at' => now()->addDays(14),
        ]);

        // رسالة تأكيد في التيرمينال
        $this->command->info('Test Tenant (Abu Ahmed) created successfully!');
        $this->command->info('Email: owner@restaurant.com | Password: password');
    }
}
