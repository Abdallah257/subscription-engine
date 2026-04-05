<?php
namespace App\Services;

use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;

class SubscriptionService
{
    public function __construct(private SubscriptionRepositoryInterface $subscriptionRepo)
    {

    }

    // Create  subscription
    public function subscribe(User $user, Plan $plan)
    {

        // لو فيه trial
        $trialEnd = $plan->trial_days > 0 ? now()->addDays($plan->trial_days) : null;

        return $this->subscriptionRepo->create([
            'user_id'   => $user->id,
            'plan_id'   => $plan->id,
            'status'    => $trialEnd ? SubscriptionStatus::TRIALING->value : SubscriptionStatus::ACTIVE->value,
            'trial_end' => $trialEnd,
        ]);
    }

    // update status to success

    public function handlePaymentSuccess(Subscription $subscription)
    {
        $this->subscriptionRepo->update($subscription,
            [
                'status'           => SubscriptionStatus::ACTIVE->value,
                'grace_period_end' => null,
            ]);
    }

    // update status to grace
    public function handlePaymentFailure(Subscription $subscription)
    {
        // If payment fails, move to grace period (3 days)
        $this->subscriptionRepo->update($subscription,
            [
                'status'           => SubscriptionStatus::PAST_DUE->value,
                'grace_period_end' => now()->addDays(3),
            ]);
    }

    // cancel sub
    public function cancel(Subscription $subscription)
    {
        $this->subscriptionRepo->update($subscription,
            [
                'status'           => SubscriptionStatus::CANCELED->value,
                'subscription_end' => now(),
            ]);
    }
}
