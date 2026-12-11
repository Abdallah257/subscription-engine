<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PaymentRequest;
use App\Http\Requests\Api\SubscribeRequest;
use App\Models\Plan;
use App\Models\User;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;
use App\Services\SubscriptionService;
use App\Traits\ApiResponseTrait;

class SubscriptionController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private SubscriptionService $service,
        private SubscriptionRepositoryInterface $subscriptionRepo
    ) {
    }

    // Subscribe user to a plan
    public function subscribe(SubscribeRequest $request)
    {
        $data = $request->validated();

        $plan = Plan::find($data['plan_id']);
        if (! $plan) {
            return $this->notFoundResponse('Plan not found');
        }

        $user = User::find($data['user_id']);
        if (! $user) {
            return $this->notFoundResponse('User not found');
        }

        $subscription = $this->service->subscribe($user, $plan);

        return $this->apiResponse($subscription, 'Subscribed successfully');
    }

    public function pay(PaymentRequest $request)
    {
        $data = $request->validated();

        $subscription = $this->subscriptionRepo->findByUuid($data['uuid']);
        if (! $subscription) {
            return $this->notFoundResponse('Subscription not found');
        }

        if ($subscription->user_id !== $request->user()->id) {
            return $this->apiResponseError(null, 'Unauthorized access to subscription', 403);
        }

        if ($data['success']) {
            $this->service->handlePaymentSuccess($subscription);

            return $this->apiResponse($subscription->fresh(), 'Payment succeeded');
        }

        $this->service->handlePaymentFailure($subscription);

        return $this->apiResponse($subscription->fresh(), 'Payment failed; subscription moved to grace period');
    }
}
