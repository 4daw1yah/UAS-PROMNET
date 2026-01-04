<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Enrollment;
use Illuminate\View\View;

class EnrollmentsController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::all();
        return view('enrollments.index')->with('enrollments', $enrollments);
    }

    public function create()
    {
        return view('enrollments.create');
    }

    public function store(Request $request)
    {
        $input = $request->all();
        if (isset($input['fee'])) {
            $input['fee'] = str_replace(',', '', $input['fee']);
        }

        Enrollment::create($input);
        return redirect('enrollments')->with('flash_message', 'Enrollment Added!');
    }

    public function show(string $id)
    {
        $enrollment = Enrollment::find($id);
        return view('enrollments.show')->with('enrollment', $enrollment);
    }

    public function edit(string $id)
    {
        $enrollment = Enrollment::find($id);
        return view('enrollments.edit')->with('enrollment', $enrollment);
    }

    public function update(Request $request, string $id)
    {
        $enrollment = Enrollment::find($id);
        $input = $request->all();

        if (isset($input['fee'])) {
            $input['fee'] = str_replace(',', '', $input['fee']);
        }

        $enrollment->update($input);
        return redirect('enrollments')->with('flash_message', 'Enrollment Updated!');
    }

    public function destroy(string $id)
    {
        Enrollment::destroy($id);
        return redirect('enrollments')->with('flash_message', 'Enrollment Deleted!');
    }
}