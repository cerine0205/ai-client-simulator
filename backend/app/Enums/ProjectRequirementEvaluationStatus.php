<?php

namespace App\Enums;

enum ProjectRequirementEvaluationStatus: string
{
    case NotEvaluated = 'not_evaluated';
    case Passed = 'passed';
    case NeedsRevision = 'needs_revision';
}