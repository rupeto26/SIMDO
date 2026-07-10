<?php

namespace App\Enums;

enum PlaceholderType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Number = 'number';
    case Date = 'date';
    case Dropdown = 'dropdown';
    case Repeatable = 'repeatable';
    case Formula = 'formula';
    case Image = 'image';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Text',
            self::Textarea => 'Textarea',
            self::Number => 'Number',
            self::Date => 'Date',
            self::Dropdown => 'Dropdown',
            self::Repeatable => 'Repeatable',
            self::Formula => 'Formula',
            self::Image => 'Image',
        };
    }
}
