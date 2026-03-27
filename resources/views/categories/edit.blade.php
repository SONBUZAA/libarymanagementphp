@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Sửa Thể loại</h1>
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="CategoryName" class="block text-sm font-medium text-gray-700">Tên Thể loại</label>
                <input type="text" name="CategoryName" id="CategoryName" value="{{ old('CategoryName', $category->CategoryName) }}" class="mt-1 block w-full border rounded p-2" required>
                @error('CategoryName')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Description" class="block text-sm font-medium text-gray-700">Mô tả</label>
                <textarea name="Description" id="Description" class="mt-1 block w-full border rounded p-2">{{ old('Description', $category->Description) }}</textarea>
                @error('Description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Cập nhật</button>
        </form>
    </div>
@endsection