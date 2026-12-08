<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLibraryItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            
            // 'message_id' => [
            //     'nullable', 'integer', 'exists:messages,id',
            //     Rule::unique('library_items', 'message_id')->where('user_id', $this->user()->id),
            // ],
            // ...or add a manual entry
            'title'   => ['nullable', 'string', 'max:255'],
            'type'    => ['nullable', Rule::in(['text','file'])],
            'content' => ['nullable', 'nullable', 'string', 'max:20000'],
            'attachment' => [
                'file',
                'max:10240',
                'mimetypes:image/jpeg,image/png,image/gif,image/webp,application/pdf,text/plain,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/zip,audio/mpeg,audio/mp4,audio/x-m4a,audio/aac,audio/wav,audio/x-wav,audio/ogg,audio/webm,video/webm',
            ],
            'notes'   => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            //'message_id.unique' => 'This message is already saved in your library.'
             'image.max' => 'The attachment may not be larger than 10 MB.',
             'type.in'       => 'The selected type is invalid. Allowed values are: text,  or file.',
            ];
    }
}