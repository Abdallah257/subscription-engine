<?php
namespace App\Console\Commands;

use App\Enums\SubscriptionStatus;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;
use Illuminate\Console\Command;

class ProcessSubscriptions extends Command
{

    protected $signature   = 'app:process-subscriptions';
    protected $description = 'Command description';

    public function __construct(
        private SubscriptionRepositoryInterface $subscriptionRepo
    ) {
        parent::__construct();
    }

    public function handle()
    {
        // get expired trials
        $trials = $this->subscriptionRepo->getExpiredTrials();

        foreach ($trials as $subscription) {
            // subscription in grace
            $this->subscriptionRepo->update($subscription, [
                'status' => SubscriptionStatus::PAST_DUE->value,
            ]);
        }

        // get expired grace
        $expired = $this->subscriptionRepo->getExpiredGracePeriods();

        foreach ($expired as $subscription) {
            // cancel subscription
            $this->subscriptionRepo->update($subscription, [
                'status'           => SubscriptionStatus::CANCELED->value,
                'subscription_end' => now(),
            ]);
        }

        $this->info('Subscriptions processed successfully ');
    }
}
