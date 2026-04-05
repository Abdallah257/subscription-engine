<?php
namespace App\Repositories\Implements;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;

class SubscriptionRepositoryImplement implements SubscriptionRepositoryInterface
{
    public function create(array $data)
    {
        return Subscription::create($data);
    }

    public function findByUuid($uuid)
    {
        return Subscription::where('uuid', $uuid)->first();
    }

    public function update(Subscription $subscription, array $data)
    {
        return $subscription->update($data);
    }

    public function getExpiredTrials()
    {
        return Subscription::where('status', SubscriptionStatus::TRIALING->value)->where('trial_end', '<', now())->get();
    }

    public function getExpiredGracePeriods()
    {
        return Subscription::where('status', SubscriptionStatus::PAST_DUE->value)->where('grace_period_end', '<', now())->get();
    }
}
