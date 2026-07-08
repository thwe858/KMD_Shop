<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments=Payment::orderBy('id','DESc')->paginate(10);
        return view('admin.payments.index',compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.payments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $file_name = time().'.'.$request->logo->extension();

        $request->logo->move(
            public_path('images/payments'),
            $file_name
        );

        Payment::create([
            'name' => $request->name,
            'logo' => 'images/payments/'.$file_name,
        ]);

        return redirect()->route('backend.payments.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $payment=Payment::find($id);
        return view ('admin.payments.edit',compact('payment'));
    }

    /**
     * Update the specified resource in storage.
     */
   

public function update(Request $request, string $id)
{
    // Find payment
    $payment = Payment::findOrFail($id);

    // Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Update name
    $payment->name = $request->name;

    // Check if new logo uploaded
    if ($request->hasFile('logo')) {

        // Delete old logo
        if ($payment->logo && File::exists(public_path($payment->logo))) {
            File::delete(public_path($payment->logo));
        }

        // Upload new logo
        $image = $request->file('logo');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/payments'), $imageName);

        // Save path
        $payment->logo = 'uploads/payments/' . $imageName;
    }

    // Save changes
    $payment->save();

    return redirect()
        ->route('backend.payments.index')
        ->with('success', 'Payment updated successfully.');
}
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $payment = Payment::findOrFail($id);

    $payment->delete();

    return redirect()
        ->route('backend.payments.index')
        ->with('success', 'Payment deleted successfully.');
    }
}