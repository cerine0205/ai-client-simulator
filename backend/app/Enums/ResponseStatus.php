<?php

namespace App\Enums;

enum ResponseStatus: string
{
    case Pending = 'pending';
    case Completed = 'completed';
    case Failed = 'failed';
}