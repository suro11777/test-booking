<?php

namespace App\Actions;

use App\Http\Controllers\Controller;
use App\Http\Requests\HuntingBookingRequest;
use App\Models\HuntingBooking;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class HuntingBookingAction extends Controller
{
    public function execute(HuntingBookingRequest $request): HuntingBooking
    {
        return DB::transaction(function () use ($request) {
            $exists = HuntingBooking::query()
                ->where('guide_id', $request->validated('guide_id'))
                ->whereDate('date', $request->validated('date'))
                ->exists();

            abort_if($exists, ResponseAlias::HTTP_UNPROCESSABLE_ENTITY, 'Гид уже забронирован на эту дату.');

            return HuntingBooking::query()->create($request->validated());
        });
    }
}
