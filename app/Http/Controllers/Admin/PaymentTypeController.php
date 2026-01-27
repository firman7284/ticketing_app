<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentType;
use Illuminate\Http\Request;

class PaymentTypeController extends Controller
{
    public function index()
    {
        $paymentTypes = PaymentType::all();
        return view('admin.payment_types.index', compact('paymentTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        PaymentType::create([
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Tipe pembayaran berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $paymentType = PaymentType::findOrFail($id);
        $paymentType->update([
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Tipe pembayaran berhasil diupdate');
    }

    public function destroy($id)
    {
        PaymentType::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Tipe pembayaran berhasil dihapus');
    }
}

