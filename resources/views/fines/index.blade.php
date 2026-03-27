@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Danh sách Tiền phạt</h1>
            <a href="{{ route('fines.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Thêm Tiền phạt</a>
        </div>

        <form method="GET" class="mb-4">
            <div class="flex">
                <input type="text" name="search" value="{{ $search }}" placeholder="Tìm kiếm theo tên sinh viên..." class="border p-2 rounded-l w-full">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r hover:bg-blue-700">Tìm</button>
            </div>
        </form>

        <form method="POST" action="{{ route('fines.deleteMany') }}" id="delete-many-form">
            @csrf
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded mb-4 hover:bg-red-700" onclick="return confirm('Bạn có chắc muốn xóa các tiền phạt đã chọn?')">Xóa Nhiều</button>
            <div class="overflow-x-auto">
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2"><input type="checkbox" id="select-all"></th>
                            <th class="border p-2">
                                <a href="{{ route('fines.index', ['sort' => 'id', 'direction' => $sort == 'id' && $direction == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}">ID</a>
                            </th>
                            <th class="border p-2">Phiếu mượn</th>
                            <th class="border p-2">Số tiền</th>
                            <th class="border p-2">Lý do</th>
                            <th class="border p-2">Trạng thái</th>
                            <th class="border p-2">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($fines as $fine)
                            <tr>
                                <td class="border p-2"><input type="checkbox" name="ids[]" value="{{ $fine->id }}" class="select-item"></td>
                                <td class="border p-2">{{ $fine->id }}</td>
                                <td class="border p-2">{{ $fine->borrowBook->student->Name }} (ID: {{ $fine->BorrowBook_id }})</td>
                                <td class="border p-2">{{ number_format($fine->Amount, 2) }}</td>
                                <td class="border p-2">{{ $fine->Reason ?? 'N/A' }}</td>
                                <td class="border p-2">{{ $fine->IsPaid ? 'Đã thanh toán' : 'Chưa thanh toán' }}</td>
                                <td class="border p-2">
                                    <a href="{{ route('fines.edit', $fine) }}" class="text-blue-600 hover:underline">Sửa</a>
                                    <form action="{{ route('fines.destroy', $fine) }}" method="POST" class="inline">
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
            {{ $fines->appends(['search' => $search, 'sort' => $sort, 'direction' => $direction])->links() }}
        </div>
    </div>
@endsection