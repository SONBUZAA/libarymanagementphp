<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'BookName' => 'required|string|max:255',
            'Price' => 'required|numeric|min:0',
            'Image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ReleaseDate' => 'required|date',
            'Quantity' => 'required|integer|min:0',
            'Publisher_id' => 'nullable|exists:publishers,id',
            'Author_id' => 'nullable|exists:authors,id',
            'Category_ids' => 'nullable|array',
            'Category_ids.*' => 'exists:categories,id',
        ];
    }
}