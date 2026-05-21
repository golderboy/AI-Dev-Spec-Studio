<?php

namespace Database\Seeders;

use App\Models\AiProfile;
use Illuminate\Database\Seeder;

class AiProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            ['GPT', 'gpt', 'Requirement analysis and structured review', 'long-form analysis', 20000, true, false, true, false, 'Markdown', 10],
            ['Codex', 'codex', 'Repository implementation and code review', 'implementation brief', 30000, true, true, true, false, 'Markdown with changed files and verification', 20],
            ['BMS AI', 'bms-ai', 'Short direct report/dashboard prompt', 'short direct', 2000, false, false, false, true, 'Short instruction', 30],
            ['Figma AI', 'figma-ai', 'UI mockup and layout prompt', 'visual design brief', 6000, false, false, false, false, 'Design prompt', 40],
            ['Claude Code', 'claude-code', 'General code agent prompt', 'implementation brief', 30000, true, true, true, false, 'Markdown', 50],
            ['Kimi', 'kimi', 'General AI Dev prompt', 'structured brief', 20000, true, false, true, false, 'Markdown', 60],
            ['General AI Dev', 'general-ai-dev', 'Generic AI development assistant', 'structured workflow', 12000, true, false, true, false, 'Markdown', 70],
            ['Other', 'other', 'Fallback profile', 'generic', 8000, false, false, false, false, 'Markdown', 80],
        ];

        foreach ($profiles as [$name, $slug, $description, $style, $length, $long, $code, $files, $short, $format, $order]) {
            AiProfile::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => $description,
                'prompt_style' => $style,
                'max_prompt_length' => $length,
                'supports_long_context' => $long,
                'supports_code_execution' => $code,
                'supports_file_context' => $files,
                'requires_short_instruction' => $short,
                'default_output_format' => $format,
                'is_active' => true,
                'sort_order' => $order,
            ]);
        }
    }
}
