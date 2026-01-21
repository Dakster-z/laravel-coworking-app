<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:rooms,name'],
            'capacity' => ['required', 'integer', 'min:1'],
            'photo_url' => ['nullable', 'url'],
            'description' => ['nullable', 'string'],
            'equipments' => ['array'],
            'equipments.*' => ['integer', 'exists:equipments,id'],
        ];
    }
}
