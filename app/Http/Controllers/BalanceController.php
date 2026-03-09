<?php

namespace App\Http\Controllers;

use App\Models\TopupRequest;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $topupRequests = TopupRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('balance.index', compact('user', 'topupRequests'));
    }

    public function topup(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000|max:1000000',
        ], [
            'amount.required' => 'Jumlah top-up wajib diisi.',
            'amount.numeric' => 'Jumlah top-up harus berupa angka.',
            'amount.min' => 'Minimum top-up Rp 10.000.',
            'amount.max' => 'Maksimum top-up Rp 1.000.000.',
        ]);

        TopupRequest::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'status' => 'pending',
        ]);

        return redirect()->route('balance.index')
            ->with('success', 'Permintaan top-up Rp ' . number_format($request->amount, 0, ',', '.') . ' berhasil dikirim. Menunggu persetujuan admin.');
    }
}
