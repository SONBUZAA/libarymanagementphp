<?php
namespace App\Http\Controllers;

use App\Http\Requests\FineRequest;
use App\Models\Fine;
use App\Models\BorrowBook;
use Illuminate\Http\Request;

class FineController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $query = Fine::with('borrowBook.student');

        if ($search) {
            $query->whereHas('borrowBook.student', function ($q) use ($search) {
                $q->where('Name', 'like', "%{$search}%");
            });
        }

        $fines = $query->orderBy($sort, $direction)->paginate(10);

        return view('fines.index', compact('fines', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $borrowBooks = BorrowBook::all();
        return view('fines.create', compact('borrowBooks'));
    }

    public function store(FineRequest $request)
    {
        Fine::create($request->validated());
        return redirect()->route('fines.index')->with('success', 'Tiền phạt đã được thêm.');
    }

    public function edit(Fine $fine)
    {
        $borrowBooks = BorrowBook::all();
        return view('fines.edit', compact('fine', 'borrowBooks'));
    }

    public function update(FineRequest $request, Fine $fine)
    {
        $fine->update($request->validated());
        return redirect()->route('fines.index')->with('success', 'Tiền phạt đã được cập nhật.');
    }

    public function destroy(Fine $fine)
    {
        $fine->delete();
        return redirect()->route('fines.index')->with('success', 'Tiền phạt đã được xóa.');
    }

    public function deleteMany(Request $request)
    {
        $ids = $request->input('ids', []);
        Fine::whereIn('id', $ids)->delete();
        return redirect()->route('fines.index')->with('success', 'Các tiền phạt đã được xóa.');
    }
}