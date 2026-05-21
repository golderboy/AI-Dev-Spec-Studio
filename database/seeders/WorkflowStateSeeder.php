<?php

namespace Database\Seeders;

use App\Models\WorkflowState;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkflowStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            ['Intake', 'กำลังเก็บข้อมูลโปรเจค', false],
            ['Need Info', 'ข้อมูลยังไม่ครบ ต้องถามเพิ่ม', false],
            ['Blueprint', 'กำลังวางแผน phase และ module', false],
            ['Document Draft', 'เอกสารกำลังร่างหรือแก้ไข', false],
            ['Quality Review', 'กำลังตรวจความครบถ้วนและความเสี่ยง', false],
            ['Prompt Ready', 'prompt พร้อมส่งต่อ AI Dev', false],
            ['Exported', 'สร้าง export package แล้ว', false],
            ['In Development', 'ส่งต่อ AI Dev หรือกำลังพัฒนา', false],
            ['Done', 'งานเสร็จตาม Definition of Done', true],
            ['Archived', 'เก็บถาวร ไม่ใช้งาน', true],
        ];

        foreach ($states as $index => [$name, $description, $isTerminal]) {
            WorkflowState::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'sort_order' => $index + 1,
                    'is_terminal' => $isTerminal,
                ]
            );
        }
    }
}
