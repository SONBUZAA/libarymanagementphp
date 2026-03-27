<?php
namespace App\Http\Controllers;

use App\Http\Requests\PublisherRequest;
use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $query = Publisher::query();

        if ($search) {
            $query->where('PublisherName', 'like', "%{$search}%");
        }

        $publishers = $query->orderBy($sort, $direction)->paginate(10);

        return view('publishers.index', compact('publishers', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('publishers.create');
    }

    public function store(PublisherRequest $request)
    {
        Publisher::create($request->validated());
        return redirect()->route('publishers.index')->with('success', 'Nhà xuất bản đã được thêm.');
    }

    public function edit(Publisher $publisher)
    {
        return view('publishers.edit', compact('publisher'));
    }

    public function update(PublisherRequest $request, Publisher $publisher)
    {
        $publisher->update($request->validated());
        return redirect()->route('publishers.index')->with('success', 'Nhà xuất bản đã được cập nhật.');
    }

    public function destroy(Publisher $publisher)
    {
        $publisher->delete();
        return redirect()->route('publishers.index')->with('success', 'Nhà xuất bản đã được xóa.');
    }

    public function deleteMany(Request $request)
    {
        $ids = $request->input('ids', []);
        Publisher::whereIn('id', $ids)->delete();
        return redirect()->route('publishers.index')->with('success', 'Các nhà xuất bản đã được xóa.');
    }
}