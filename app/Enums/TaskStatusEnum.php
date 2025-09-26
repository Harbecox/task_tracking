<?php

namespace App\Enums;

enum TaskStatusEnum: string
{
    case NEW = 'new';
    case IN_PROCESS = 'in_progress';
    case COMPLETED = 'completed';
    case CANCELLED   = 'cancelled';
}
