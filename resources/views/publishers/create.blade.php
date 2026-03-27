@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Thêm Nhà xuất bản</h1>
        <form action="{{ route('publishers.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="PublisherName" class="block text-sm font-medium text-gray-700">Tên Nhà xuất bản</label>
                <input type="text" name="PublisherName" id="PublisherName" class="mt-1 block w-full border rounded p-2" required>
                @error('PublisherName')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Description" class="block text-sm font-medium text-gray-700">Mô tả</label>
                <textarea name="Description" id="Description" class="mt-1 block w-full border rounded p-2"></textarea>
                @error('Description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Lưu</button>
        </form>
    </div>
@endsection