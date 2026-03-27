<?php
namespace App\Http\Controllers;

use App\Http\Requests\BorrowBookRequest;
use App\Models\BorrowBook;
use App\Models\Student;
use App\Models\Fine;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowBookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $query = BorrowBook::with('student');

        if ($search) {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('Name', 'like', "%{$search}%");
            });
        }

        $borrowBooks = $query->orderBy($sort, $direction)->paginate(10);

        return view('borrow_books.index', compact('borrowBooks', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $students = Student::all();
        return view('borrow_books.create', compact('students'));
    }

    public function store(BorrowBookRequest $request)
    {
        $data = $request->validated();
        $borrowBook = BorrowBook::create($data);

        // Kiểm tra và tạo tiền phạt nếu quá hạn
        $this->checkAndCreateFine($borrowBook);

        return redirect()->route('borrow_books.index')->with('success', 'Phiếu mượn đã được thêm.');
    }

    public function edit(BorrowBook $borrowBook)
    {
        $students = Student::all();
        return view('borrow_books.edit', compact('borrowBook', 'students'));
    }

    public function update(BorrowBookRequest $request, BorrowBook $borrowBook)
    {
        $data = $request->validated();
        $borrowBook->update($data);

        // Kiểm tra và tạo tiền phạt nếu quá hạn
        $this->checkAndCreateFine($borrowBook);

        return redirect()->route('borrow_books.index')->with('success', 'Phiếu mượn đã được cập nhật.');
    }

    public function destroy(BorrowBook $borrowBook)
    {
        $borrowBook->delete();
        return redirect()->route('borrow_books.index')->with('success', 'Phiếu mượn đã được xóa.');
    }

    public function deleteMany(Request $request)
    {
        $ids = $request->input('ids', []);
        BorrowBook::whereIn('id', $ids)->delete();
        return redirect()->route('borrow_books.index')->with('success', 'Các phiếu mượn đã được xóa.');
    }

    protected function checkAndCreateFine(BorrowBook $borrowBook)
    {
        if ($borrowBook->ReturnDate && !$borrowBook->IsReturned) {
            $returnDate = Carbon::parse($borrowBook->ReturnDate);
            if ($returnDate->isPast()) {
                $daysLate = $returnDate->diffInDays(Carbon::today());
                $amount = $daysLate * 5000; // 5000 VNĐ/ngày

                Fine::create([
                    'BorrowBook_id' => $borrowBook->id,
                    'Amount' => $amount,
                    'Reason' => "Trả sách muộn {$daysLate} ngày",
                    'IsPaid' => false,
                ]);
            }
        }
    }
}