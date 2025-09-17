<?php

namespace App\Enums;

enum FdrStatus: string
{
    case Completed = 'completed';
    case NotStarted = 'not_started';
    case Running = 'running';
    case Closed = 'closed';
}
