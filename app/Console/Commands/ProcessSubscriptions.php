<?php

namespace App\Console\Commands;

use App\Enums\SubscriptionStatus;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;
use Illuminate\Console\Command;

class ProcessSubscriptions extends Command
{
    protected $signature   = 'app:process-subscriptions';
    protected $description = 'Transition expired trials to past_due and cancel subscriptions after expired grace periods';

    public function __construct(
        private SubscriptionRepositoryInterface $subscriptionRepo
    ) {
        parent::__construct();
    }

    public function handle()
    {
        // Move expired trials to past_due with a 3-day grace window
        $trials = $this->subscriptionRepo->getExpiredTrials();

        foreach ($trials as $subscription) {
            $this->subscriptionRepo->update($subscription, [
                'status'           => SubscriptionStatus::PAST_DUE->value,
                'grace_period_end' => now()->addDays(3),
            ]);
        }

        // Cancel subscriptions whose grace period has expired
        $expired = $this->subscriptionRepo->getExpiredGracePeriods();

        foreach ($expired as $subscription) {
            $this->subscriptionRepo->update($subscription, [
                'status'           => SubscriptionStatus::CANCELED->value,
                'subscription_end' => now(),
            ]);
        }

        $this->info('Subscriptions processed successfully');
    }
}
