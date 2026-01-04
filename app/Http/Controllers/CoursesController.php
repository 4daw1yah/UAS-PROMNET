<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Courses;
use Illuminate\View\View;
class CoursesController extends Controller
{
    public function index()
    {
        $courses = Courses::all();
        return view ('courses.index')->with('courses', $courses);
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $input = $request->all();
        Courses::create($input);
        return redirect('courses')->with('flash_message', 'Courses Addedd!'); 
    }

    public function show(string $id)
    {
        $courses = courses::find($id);
        return view('courses.show')->with('courses', $courses);
    }

    public function edit(string $id)
    {
        $courses = courses::find($id);
        return view('courses.edit')->with('courses', $courses);
    }

    public function update(Request $request, string $id)
    {
        $courses = Courses::find($id);
        $input = $request->all();
        $courses->update($input);
        return redirect('courses')->with('flash_message', 'courses Updated!');  
    }

    public function destroy(string $id)
    {
        Courses::destroy($id);
        return redirect('courses')->with('flash_message', 'Courses deleted!'); 
    }
}
