<?php
namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $query = Book::with(['author', 'publisher', 'categories']);

        if ($search) {
            $query->where('BookName', 'like', "%{$search}%");
        }

        $books = $query->orderBy($sort, $direction)->paginate(10);

        return view('books.index', compact('books', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        return view('books.create', compact('authors', 'publishers', 'categories'));
    }

    public function store(BookRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('Image')) {
            $file = $request->file('Image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('images', $filename, 'public');
            $data['Image'] = $path;
        }

        $book = Book::create($data);

        if ($request->has('Category_ids')) {
            $book->categories()->sync($request->input('Category_ids'));
        }

        return redirect()->route('books.index')->with('success', 'Sách đã được thêm.');
    }

    public function edit(Book $book)
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        return view('books.edit', compact('book', 'authors', 'publishers', 'categories'));
    }

    public function update(BookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($request->hasFile('Image')) {
            if ($book->Image && Storage::disk('public')->exists($book->Image)) {
                Storage::disk('public')->delete($book->Image);
            }

            $file = $request->file('Image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('images', $filename, 'public');
            $data['Image'] = $path;
        }

        $book->update($data);

        if ($request->has('Category_ids')) {
            $book->categories()->sync($request->input('Category_ids'));
        } else {
            $book->categories()->sync([]);
        }

        return redirect()->route('books.index')->with('success', 'Sách đã được cập nhật.');
    }

    public function destroy(Book $book)
    {
        if ($book->Image && Storage::disk('public')->exists($book->Image)) {
            Storage::disk('public')->delete($book->Image);
        }

        $book->categories()->detach();
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Sách đã được xóa.');
    }

    public function deleteMany(Request $request)
    {
        $ids = $request->input('ids', []);
        $books = Book::whereIn('id', $ids)->get();

        foreach ($books as $book) {
            if ($book->Image && Storage::disk('public')->exists($book->Image)) {
                Storage::disk('public')->delete($book->Image);
            }
            $book->categories()->detach();
            $book->delete();
        }

        return redirect()->route('books.index')->with('success', 'Các sách đã được xóa.');
    }
}