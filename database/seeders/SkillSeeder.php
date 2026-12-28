<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'Laravel', 'category' => 'Backend', 'proficiency' => 92, 'sort_order' => 1],
            ['name' => 'PHP', 'category' => 'Backend', 'proficiency' => 90, 'sort_order' => 2],
            ['name' => 'MySQL', 'category' => 'Database', 'proficiency' => 88, 'sort_order' => 3],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'proficiency' => 86, 'sort_order' => 4],
            ['name' => 'HTML5', 'category' => 'Frontend', 'proficiency' => 95, 'sort_order' => 5],
            ['name' => 'CSS3', 'category' => 'Frontend', 'proficiency' => 92, 'sort_order' => 6],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'proficiency' => 94, 'sort_order' => 7],
            ['name' => 'React', 'category' => 'Frontend', 'proficiency' => 80, 'sort_order' => 8],
            ['name' => 'Git', 'category' => 'Tools', 'proficiency' => 88, 'sort_order' => 9],
            ['name' => 'GitHub', 'category' => 'Tools', 'proficiency' => 90, 'sort_order' => 10],
            ['name' => 'React Native', 'category' => 'Mobile', 'proficiency' => 84, 'sort_order' => 11],
            ['name' => 'Expo', 'category' => 'Mobile', 'proficiency' => 85, 'sort_order' => 12],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }
    }
}
