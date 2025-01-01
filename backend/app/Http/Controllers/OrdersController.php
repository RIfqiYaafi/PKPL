<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\orders;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    /**
     * Menampilkan semua pesanan
     */
    public function index()
    {
        // Mengambil semua pesanan beserta relasi dengan customer (user)
        $orders = orders::with('users')->get();
        return response()->json($orders);
    }

    /**
     * Membuat pesanan baru
     */
    public function store(Request $request)
    {
        // Validasi input dari pengguna
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id', // Menggunakan 'user_id' sesuai dengan kolom migrasi
            'harga' => 'required|numeric', // Menggunakan 'harga' sesuai dengan kolom migrasi
        ]);

        // Membuat pesanan baru dengan data yang telah tervalidasi
        $order = orders::create($validated);

        // Mengembalikan respons JSON dengan status code 201
        return response()->json($order, 201);
    }

    /**
     * Memperbarui pesanan yang sudah ada
     */
    public function update(Request $request, orders $order)
    {
        // Validasi input dari pengguna
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id', // Menggunakan 'user_id' sesuai dengan kolom migrasi
            'harga' => 'required|numeric', // Menggunakan 'harga' sesuai dengan kolom migrasi
        ]);

        // Memperbarui data pesanan yang sudah ada
        $order->update($validated);

        // Mengembalikan respons JSON dengan data pesanan yang sudah diperbarui
        return response()->json($order);
    }

    /**
     * Menghapus pesanan
     */
    public function destroy(orders $order)
    {
        // Menghapus pesanan yang dipilih
        $order->delete();

        // Mengembalikan respons tanpa konten setelah penghapusan
        return response()->noContent();
    }
}
