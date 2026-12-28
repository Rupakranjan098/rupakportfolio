<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Rupak Ranjan',
            'role_title' => 'Full Stack Developer',
            'tagline' => 'One developer. Two screens.',
            'availability' => 'Available for freelance',
            'experience_years' => '1+',
            'projects_completed' => '5+',
            'happy_clients' => '5+',
            'email' => 'rupakranjanmohanta13@gmail.com',
            'phone' => '8249903916',
            'linkedin_url' => 'https://www.linkedin.com/in/itsrupak/',
            'github_url' => 'https://github.com/Rupakranjan098',
            'bio' => 'I design and build fast, purposeful web applications and mobile apps — combining clean Laravel backends with crisp, responsive interfaces.',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
