<?php

namespace App\Enums;

enum Sender: string
{
    case Client = 'client';
    case Team = 'team';
}