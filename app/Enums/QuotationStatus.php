<?php

namespace App\Enums;

enum QuotationStatus: string
{
    case Draft = 'draft';
    case NeedsReview = 'needs_review';
}
