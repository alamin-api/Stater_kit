<?php
namespace App\Enum;

enum ReferralStatus: string {
    case PENDING    = 'pending';
    case REGISTERED = 'registered';
    case SUBSCRIBED = 'subscribed';
    case REWARDED   = 'rewarded';
    case PAID       = 'paid';
    case EXPIRED    = 'expired';
}
