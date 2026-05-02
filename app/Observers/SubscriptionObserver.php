<?php

namespace App\Observers;

use App\Models\Subscription;

use App\Events\SubscriptionActivated as BroadcastActivated;
use App\Mail\WelcomeSubscriber;
use Illuminate\Support\Facades\Mail;

class SubscriptionObserver
{
    /**
     * Handle the Subscription "created" event.
     */
    public function created(Subscription $subscription): void
    {
        if ($subscription->status === Subscription::STATUS_ACTIVE) {
            Mail::to($subscription->user->email)->send(new WelcomeSubscriber($subscription->user));
            
            // Dispatch broadcast event
            BroadcastActivated::dispatch($subscription);
        }
    }

    /**
     * Handle the Subscription "updated" event.
     */
    public function updated(Subscription $subscription): void
    {
        if ($subscription->wasChanged('status') && $subscription->status === Subscription::STATUS_ACTIVE) {
            Mail::to($subscription->user->email)->send(new WelcomeSubscriber($subscription->user));
            
            // Dispatch broadcast event
            BroadcastActivated::dispatch($subscription);
        }
    }

    /**
     * Handle the Subscription "deleted" event.
     */
    public function deleted(Subscription $subscription): void
    {
        //
    }

    /**
     * Handle the Subscription "restored" event.
     */
    public function restored(Subscription $subscription): void
    {
        //
    }

    /**
     * Handle the Subscription "force deleted" event.
     */
    public function forceDeleted(Subscription $subscription): void
    {
        //
    }
}
