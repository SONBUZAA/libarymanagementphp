@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Sửa Chi tiết mượn</h1>
        <form action="{{ route('borrow_details.update', $borrowDetail) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="BorrowBook_id" class="block text-sm font-medium text-gray-700">Phiếu mượn</label>
                <select name="BorrowBook_id" id="BorrowBook_id" class="mt-1 block w-full border rounded p-2" required>
                    <option value="">Chọn phiếu mượn</option>
                    @foreach ($borrowBooks as $borrowBook)
                        <option value="{{ $borrowBook->id }}" {{ old('BorrowBook_id', $borrowDetail->BorrowBook_id) == $borrowBook->id ? 'selected' : '' }}>{{ $borrowBook->student->Name }} (ID: {{ $borrowBook->id }})</option>
                    @endforeach
                </select>
                @error('BorrowBook_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Book_id" class="block text-sm font-medium text-gray-700">Sách</label>
                <select name="Book_id" id="Book_id" class="mt-1 block w-full border rounded p-2" required>
                    <option value="">Chọn sách</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" {{ old('Book_id', $borrowDetail->Book_id) == $book->id ? 'selected' : '' }}>{{ $book->BookName }} (Còn: {{ $book->Quantity }})</option>
                    @endforeach
                </select>
                @error('Book_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Quantity" class="block text-sm font-medium text-gray-700">Số lượng</label>
                <input type="number" name="Quantity" id="Quantity" value="{{ old('Quantity', $borrowDetail->Quantity) }}" class="mt-1 block w-full border rounded p-2" required>
                @error('Quantity')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Cập nhật</button>
        </form>
    </div>
@endsection