@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Thêm Tiền phạt</h1>
        <form action="{{ route('fines.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="BorrowBook_id" class="block text-sm font-medium text-gray-700">Phiếu mượn</label>
                <select name="BorrowBook_id" id="BorrowBook_id" class="mt-1 block w-full border rounded p-2" required>
                    <option value="">Chọn phiếu mượn</option>
                    @foreach ($borrowBooks as $borrowBook)
                        <option value="{{ $borrowBook->id }}">{{ $borrowBook->student->Name }} (ID: {{ $borrowBook->id }})</option>
                    @endforeach
                </select>
                @error('BorrowBook_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Amount" class="block text-sm font-medium text-gray-700">Số tiền</label>
                <input type="number" name="Amount" id="Amount" step="0.01" class="mt-1 block w-full border rounded p-2" required>
                @error('Amount')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Reason" class="block text-sm font-medium text-gray-700">Lý do</label>
                <textarea name="Reason" id="Reason" class="mt-1 block w-full border rounded p-2"></textarea>
                @error('Reason')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="IsPaid" class="block text-sm font-medium text-gray-700">Trạng thái thanh toán</label>
                <input type="checkbox" name="IsPaid" id="IsPaid" value="1" class="mt-1">
                @error('IsPaid')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Lưu</button>
        </form>
    </div>
@endsection