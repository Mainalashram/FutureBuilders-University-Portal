<?php

namespace App\Enums;

// State and private universities have a page of their own.
// للجامعات الحكومية صفحة وللجامعات الخاصة صفحة
enum UniversityType: string
{
    case State = 'state';
    case Private = 'private';
}
