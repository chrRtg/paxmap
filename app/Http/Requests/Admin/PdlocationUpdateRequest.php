<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PdlocationUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'map' => 'required',
            'lon' => 'required',
            'lat' => 'required',
            'user_id' => 'nullable', // It will overwritten by the below method
            'categorie_id' => 'nullable', // It will overwritten by the below method
            'description' => 'nullable',
        ];
    }

    // protected function prepareForValidation(): void
    // {
    //     //Log::debug('user id is: ' . auth()->user()->id);
    //     $this->merge([
    //         'user_id' => auth()->user()->id
    //     ]);
    // }
}
