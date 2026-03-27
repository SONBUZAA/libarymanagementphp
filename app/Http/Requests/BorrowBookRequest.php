<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BorrowBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Student_id' => 'required|exists:students,id',
            'BorrowDate' => 'required|date',
            'ReturnDate' => 'nullable|date|after_or_equal:BorrowDate',
            'IsReturned' => 'boolean',
        ];
    }
}