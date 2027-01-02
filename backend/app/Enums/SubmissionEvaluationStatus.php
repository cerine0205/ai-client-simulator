<?php

namespace App\Enums;

enum SubmissionEvaluationStatus: string
{
    case Pending = 'pending';
    case Evaluated = 'evaluated';
    case Failed = 'failed';
}
