@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Danh sách Phiếu mượn</h1>
            <a href="{{ route('borrow_books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Thêm Phiếu mượn</a>
        </div>

        <form method="GET" class="mb-4">
            <div class="flex">
                <input type="text" name="search" value="{{ $search }}" placeholder="Tìm kiếm theo tên sinh viên..." class="border p-2 rounded-l w-full">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r hover:bg-blue-700">Tìm</button>
            </div>
        </form>

        <form method="POST" action="{{ route('borrow_books.deleteMany') }}" id="delete-many-form">
            @csrf
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded mb-4 hover:bg-blue-700" onclick="return confirm('Bạn có chắc muốn xóa các phiếu mượn đã chọn?')">Xóa Nhiều</button>
            <div class="overflow-x-auto">
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2"><input type="checkbox" id="select-all"></th>
                            <th class="border p-2">
                                <a href="{{ route('borrow_books.index', ['sort' => 'id', 'direction' => $sort == 'id' && $direction == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}">ID</a>
                            </th>
                            <th class="border p-2">Sinh viên</th>
                            <th class="border p-2">Ngày mượn</th>
                            <th class="border p-2">Ngày trả</th>
                            <th class="border p-2">Trạng thái</th>
                            <th class="border p-2">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($borrowBooks as $borrowBook)
                            <tr>
                                <td class="border p-2"><input type="checkbox" name="ids[]" value="{{ $borrowBook->id }}" class="select-item"></td>
                                <td class="border p-2">{{ $borrowBook->id }}</td>
                                <td class="border p-2">{{ $borrowBook->student->Name }}</td>
                                <td class="border p-2">{{ $borrowBook->BorrowDate->format('d/m/Y') }}</td>
                                <td class="border p-2">{{ $borrowBook->ReturnDate ? $borrowBook->ReturnDate->format('d/m/Y') : 'N/A' }}</td>
                                <td class="border p-2">{{ $borrowBook->IsReturned ? 'Đã trả' : 'Chưa trả' }}</td>
                                <td class="border p-2">
                                    <a href="{{ route('borrow_books.edit', $borrowBook) }}" class="text-blue-600 hover:underline">Sửa</a>
                                    <form action="{{ route('borrow_books.destroy', $borrowBook) }}" method="POST" class="inline">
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
            {{ $borrowBooks->appends(['search' => $search, 'sort' => $sort, 'direction' => $direction])->links() }}
        </div>
    </div>
@endsection