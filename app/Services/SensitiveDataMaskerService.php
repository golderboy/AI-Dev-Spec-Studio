<?php

namespace App\Services;

class SensitiveDataMaskerService
{
    public function detect(string $text): array
    {
        $patterns = [
            'CID' => '/\b\d{13}\b/',
            'Phone' => '/\b0\d{8,9}\b/',
            'Email' => '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i',
        ];

        $findings = [];
        foreach ($patterns as $type => $pattern) {
            preg_match_all($pattern, $text, $matches);
            if (count($matches[0]) > 0) {
                $findings[] = ['type' => $type, 'count' => count($matches[0]), 'severity' => $type === 'CID' ? 'critical' : 'warning'];
            }
        }

        return $findings;
    }

    public function mask(string $text): string
    {
        $text = preg_replace('/\b\d{13}\b/', '[MASKED_CID]', $text);
        $text = preg_replace('/\b0\d{8,9}\b/', '[MASKED_PHONE]', $text);

        return preg_replace('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', '[MASKED_EMAIL]', $text);
    }

    public function detectAndMask(string $text): array
    {
        $findings = $this->detect($text);

        return [
            'masked_text' => $this->mask($text),
            'findings' => $findings,
            'has_sensitive_data' => ! empty($findings),
        ];
    }
}
