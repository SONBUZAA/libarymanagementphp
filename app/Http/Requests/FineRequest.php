<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'BorrowBook_id' => 'required|exists:borrow_books,id',
            'Amount' => 'required|numeric|min:0',
            'Reason' => 'nullable|string',
            'IsPaid' => 'boolean',
        ];
    }
}