<?php

declare(strict_types=1);

namespace App\Notifications\Customer\Auth;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

final class VerifyEmailNotification extends VerifyEmail implements ShouldQueue
{
    use Queueable;
}
