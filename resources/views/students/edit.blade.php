@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Sửa Sinh viên</h1>
        <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="Name" class="block text-sm font-medium text-gray-700">Tên</label>
                <input type="text" name="Name" id="Name" value="{{ old('Name', $student->Name) }}" class="mt-1 block w-full border rounded p-2" required>
                @error('Name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="BirthDay" class="block text-sm font-medium text-gray-700">Ngày sinh</label>
                <input type="date" name="BirthDay" id="BirthDay" value="{{ old('BirthDay', $student->BirthDay->format('Y-m-d')) }}" class="mt-1 block w-full border rounded p-2" required>
                @error('BirthDay')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Address" class="block text-sm font-medium text-gray-700">Địa chỉ</label>
                <input type="text" name="Address" id="Address" value="{{ old('Address', $student->Address) }}" class="mt-1 block w-full border rounded p-2" required>
                @error('Address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="Email" id="Email" value="{{ old('Email', $student->Email) }}" class="mt-1 block w-full border rounded p-2" required>
                @error('Email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Phone" class="block text-sm font-medium text-gray-700">Số điện thoại</label>
                <input type="text" name="Phone" id="Phone" value="{{ old('Phone', $student->Phone) }}" class="mt-1 block w-full border rounded p-2" required>
                @error('Phone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="Image" class="block text-sm font-medium text-gray-700">Ảnh</label>
                @if ($student->Image)
                    <img src="{{ Storage::url($student->Image) }}" alt="Current Image" class="w-32 h-32 object-cover mb-2">
                @endif
                <input type="file" name="Image" id="Image" class="mt-1 block w-full border rounded p-2">
                @error('Image')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Cập nhật</button>
        </form>
    </div>
@endsection