<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mark;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    public function index()
    {
        $marks = Mark::with(['student', 'subject', 'class'])->paginate(15);
        return view('admin.marks.index', compact('marks'));
    }

    public function create()
    {
        return view('admin.marks.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.marks.index')
            ->with('success', 'Mark created successfully!');
    }

    public function show(Mark $mark)
    {
        return view('admin.marks.show', compact('mark'));
    }

    public function edit(Mark $mark)
    {
        return view('admin.marks.edit', compact('mark'));
    }

    public function update(Request $request, Mark $mark)
    {
        return redirect()->route('admin.marks.index')
            ->with('success', 'Mark updated successfully!');
    }

    public function destroy(Mark $mark)
    {
        $mark->delete();
        return redirect()->route('admin.marks.index')
            ->with('success', 'Mark deleted successfully!');
    }
}
