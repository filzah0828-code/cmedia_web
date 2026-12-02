<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with(['product', 'region'])->latest()->get();
        return view('admin.registrations.index', compact('registrations'));
    }

    public function update(Request $request, Registration $registration)
    {
        $request->validate(['status' => 'required|in:Baru,Diproses,Terpasang,Batal']);
        $registration->update(['status' => $request->status]);
        return back()->with('success', 'Status pendaftaran berhasil diperbarui!');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();
        return back()->with('success', 'Data pendaftaran berhasil dihapus!');
    }
}
