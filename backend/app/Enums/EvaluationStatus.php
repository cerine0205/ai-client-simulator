<?php

namespace App\Enums;

enum EvaluationStatus: string
{
    case Accepted = 'accepted';
    case RevisionRequired = 'revision_required';
}