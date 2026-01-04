<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Enrollment; 

class PaymentController extends Controller
{

    public function index()
    {
        $payments = Payment::with('enrollment')->get();
        return view('payments.index')->with('payments', $payments);
    }

        public function create()
        {
            $enrollments = Enrollment::all(); 
            return view('payments.create', compact('enrollments'));
        }

    public function store(Request $request) {
        $input = $request->all();

    $enrollment = Enrollment::find($request->enrollment_id); 

    if ($request->amount != $enrollment->fee) {
        return redirect()->back()
            ->with('error', 'Nominal harus tepat Rp ' . $enrollment->fee)
            ->withInput();
    }

    Payment::create($input);
    return redirect('payments')->with('flash_message', 'Pembayaran Berhasil & Lunas!');
}

    public function show(string $id)
    {
        $payments = Payment::with('enrollment')->find($id); 
        return view('payments.show')->with('payments', $payments);
    }

    public function edit(string $id)
    {
        $payments = Payment::find($id);
        
        $enrollments = Enrollment::all(); 
        
        return view('payments.edit', compact('payments', 'enrollments'));
    }

    public function update(Request $request, string $id)
    {
        $payments = Payment::find($id);
        $input = $request->all();
        
        if(isset($input['amount'])) {
            $input['amount'] = str_replace(['.', ','], '', $input['amount']);
        }

        $payments->update($input);
        return redirect('payments')->with('flash_message', 'Pembayaran Berhasil Diupdate!');
    }

    public function destroy(string $id)
    {
        Payment::destroy($id);
        return redirect('payments')->with('flash_message', 'Pembayaran Berhasil Dihapus!');
    }
}