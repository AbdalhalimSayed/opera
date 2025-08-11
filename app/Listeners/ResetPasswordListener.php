<?php

namespace App\Listeners;

use App\Events\ResetPasswordEvent;
use App\Mail\RestPassword;
use App\Mail\SendOTPMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class ResetPasswordListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ResetPasswordEvent $event): void
    {
        Mail::to($event->restPassword->user_email)->send(new RestPassword($event->restPassword));
    }
}
