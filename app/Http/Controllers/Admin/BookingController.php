<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Melihat daftar semua pesanan dari semua user
    public function index()
    {
        // Mengambil data booking beserta relasi user dan schedule
        $bookings = Booking::with(['user', 'schedule'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    // Konfirmasi pesanan (ubah status dari pending ke confirmed)
    public function confirm($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'confirmed']);
        
        return redirect()->back()->with('success', 'Pesanan berhasil dikonfirmasi!');
    }

    // Tolak pesanan (ubah status menjadi rejected)
    public function reject($id)
    {
        $booking = Booking::findOrFail($id);
        
        // Kembalikan stok schedule
        $booking->schedule->increment('stock', $booking->total_seats);
        
        $booking->update(['status' => 'rejected']);
        
        return redirect()->back()->with('success', 'Pesanan berhasil ditolak dan stok dikembalikan!');
    }
}