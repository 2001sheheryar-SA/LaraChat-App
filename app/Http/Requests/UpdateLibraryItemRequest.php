<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLibraryItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'   => [ 'required', 'string', 'max:255'],
            'content' => [ 'nullable', 'string', 'max:20000'],
            'notes'   => [ 'nullable', 'string', 'max:2000'],
        ];
    }
}