<?php

namespace App\Http\Controllers\Api;

use App\Actions\HuntingBookingAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\HuntingBookingRequest;
use App\Http\Resources\HuntingBookingResource;

class HuntingBookingController extends Controller
{
    public function __invoke(HuntingBookingRequest $request, HuntingBookingAction $action): HuntingBookingResource
    {
        return new HuntingBookingResource($action->execute($request));
    }
}
