<?php
namespace App\Http\Controllers;

use App\Http\Requests\BorrowDetailRequest;
use App\Models\BorrowDetail;
use App\Models\BorrowBook;
use App\Models\Book;
use Illuminate\Http\Request;

class BorrowDetailController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $query = BorrowDetail::with(['borrowBook', 'book']);

        if ($search) {
            $query->whereHas('book', function ($q) use ($search) {
                $q->where('BookName', 'like', "%{$search}%");
            });
        }

        $borrowDetails = $query->orderBy($sort, $direction)->paginate(10);

        return view('borrow_details.index', compact('borrowDetails', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $borrowBooks = BorrowBook::all();
        $books = Book::all();
        return view('borrow_details.create', compact('borrowBooks', 'books'));
    }

    public function store(BorrowDetailRequest $request)
    {
        $data = $request->validated();
        $book = Book::find($data['Book_id']);

        if ($book->Quantity < $data['Quantity']) {
            return back()->withErrors(['Quantity' => 'Số lượng sách không đủ.']);
        }

        $book->decrement('Quantity', $data['Quantity']);
        BorrowDetail::create($data);

        return redirect()->route('borrow_details.index')->with('success', 'Chi tiết mượn đã được thêm.');
    }

    public function edit(BorrowDetail $borrowDetail)
    {
        $borrowBooks = BorrowBook::all();
        $books = Book::all();
        return view('borrow_details.edit', compact('borrowDetail', 'borrowBooks', 'books'));
    }

    public function update(BorrowDetailRequest $request, BorrowDetail $borrowDetail)
    {
        $data = $request->validated();
        $book = Book::find($data['Book_id']);
        $oldQuantity = $borrowDetail->Quantity;

        if ($book->Quantity + $oldQuantity < $data['Quantity']) {
            return back()->withErrors(['Quantity' => 'Số lượng sách không đủ.']);
        }

        $book->increment('Quantity', $oldQuantity);
        $book->decrement('Quantity', $data['Quantity']);
        $borrowDetail->update($data);

        return redirect()->route('borrow_details.index')->with('success', `Chi tiết mượn đã được cập nhật.`);
    }

    public function destroy(BorrowDetail $borrowDetail)
    {
        $book = $borrowDetail->book;
        $book->increment('Quantity', $borrowDetail->Quantity);
        $borrowDetail->delete();
        return redirect()->route('borrow_details.index')->with('success', 'Chi tiết mượn đã được xóa.');
    }

    public function deleteMany(Request $request)
    {
        $ids = $request->input('ids', []);
        $borrowDetails = BorrowDetail::whereIn('id', $ids)->get();

        foreach ($borrowDetails as $detail) {
            $book = $detail->book;
            $book->increment('Quantity', $detail->Quantity);
            $detail->delete();
        }

        return redirect()->route('borrow_details.index')->with('success', 'Các chi tiết mượn đã được xóa.');
    }
}