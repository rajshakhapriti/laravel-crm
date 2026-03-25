<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MergeContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'primary_contact_id' => ['required', 'integer'],
            'secondary_contact_id' => ['required', 'integer', 'different:primary_contact_id'],
        ];
    }
}
