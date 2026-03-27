<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublisherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'PublisherName' => 'required|string|max:255',
            'Description' => 'nullable|string',
        ];
    }
}