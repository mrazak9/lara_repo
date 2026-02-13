<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case AdminPerpus = 'admin_perpus';
    case Editor = 'editor';
    case Reviewer = 'reviewer';
    case Depositor = 'depositor';
}

