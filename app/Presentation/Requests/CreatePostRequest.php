<?php

namespace App\Presentation\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'caption' => ['nullable', 'string', 'max:2200'],
            'image' => ['required', 'image', 'max:10240'], // 10MB max
            'visibility' => ['sometimes', 'in:public,private,followers'],
        ];
    }
}
