<?php

namespace App\Enums;

enum ReviewDecision: string
{
    case Approve = 'approve';
    case Reject = 'reject';
    case RequestRevision = 'request_revision';
}

