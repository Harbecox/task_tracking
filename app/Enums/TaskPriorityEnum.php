<?php

namespace App\Enums;

enum TaskPriorityEnum: string
{
    case HIGH = 'high';
    case NORMAL = 'normal';
    case LOW = 'low';
}
