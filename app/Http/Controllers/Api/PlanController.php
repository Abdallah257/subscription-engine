<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StorePlanRequest;
use App\Models\Plan;
use App\Traits\ApiResponseTrait;

class PlanController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $data = Plan::all();
        return $this->apiResponse($data, 'ok');
    }

    public function store(StorePlanRequest $request)
    {
        $plan = Plan::create($request->validated());

        return $this->apiResponse($plan, 'created successfully', 201);
    }
}
