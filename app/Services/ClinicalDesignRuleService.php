<?php

namespace App\Services;

use App\Models\ProjectPreset;

class ClinicalDesignRuleService
{
    public function getClinicalUiRules(): string
    {
        return "Clinical UI Rules\n- Use clean hospital dashboard layout.\n- Keep tables readable with clear column labels and empty states.\n- Use summary cards only for key operational metrics.\n- Use accessible status badges with text labels.\n- Use red only for errors, critical alerts, or destructive actions.\n- Avoid playful, decorative, or low-contrast visual styles.";
    }

    public function buildDesignRuleBlock(?ProjectPreset $preset): string
    {
        $rules = $preset?->default_design_rules ?: $this->getClinicalUiRules();

        return "## Clinical UI Rules\n".$rules;
    }

    public function buildFigmaPromptStyleBlock(): string
    {
        return "Clean hospital dashboard UI\nClinical blue theme\nReadable data table\nSummary cards\nClear filter bar\nAccessible status badges\nNo playful style\nRed only for errors, critical, or destructive actions";
    }
}
