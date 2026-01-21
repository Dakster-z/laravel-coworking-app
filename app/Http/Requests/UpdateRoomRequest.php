<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routeRoom = $this->route('room');
        $id = is_object($routeRoom) ? $routeRoom->id : $routeRoom;
        return [
            'name' => ['required', 'string', 'max:255', 'unique:rooms,name,' . $id],
            'capacity' => ['required', 'integer', 'min:1'],
            'photo_url' => ['nullable', 'url'],
            'description' => ['nullable', 'string'],
            'equipments' => ['array'],
            'equipments.*' => ['integer', 'exists:equipments,id'],
        ];
    }
}
