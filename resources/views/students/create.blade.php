@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Thêm Sinh viên</h1>
        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label for="Name" class="block text-sm font-medium text-gray-700">Tên</label>
                <input type="text" name="Name" id="Name" class="mt-1 block w-full border rounded p-2" required>
                @error('Name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="BirthDay" class="block text-sm font-medium text-gray-700">Ngày sinh</label>
                <input type="date" name="BirthDay" id="BirthDay" class="mt-1 block w-full border rounded p-2" required>
                @error('BirthDay')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Address" class="block text-sm font-medium text-gray-700">Địa chỉ</label>
                <input type="text" name="Address" id="Address" class="mt-1 block w-full border rounded p-2" required>
                @error('Address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="Email" id="Email" class="mt-1 block w-full border rounded p-2" required>
                @error('Email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Phone" class="block text-sm font-medium text-gray-700">Số điện thoại</label>
                <input type="text" name="Phone" id="Phone" class="mt-1 block w-full border rounded p-2" required>
                @error('Phone')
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
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Lưu</button>
        </form>
    </div>
@endsection