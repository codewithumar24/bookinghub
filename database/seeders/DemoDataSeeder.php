<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Business;
use App\Models\Category;
use App\Models\Plan;
use App\Models\Review;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Models\User;
use App\Models\WorkingHour;
use App\Support\TenantContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Seeds run without tenant scoping so we can create across businesses.
        TenantContext::clear();

        /* ---------- Categories ---------- */
        $categoryDefs = [
            ['Salon & Beauty', 'salon', 'scissors'],
            ['Health & Clinic', 'clinic', 'heart'],
            ['Fitness & Gym', 'gym', 'bolt'],
            ['Spa & Wellness', 'spa', 'sparkles'],
            ['Tutoring', 'tutoring', 'academic-cap'],
            ['Auto & Mechanic', 'auto', 'wrench'],
        ];
        $categories = [];
        foreach ($categoryDefs as $i => [$name, $slug, $icon]) {
            $categories[$slug] = Category::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'icon' => $icon, 'sort_order' => $i,
            ]);
        }

        /* ---------- SaaS Plans ---------- */
        $plans = [
            ['Free', 0, ['max_staff' => 1, 'max_bookings' => 50, 'sms_quota' => 0, 'branding_removed' => false]],
            ['Starter', 1900, ['max_staff' => 3, 'max_bookings' => 300, 'sms_quota' => 100, 'branding_removed' => false]],
            ['Pro', 4900, ['max_staff' => 10, 'max_bookings' => 2000, 'sms_quota' => 1000, 'branding_removed' => true]],
            ['Business', 9900, ['max_staff' => 50, 'max_bookings' => 100000, 'sms_quota' => 5000, 'branding_removed' => true]],
        ];
        foreach ($plans as $i => [$name, $price, $features]) {
            Plan::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'price' => $price, 'currency' => 'USD',
                'interval' => 'month', 'features' => $features, 'is_active' => true, 'sort_order' => $i,
            ]);
        }
        $proPlan = Plan::where('slug', 'pro')->first();

        /* ---------- Super Admin ---------- */
        $admin = User::updateOrCreate(['email' => 'admin@bookinghub.test'], [
            'name' => 'Platform Admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'phone' => '+10000000000',
        ]);
        $admin->syncRoles(['super_admin']);

        /* ---------- Demo businesses ---------- */
        $businessDefs = [
            [
                'owner' => ['Amara Okafor', 'salon.owner@bookinghub.test'],
                'name' => 'Velvet & Co. Hair Studio', 'category' => 'salon', 'city' => 'Austin',
                'color' => '#7c3aed',
                'services' => [
                    ['Signature Cut & Style', 60, 6500, 45],
                    ['Balayage & Gloss', 150, 18000, 90],
                    ['Express Blowout', 30, 3500, 20],
                ],
                'staff' => ['Nadia Rahman', 'Chris Bell'],
            ],
            [
                'owner' => ['Dr. Ethan Cole', 'clinic.owner@bookinghub.test'],
                'name' => 'Northside Family Clinic', 'category' => 'clinic', 'city' => 'Denver',
                'color' => '#0891b2',
                'services' => [
                    ['General Consultation', 30, 8000, 15],
                    ['Annual Health Check', 60, 15000, 30],
                    ['Vaccination Visit', 20, 4000, 10],
                ],
                'staff' => ['Dr. Priya Nair', 'Nurse Jordan Lee'],
            ],
            [
                'owner' => ['Marcus Webb', 'gym.owner@bookinghub.test'],
                'name' => 'Ironworks Strength Lab', 'category' => 'gym', 'city' => 'Seattle',
                'color' => '#f97316',
                'services' => [
                    ['1:1 Personal Training', 60, 7000, 30],
                    ['Mobility & Recovery', 45, 5000, 20],
                    ['Intro Assessment', 30, 0, 15],
                ],
                'staff' => ['Tasha Green', 'Diego Alvarez'],
            ],
        ];

        foreach ($businessDefs as $def) {
            $owner = User::updateOrCreate(['email' => $def['owner'][1]], [
                'name' => $def['owner'][0],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'phone' => '+1'.random_int(2000000000, 9999999999),
            ]);
            $owner->syncRoles(['business_owner']);

            $business = Business::updateOrCreate(
                ['slug' => Str::slug($def['name'])],
                [
                    'owner_id' => $owner->id,
                    'category_id' => $categories[$def['category']]->id,
                    'name' => $def['name'],
                    'description' => 'Welcome to '.$def['name'].' — book your visit online in seconds. Real people, real care, and a booking experience that just works.',
                    'city' => $def['city'],
                    'country' => 'US',
                    'address' => random_int(100, 999).' Main Street, '.$def['city'],
                    'timezone' => 'America/Chicago',
                    'currency' => 'USD',
                    'status' => 'active',
                    'plan_id' => $proPlan?->id,
                    'trial_ends_at' => now()->addDays(14),
                    'settings' => ['brand_color' => $def['color'], 'gateways' => ['manual', 'stripe'], 'slot_granularity' => 15, 'min_lead_minutes' => 60],
                ]
            );

            // Business working hours: Mon–Sat 09:00–18:00, closed Sunday.
            for ($day = 0; $day <= 6; $day++) {
                $closed = $day === 0;
                WorkingHour::updateOrCreate(
                    ['owner_type' => Business::class, 'owner_id' => $business->id, 'day_of_week' => $day],
                    ['is_closed' => $closed, 'start_time' => $closed ? null : '09:00', 'end_time' => $closed ? null : '18:00']
                );
            }

            // Services
            $services = [];
            foreach ($def['services'] as $i => [$sname, $dur, $price, $buffer]) {
                $services[] = Service::updateOrCreate(
                    ['business_id' => $business->id, 'slug' => Str::slug($sname)],
                    [
                        'name' => $sname, 'description' => 'Book '.$sname.' with one of our specialists.',
                        'duration_min' => $dur, 'price' => $price,
                        'buffer_before' => 0, 'buffer_after' => (int) ($buffer / 3),
                        'is_active' => true, 'sort_order' => $i,
                    ]
                );
            }

            // Staff
            $staffUsers = [];
            foreach ($def['staff'] as $staffName) {
                $email = Str::slug($staffName).'@'.$business->slug.'.test';
                $staffUser = User::updateOrCreate(['email' => $email], [
                    'name' => $staffName,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]);
                $staffUser->syncRoles(['staff']);
                $business->staff()->syncWithoutDetaching([
                    $staffUser->id => ['role' => 'staff', 'invited_at' => now(), 'accepted_at' => now()],
                ]);
                StaffProfile::updateOrCreate(
                    ['user_id' => $staffUser->id, 'business_id' => $business->id],
                    ['title' => 'Specialist', 'bio' => $staffName.' has years of experience delighting clients.', 'is_active' => true]
                );

                // staff working hours match business
                for ($day = 1; $day <= 6; $day++) {
                    WorkingHour::updateOrCreate(
                        ['owner_type' => User::class, 'owner_id' => $staffUser->id, 'day_of_week' => $day],
                        ['is_closed' => false, 'start_time' => '09:00', 'end_time' => '18:00']
                    );
                }
                $staffUsers[] = $staffUser;
            }

            // Assign all staff to all services
            foreach ($services as $service) {
                $service->staff()->syncWithoutDetaching(collect($staffUsers)->pluck('id')->all());
            }

            // A demo customer + some bookings & reviews
            $customer = User::updateOrCreate(['email' => 'customer@bookinghub.test'], [
                'name' => 'Sam Rivera',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'phone' => '+15551234567',
            ]);
            $customer->syncRoles(['customer']);

            foreach (range(1, 5) as $n) {
                $service = $services[array_rand($services)];
                $staff = $staffUsers[array_rand($staffUsers)];
                $start = now()->addDays(random_int(-10, 12))->setTime(random_int(9, 16), [0, 15, 30, 45][array_rand([0, 1, 2, 3])]);
                $status = $start->isPast() ? 'completed' : 'confirmed';

                $booking = Booking::create([
                    'business_id' => $business->id,
                    'customer_id' => $customer->id,
                    'service_id' => $service->id,
                    'staff_id' => $staff->id,
                    'starts_at' => $start->copy()->utc(),
                    'ends_at' => $start->copy()->addMinutes($service->duration_min)->utc(),
                    'status' => $status,
                    'price' => $service->price,
                    'is_paid' => $status === 'completed',
                    'source' => 'public',
                ]);

                if ($status === 'completed' && random_int(0, 1)) {
                    Review::updateOrCreate(
                        ['booking_id' => $booking->id],
                        [
                            'business_id' => $business->id,
                            'customer_id' => $customer->id,
                            'rating' => random_int(4, 5),
                            'body' => 'Fantastic experience — smooth booking and great service. Highly recommend!',
                            'is_approved' => true,
                        ]
                    );
                }
            }
        }

        $this->command?->info('Demo data seeded. Logins (password = "password"):');
        $this->command?->line('  Super admin:     admin@bookinghub.test');
        $this->command?->line('  Business owners: salon.owner@bookinghub.test / clinic.owner@bookinghub.test / gym.owner@bookinghub.test');
        $this->command?->line('  Customer:        customer@bookinghub.test');
    }
}
