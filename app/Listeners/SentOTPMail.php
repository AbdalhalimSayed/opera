<?php

namespace App\Listeners;

use App\Events\CreateOTPEvent;
use App\Mail\SendOTPMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SentOTPMail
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
    public function handle(CreateOTPEvent $event): void
    {

        Mail::to($event->createOtp->user_email)->send(new SendOTPMail($event->createOtp));
    }
}
