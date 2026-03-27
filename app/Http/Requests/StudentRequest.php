<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Name' => 'required|string|max:255',
            'BirthDay' => 'required|date',
            'Address' => 'required|string|max:255',
            'Email' => 'required|email|max:255|unique:students,Email,' . $this->student?->id,
            'Phone' => 'required|string|max:255',
            'Image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}