<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AiProfileSeeder::class,
            PromptTemplateSeeder::class,
            AiProviderSeeder::class,
            ProjectPresetSeeder::class,
            WorkflowStateSeeder::class,
        ]);
    }
}
