<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Expert = 'expert';
    case Candidate = 'candidate';
}
