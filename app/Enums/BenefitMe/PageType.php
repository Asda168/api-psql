<?php

namespace App\Enums\BenefitMe;

enum PageType: string
{
    case STORE   = 'store';
    case FOOD    = 'food';
    case SERVICE = 'service';
}