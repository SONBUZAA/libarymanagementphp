<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Thư viện</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-blue-600 text-white p-4 shadow-md">
            <div class="container mx-auto flex justify-between items-center">
                <h1 class="text-2xl font-bold">Hệ thống Quản lý Thư viện</h1>
                <nav>
                    <a href="{{ route('authors.index') }}" class="px-4 hover:underline">Tác giả</a>
                    <a href="{{ route('publishers.index') }}" class="px-4 hover:underline">Nhà xuất bản</a>
                    <a href="{{ route('categories.index') }}" class="px-4 hover:underline">Thể loại</a>
                    <a href="{{ route('students.index') }}" class="px-4 hover:underline">Sinh viên</a>
                    <a href="{{ route('books.index') }}" class="px-4 hover:underline">Sách</a>
                    <a href="{{ route('borrow_books.index') }}" class="px-4 hover:underline">Phiếu mượn</a>
                    <a href="{{ route('borrow_details.index') }}" class="px-4 hover:underline">Chi tiết mượn</a>
                    <a href="{{ route('fines.index') }}" class="px-4 hover:underline">Tiền phạt</a>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow container mx-auto p-6">
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <h2 class="text-3xl font-bold mb-4">Chào mừng đến với Hệ thống Quản lý Thư viện</h2>
                <p class="text-lg mb-6">Quản lý sách, sinh viên, phiếu mượn, và tiền phạt một cách dễ dàng và hiệu quả.</p>
                <a href="{{ route('books.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">Xem Danh sách Sách</a>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white p-4">
            <div class="container mx-auto text-center">
                <p>&copy; {{ date('Y') }} Hệ thống Quản lý Thư viện. All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>