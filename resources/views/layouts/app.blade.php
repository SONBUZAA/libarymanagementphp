<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Library Management') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-white text-lg font-bold">Library Management</a>
            <div class="space-x-4">
                <a href="{{ route('authors.index') }}" class="text-white hover:text-gray-200">Authors</a>
                <a href="{{ route('publishers.index') }}" class="text-white hover:text-gray-200">Publishers</a>
                <a href="{{ route('categories.index') }}" class="text-white hover:text-gray-200">Categories</a>
                <a href="{{ route('students.index') }}" class="text-white hover:text-gray-200">Students</a>
                <a href="{{ route('books.index') }}" class="text-white hover:text-gray-200">Books</a>
                <a href="{{ route('borrow_books.index') }}" class="text-white hover:text-gray-200">Borrow Books</a>
                <a href="{{ route('borrow_details.index') }}" class="text-white hover:text-gray-200">Borrow Details</a>
                <a href="{{ route('fines.index') }}" class="text-white hover:text-gray-200">Fines</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-6">
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
</body>
</html>