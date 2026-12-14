<?php

namespace App\Enums;

enum TaskStatus: string {
    case PENDING = 'pending';
    case COMPLETED = 'completed';

    public static function values(): array {
        $values = [];
        foreach (self::cases() as $relevance) {
            $values[$relevance->name] = $relevance->value;
        }
        return $values;
    }
}
