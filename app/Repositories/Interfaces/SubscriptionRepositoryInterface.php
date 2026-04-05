<?php
namespace App\Repositories\Interfaces;

use App\Models\Subscription;

interface SubscriptionRepositoryInterface
{
    public function create(array $data);

    public function findByUuid($uuid);

    public function update(Subscription $subscription, array $data);

    public function getExpiredTrials();

    public function getExpiredGracePeriods();
}
