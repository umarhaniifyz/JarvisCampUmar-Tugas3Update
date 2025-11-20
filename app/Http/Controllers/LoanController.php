<?php
// App/Http/Controllers/LoanController.php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Item; // Pastikan model Item tersedia
use App\Models\Category; // Pastikan model Item tersedia
use Illuminate\Http\Request;
use Carbon\Carbon; // Pastikan Carbon di-import

class LoanController extends Controller
{
    /**
     * Operasi Get Data Peminjaman (index)
     */
    public function index()
    {
        // Memuat data peminjaman beserta relasi (peminjam, penyetuju, dan barang dengan kategori)
        // Diurutkan berdasarkan data terbaru (created_at desc)
        $loans = Loan::with(['borrower', 'approver', 'item.category'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Validasi data: jika tidak ada data peminjaman
        if ($loans->isEmpty()) {
            return response()->json([
                'message' => 'No loans found',
                'data' => []
            ], 404);
        }

        // Respon berhasil
        return response()->json([
            'message' => 'Loans retrieved successfully',
            'data' => $loans
        ], 200);
    }

    /**
     * Operasi Membuat Peminjaman (store)
     */
    public function store(Request $request)
    {
        // Membuat data peminjaman baru dari request
        $loan = Loan::create($request->all());

        // Loading data relasi untuk respon
        $loan->load(['borrower', 'item.category']);

        // Respon berhasil dibuat (201 Created)
        return response()->json([
            'message' => 'Loan request created successfully',
            'data' => $loan
        ], 201);
    }

    /**
     * Operasi Menyetujui Peminjaman (approve)
     */
    public function approve(Request $request, $id)
    {
        // Mencari data peminjaman berdasarkan ID
        $loan = Loan::find($id);

        // Melakukan update status menjadi 'approved' dan mengisi 'approver_id'
        $loan->update([
            'status' => 'approved',
            'approver_id' => $request->approver_id
        ]);

        // Mengupdate status barang yang dipinjam menjadi 'unavailable'
        $item = Item::find($loan->item_id);
        $item->update(['status' => 'unavailable']);

        // Loading data relasi untuk respon
        $loan->load(['borrower', 'approver', 'item.category']);

        // Respon berhasil
        return response()->json([
            'message' => 'Loan approved successfully',
            'data' => $loan
        ], 200);
    }

    /**
     * Operasi Mengembalikan Peminjaman (return)
     */
    public function return($id)
    {
        // Mencari data peminjaman berdasarkan ID
        $loan = Loan::find($id);

        // Melakukan update status menjadi 'returned' dan mengisi 'end_date' dengan tanggal saat ini
        $loan->update([
            'status' => 'returned',
            'end_date' => Carbon::now()->toDateString()
        ]);

        // Mengupdate status barang yang dipinjam kembali menjadi 'available'
        $item = Item::find($loan->item_id);
        $item->update(['status' => 'available']);

        // Loading data relasi untuk respon
        $loan->load(['borrower', 'approver', 'item.category']);

        // Respon berhasil
        return response()->json([
            'message' => 'Item returned successfully',
            'data' => $loan
        ], 200);
    }
}