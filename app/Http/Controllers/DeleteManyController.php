<?php
namespace App\Http\Controllers;

use App\Http\Requests\AuthorRequest;
use App\Models\Author;
use Illuminate\Http\Request;

class DeleteManyController extends Controller
{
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