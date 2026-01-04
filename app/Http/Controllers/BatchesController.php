<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use App\Models\Batches;
use App\Models\Courses;
use Illuminate\View\View;

class BatchesController extends Controller
{
    public function index(): View
    {
        $batches = Batches::all();
        return view('batches.index') ->with('batches', $batches);
    }

    public function create(): View
    {
    $courses = Courses::pluck('name','id');
    return view('batches.create', compact('courses'));
    }

    public function store(Request $request): RedirectResponse
    {
    $input = $request->all();
    Batches::create($input);
    return redirect('batches')->with('flash_message', 'Batches Addedd!');
    }
    
    public function show(string $id): View
{
    $batches = Batches::find($id);
    return view('batches.show')->with('batches', $batches);
}

    public function edit(string $id): View
    {
    $batches = Batches::find($id);
    $courses = Courses::pluck('name','id');
    return view('batches.edit', compact('batches', 'courses'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
    $batches = Batches::find($id);
    $input = $request->all();
    $batches->update($input);
    return redirect('batches')->with('flash_message', 'batches Updated!');
    }

    public function destroy(string $id): RedirectResponse
    {
    Batches::destroy($id);
    return redirect('batches')->with('flash_message', 'Batches deleted!');
    }
}
