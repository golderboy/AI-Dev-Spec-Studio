<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class VersionCompareService
{
    public function compare(Model $from, Model $to): array
    {
        return [
            'from' => $from,
            'to' => $to,
            'from_lines' => preg_split('/\R/', (string) $from->content),
            'to_lines' => preg_split('/\R/', (string) $to->content),
        ];
    }
}
