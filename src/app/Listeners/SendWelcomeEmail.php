<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail
{
    public function handle(Registered $event): void
    {
        Mail::to($event->user->email)
            ->queue(new WelcomeMail($event->user));
    }
}
