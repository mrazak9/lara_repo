<?php

namespace App\Enums;

enum WorkflowState: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case InReview = 'in_review';
    case Approved = 'approved';
    case InEdit = 'in_edit';
    case NeedsRevision = 'needs_revision';
    case Rejected = 'rejected';
    case Published = 'published';
    case Withdrawn = 'withdrawn';
}

