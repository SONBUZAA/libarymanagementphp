<?php
namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $query = Student::query();

        if ($search) {
            $query->where('Name', 'like', "%{$search}%")
                  ->orWhere('Email', 'like', "%{$search}%");
        }

        $students = $query->orderBy($sort, $direction)->paginate(10);

        return view('students.index', compact('students', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(StudentRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('Image')) {
            $file = $request->file('Image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('images', $filename, 'public');
            $data['Image'] = $path;
        }

        Student::create($data);
        return redirect()->route('students.index')->with('success', 'Sinh viên đã được thêm.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(StudentRequest $request, Student $student)
    {
        $data = $request->validated();

        if ($request->hasFile('Image')) {
            if ($student->Image && Storage::disk('public')->exists($student->Image)) {
                Storage::disk('public')->delete($student->Image);
            }

            $file = $request->file('Image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('images', $filename, 'public');
            $data['Image'] = $path;
        }

        $student->update($data);
        return redirect()->route('students.index')->with('success', 'Sinh viên đã được cập nhật.');
    }

    public function destroy(Student $student)
    {
        if ($student->Image && Storage::disk('public')->exists($student->Image)) {
            Storage::disk('public')->delete($student->Image);
        }

        $student->delete();
        return redirect()->route('students.index')->with('success', 'Sinh viên đã được xóa.');
    }

    public function deleteMany(Request $request)
    {
        $ids = $request->input('ids', []);
        $students = Student::whereIn('id', $ids)->get();

        foreach ($students as $student) {
            if ($student->Image && Storage::disk('public')->exists($student->Image)) {
                Storage::disk('public')->delete($student->Image);
            }
            $student->delete();
        }

        return redirect()->route('students.index')->with('success', 'Các sinh viên đã được xóa.');
    }
}