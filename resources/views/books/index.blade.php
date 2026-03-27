@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Danh sách Sách</h1>
            <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Thêm Sách</a>
        </div>

        <form method="GET" class="mb-4">
            <div class="flex">
                <input type="text" name="search" value="{{ $search }}" placeholder="Tìm kiếm theo tên sách..." class="border p-2 rounded-l w-full">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r hover:bg-blue-700">Tìm</button>
            </div>
        </form>

        <form method="POST" action="{{ route('books.deleteMany') }}" id="delete-many-form">
            @csrf
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded mb-4 hover:bg-red-700" onclick="return confirm('Bạn có chắc muốn xóa các sách đã chọn?')">Xóa Nhiều</button>
            <div class="overflow-x-auto">
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2"><input type="checkbox" id="select-all"></th>
                            <th class="border p-2">
                                <a href="{{ route('books.index', ['sort' => 'id', 'direction' => $sort == 'id' && $direction == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}">ID</a>
                            </th>
                            <th class="border p-2">
                                <a href="{{ route('books.index', ['sort' => 'BookName', 'direction' => $sort == 'BookName' && $direction == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}">Tên Sách</a>
                            </th>
                            <th class="border p-2">Giá</th>
                            <th class="border p-2">Ảnh</th>
                            <th class="border p-2">Ngày phát hành</th>
                            <th class="border p-2">Số lượng</th>
                            <th class="border p-2">Tác giả</th>
                            <th class="border p-2">Nhà xuất bản</th>
                            <th class="border p-2">Thể loại</th>
                            <th class="border p-2">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td class="border p-2"><input type="checkbox" name="ids[]" value="{{ $book->id }}" class="select-item"></td>
                                <td class="border p-2">{{ $book->id }}</td>
                                <td class="border p-2">{{ $book->BookName }}</td>
                                <td class="border p-2">{{ number_format($book->Price, 2) }}</td>
                                <td class="border p-2">
                                    @if ($book->Image)
                                        <img src="{{ Storage::url($book->Image) }}" alt="Image" class="w-16 h-16 object-cover">
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="border p-2">{{ $book->ReleaseDate->format('d/m/Y') }}</td>
                                <td class="border p-2">{{ $book->Quantity }}</td>
                                <td class="border p-2">{{ $book->author ? $book->author->AuthorName : 'N/A' }}</td>
                                <td class="border p-2">{{ $book->publisher ? $book->publisher->PublisherName : 'N/A' }}</td>
                                <td class="border p-2">
                                    @if ($book->categories->isNotEmpty())
                                        {{ $book->categories->pluck('CategoryName')->implode(', ') }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="border p-2">
                                    <a href="{{ route('books.edit', $book) }}" class="text-blue-600 hover:underline">Sửa</a>
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline">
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
            {{ $books->appends(['search' => $search, 'sort' => $sort, 'direction' => $direction])->links() }}
        </div>
    </div>
@endsection