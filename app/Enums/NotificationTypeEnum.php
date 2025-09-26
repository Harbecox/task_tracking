<?php

namespace App\Enums;

enum NotificationTypeEnum: string
{
    case STATUS_CHANGED = 'status_changed';
    case TASK_ASSIGNED = 'task_assigned';
    case OVERDUE = 'overdue';
}
