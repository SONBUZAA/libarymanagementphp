@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Danh sách Sinh viên</h1>
            <a href="{{ route('students.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Thêm Sinh viên</a>
        </div>

        <form method="GET" class="mb-4">
            <div class="flex">
                <input type="text" name="search" value="{{ $search }}" placeholder="Tìm kiếm theo tên hoặc email..." class="border p-2 rounded-l w-full">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r hover:bg-blue-700">Tìm</button>
            </div>
        </form>

        <form method="POST" action="{{ route('students.deleteMany') }}" id="delete-many-form">
            @csrf
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded mb-4 hover:bg-red-700" onclick="return confirm('Bạn có chắc muốn xóa các sinh viên đã chọn?')">Xóa Nhiều</button>
            <div class="overflow-x-auto">
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2"><input type="checkbox" id="select-all"></th>
                            <th class="border p-2">
                                <a href="{{ route('students.index', ['sort' => 'id', 'direction' => $sort == 'id' && $direction == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}">ID</a>
                            </th>
                            <th class="border p-2">
                                <a href="{{ route('students.index', ['sort' => 'Name', 'direction' => $sort == 'Name' && $direction == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}">Tên</a>
                            </th>
                            <th class="border p-2">Ngày sinh</th>
                            <th class="border p-2">Địa chỉ</th>
                            <th class="border p-2">Email</th>
                            <th class="border p-2">Số điện thoại</th>
                            <th class="border p-2">Ảnh</th>
                            <th class="border p-2">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td class="border p-2"><input type="checkbox" name="ids[]" value="{{ $student->id }}" class="select-item"></td>
                                <td class="border p-2">{{ $student->id }}</td>
                                <td class="border p-2">{{ $student->Name }}</td>
                                <td class="border p-2">{{ $student->BirthDay->format('d/m/Y') }}</td>
                                <td class="border p-2">{{ $student->Address }}</td>
                                <td class="border p-2">{{ $student->Email }}</td>
                                <td class="border p-2">{{ $student->Phone }}</td>
                                <td class="border p-2">
                                    @if ($student->Image)
                                        <img src="{{ Storage::url($student->Image) }}" alt="Image" class="w-16 h-16 object-cover">
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="border p-2">
                                    <a href="{{ route('students.edit', $student) }}" class="text-blue-600 hover:underline">Sửa</a>
                                    <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline ml-2" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>

        <div class="mt-4">
            {{ $students->appends(['search' => $search, 'sort' => $sort, 'direction' => $direction])->links() }}
        </div>
    </div>
@endsection