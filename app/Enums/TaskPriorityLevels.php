<?php

namespace App\Enums;

enum TaskPriorityLevels: string
{
    case URGENT = 'urgent';
    case HIGH = 'high';
    case MEDIUM = 'medium';
    case LOW = 'low';
}
