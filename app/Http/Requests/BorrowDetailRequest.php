<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BorrowDetailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'BorrowBook_id' => 'required|exists:borrow_books,id',
            'Book_id' => 'required|exists:books,id',
            'Quantity' => 'required|integer|min:1',
        ];
    }
}