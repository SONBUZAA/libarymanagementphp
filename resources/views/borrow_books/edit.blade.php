@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Sửa Phiếu mượn</h1>
        <form action="{{ route('borrow_books.update', $borrowBook) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="Student_id" class="block text-sm font-medium text-gray-700">Sinh viên</label>
                <select name="Student_id" id="Student_id" class="mt-1 block w-full border rounded p-2" required>
                    <option value="">Chọn sinh viên</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" {{ old('Student_id', $borrowBook->Student_id) == $student->id ? 'selected' : '' }}>{{ $student->Name }}</option>
                    @endforeach
                </select>
                @error('Student_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="BorrowDate" class="block text-sm font-medium text-gray-700">Ngày mượn</label>
                <input type="date" name="BorrowDate" id="BorrowDate" value="{{ old('BorrowDate', $borrowBook->BorrowDate->format('Y-m-d')) }}" class="mt-1 block w-full border rounded p-2" required>
                @error('BorrowDate')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="ReturnDate" class="block text-sm font-medium text-gray-700">Ngày trả</label>
                <input type="date" name="ReturnDate" id="ReturnDate" value="{{ old('ReturnDate', $borrowBook->ReturnDate ? $borrowBook->ReturnDate->format('Y-m-d') : '') }}" class="mt-1 block w-full border rounded p-2">
                @error('ReturnDate')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="IsReturned" class="block text-sm font-medium text-gray-700">Trạng thái trả</label>
                <input type="checkbox" name="IsReturned" id="IsReturned" value="1" {{ old('IsReturned', $borrowBook->IsReturned) ? 'checked' : '' }} class="mt-1">
                @error('IsReturned')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Cập nhật</button>
        </form>
    </div>
@endsection