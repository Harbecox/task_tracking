<?php

namespace App\Enums;

enum UserPositionEnum: string
{
    case MANAGER = 'manager';
    case DEVELOPER = 'developer';
    case TESTER = 'tester';
}
