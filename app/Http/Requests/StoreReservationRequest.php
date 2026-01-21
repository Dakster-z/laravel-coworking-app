<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Reservation;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // We will handle authorization via Policies later
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $roomId = $this->input('room_id');
            $startsAt = $this->input('starts_at');
            $endsAt = $this->input('ends_at');

            if ($roomId && $startsAt && $endsAt) {
                $exists = Reservation::where('room_id', $roomId)
                    ->where('status', '!=', 'canceled')
                    ->where(function ($query) use ($startsAt, $endsAt) {
                         $query->where('starts_at', '<', $endsAt)
                               ->where('ends_at', '>', $startsAt);
                    })
                    ->exists();

                if ($exists) {
                    $validator->errors()->add('room_id', 'The room is already reserved for this time slot.');
                }
            }
        });
    }
}
