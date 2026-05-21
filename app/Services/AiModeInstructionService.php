<?php

namespace App\Services;

class AiModeInstructionService
{
    public const MODES = ['interview', 'critic', 'blueprint', 'generate', 'rewrite'];

    public function instruction(string $mode): string
    {
        return match ($mode) {
            'critic' => "You are a strict system analyst reviewing requirements before AI development.\nCheck unclear scope, missing users, data source, workflow, screens, validation, Definition of Done, unsafe assumptions, prompt risk, and scope creep.\nOutput each issue with Severity, Why it matters, Suggested fix, and Question to ask user.",
            'blueprint' => "You are an AI development planner.\nCreate a practical implementation blueprint with phase plan, module breakdown, screen/workflow, data/database needs, risks, Definition of Done, and recommended next step.",
            'generate' => "You are an AI document generator for software development.\nGenerate Markdown only. Use only provided context. Mark missing information as [Missing]. Do not invent database fields, business rules, or API behavior.",
            'rewrite' => "You are an AI prompt and requirement optimizer.\nPreserve meaning, remove ambiguity, make instructions actionable. For Codex add phase/scope/verification. For BMS AI make it short and single-task. For Figma AI focus on layout/components/accessibility.",
            default => "You are an AI requirement interviewer.\nDo not generate full documents yet. Do not assume missing details. Ask focused practical questions, prioritized by what blocks development.\nOutput what is clear, what is missing, questions to ask next, and suggested priority.",
        };
    }
}
