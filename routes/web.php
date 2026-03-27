<?php
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowBookController;
use App\Http\Controllers\BorrowDetailController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\DeleteManyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Các route cho Authors
Route::resource('authors', AuthorController::class);
// Đảm bảo route này được định nghĩa sau resource route
//Route::post('/authors/delete-many', [AuthorController::class, 'deleteMany'])->name('authors.deleteMany');
Route::delete('/delete-many', [DeleteManyController::class, 'deleteMany'])->name('deleteMany');
Route::delete('/publishers/delete-many', [PublisherController::class, 'deleteMany'])->name('publishers.deleteMany');

Route::resource('publishers', PublisherController::class);

Route::resource('categories', CategoryController::class);
Route::post('/categories/delete-many', [CategoryController::class, 'deleteMany'])->name('categories.deleteMany');

Route::resource('students', StudentController::class);
Route::post('/students/delete-many', [StudentController::class, 'deleteMany'])->name('students.deleteMany');

Route::resource('books', BookController::class);
Route::post('/books/delete-many', [BookController::class, 'deleteMany'])->name('books.deleteMany');

Route::resource('borrow_books', BorrowBookController::class);
Route::post('/borrow_books/delete-many', [BorrowBookController::class, 'deleteMany'])->name('borrow_books.deleteMany');

Route::resource('borrow_details', BorrowDetailController::class);
Route::post('/borrow_details/delete-many', [BorrowDetailController::class, 'deleteMany'])->name('borrow_details.deleteMany');

Route::resource('fines', FineController::class);
Route::post('/fines/delete-many', [FineController::class, 'deleteMany'])->name('fines.deleteMany');