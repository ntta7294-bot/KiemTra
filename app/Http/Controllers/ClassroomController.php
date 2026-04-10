<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    private function checkLogin()
    {
        if (! session()->has('user_id')) {
            return redirect('/login')->with('error', 'Vui lòng đăng nhập để sử dụng chức năng này.');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $classrooms = Classroom::orderBy('created_at', 'desc')->paginate(5);

        return view('classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        return view('classrooms.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'teacher' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        Classroom::create($request->only('name', 'teacher', 'description'));

        return redirect()->route('classrooms.index')->with('success', 'Thêm lớp học thành công.');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $classroom = Classroom::findOrFail($id);

        return view('classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $classroom = Classroom::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'teacher' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $classroom->update($request->only('name', 'teacher', 'description'));

        return redirect()->route('classrooms.index')->with('success', 'Cập nhật lớp học thành công.');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $classroom = Classroom::findOrFail($id);
        $classroom->delete();

        return redirect()->route('classrooms.index')->with('success', 'Xóa lớp học thành công.');
    }
}
