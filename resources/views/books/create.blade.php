@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Thêm Sách</h1>
        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label for="BookName" class="block text-sm font-medium text-gray-700">Tên Sách</label>
                <input type="text" name="BookName" id="BookName" class="mt-1 block w-full border rounded p-2" required>
                @error('BookName')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Price" class="block text-sm font-medium text-gray-700">Giá</label>
                <input type="number" name="Price" id="Price" step="0.01" class="mt-1 block w-full border rounded p-2" required>
                @error('Price')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Image" class="block text-sm font-medium text-gray-700">Ảnh</label>
                <input type="file" name="Image" id="Image" class="mt-1 block w-full border rounded p-2">
                @error('Image')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="ReleaseDate" class="block text-sm font-medium text-gray-700">Ngày phát hành</label>
                <input type="date" name="ReleaseDate" id="ReleaseDate" class="mt-1 block w-full border rounded p-2" required>
                @error('ReleaseDate')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Quantity" class="block text-sm font-medium text-gray-700">Số lượng</label>
                <input type="number" name="Quantity" id="Quantity" class="mt-1 block w-full border rounded p-2" required>
                @error('Quantity')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Author_id" class="block text-sm font-medium text-gray-700">Tác giả</label>
                <select name="Author_id" id="Author_id" class="mt-1 block w-full border rounded p-2">
                    <option value="">Chọn tác giả</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}">{{ $author->AuthorName }}</option>
                    @endforeach
                </select>
                @error('Author_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Publisher_id" class="block text-sm font-medium text-gray-700">Nhà xuất bản</label>
                <select name="Publisher_id" id="Publisher_id" class="mt-1 block w-full border rounded p-2">
                    <option value="">Chọn nhà xuất bản</option>
                    @foreach ($publishers as $publisher)
                        <option value="{{ $publisher->id }}">{{ $publisher->PublisherName }}</option>
                    @endforeach
                </select>
                @error('Publisher_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Category_ids" class="block text-sm font-medium text-gray-700">Thể loại</label>
                <select name="Category_ids[]" id="Category_ids" multiple class="mt-1 block w-full border rounded p-2" data-placeholder="Chọn thể loại">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->CategoryName }}</option>
                    @endforeach
                </select>
                @error('Category_ids')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Lưu</button>
        </form>
    </div>
@endsection