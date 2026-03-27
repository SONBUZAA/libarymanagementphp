<?php
namespace App\Http\Controllers;

use App\Http\Requests\AuthorRequest;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $query = Author::query();

        if ($search) {
            $query->where('AuthorName', 'like', "%{$search}%");
        }

        $authors = $query->orderBy($sort, $direction)->paginate(10);

        return view('authors.index', compact('authors', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('authors.create');
    }

    public function store(AuthorRequest $request)
    {
        Author::create($request->validated());
        return redirect()->route('authors.index')->with('success', 'Tác giả đã được thêm.');
    }

    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    public function update(AuthorRequest $request, Author $author)
    {
        $author->update($request->validated());
        return redirect()->route('authors.index')->with('success', 'Tác giả đã được cập nhật.');
    }

    public function destroy(Author $author)
    {
        $author->delete();
        return redirect()->route('authors.index')->with('success', 'Tác giả đã được xóa.');
    }

    public function deleteMany(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return redirect()->route('authors.index')->with('error', 'Vui lòng chọn ít nhất một tác giả để xóa.');
        }
        \Log::info('DeleteMany payload: ',  $request->input('ids', []));
        Author::whereIn('id', $ids)->delete();
        return redirect()->route('authors.index')->with('success', 'Xóa các tác giả thành công.');
    }
}