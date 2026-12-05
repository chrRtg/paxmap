<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PdlocationStoreRequest extends FormRequest
{
    /** Length of the description column. */
    public const DESCRIPTION_MAX = 255;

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
            'lon' => ['required', 'numeric'],
            'lat' => ['required', 'numeric'],
            'categorie_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('enabled', 1)],
            'map_id' => ['required', 'integer', 'exists:maps,id'],
            'pdserver_id' => ['nullable', 'integer', 'exists:pdservers,id'],
            'description' => ['nullable', 'string', 'max:' . self::DESCRIPTION_MAX],
            'clan_id' => ['nullable', 'integer', 'min:0'], // Discord guild ID, stored with the discovery
        ];
    }
}
