<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Kita perlu ini untuk kalkulasi

class InventoryDashboardController extends Controller
{
    /**
     * Menampilkan halaman PURCHASES.
     */
    public function purchases()
    {
        $purchases = Purchase::with('sales')->latest()->get();

        // Kalkulasi untuk Summary Cards
        $totalCost = $purchases->sum('total_cost');
        $totalRevenue = $purchases->sum('total_revenue');
        $ticketsBought = $purchases->sum('quantity');
        $ticketsSold = $purchases->sum('tickets_sold');

        // [REVISI] Tambahkan kalkulasi ini
        $totalProfit = $totalRevenue - $totalCost;
        $totalRoi = ($totalCost == 0) ? 0 : ($totalProfit / $totalCost) * 100;

        return view('purchases', [
            'purchases' => $purchases,
            'summary' => (object)[
                'totalCost' => $totalCost,
                'totalRevenue' => $totalRevenue,
                'ticketsBought' => $ticketsBought,
                'ticketsSold' => $ticketsSold,
                'ticketsRemaining' => $ticketsBought - $ticketsSold,
                'totalProfit' => $totalProfit, // <-- Tambahkan ini
                'totalRoi' => $totalRoi,       // <-- Tambahkan ini
            ]
        ]);
    }

    /**
     * Menyimpan PURCHASE baru dari form.
     */
    public function storePurchase(Request $request)
    {
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'event_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'cost_per_ticket' => 'required|numeric|min:0',
            'currency' => 'required|string|in:GBP,USD,EUR',
        ]);

        Purchase::create($validated);

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase successfully added!');
    }

    /**
     * Menampilkan halaman SALES.
     */
    public function sales()
    {
        // Ambil semua sales, eager load relasi purchase
        $sales = Sale::with('purchase')->latest()->get();

        return view('sales', ['sales' => $sales]);
    }

    /**
     * Menyimpan SALE baru dari MODAL di halaman Purchase.
     */
    public function storeSaleForPurchase(Request $request, Purchase $purchase)
    {
        // $purchase di-inject otomatis oleh Laravel dari URL {purchase}

        $validated = $request->validate([
            'sale_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            // Pastikan tidak menjual lebih dari tiket yang tersisa
            // 'max:' . $purchase->tickets_remaining,
            // ^ Validasi ini bisa lebih kompleks, kita sederhanakan dulu

            'price_per_ticket' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:100',
        ]);

        // Tambahkan purchase_id dan currency
        $validated['purchase_id'] = $purchase->id;
        $validated['currency'] = $purchase->currency; // Ambil currency dari purchase

        Sale::create($validated);

        return redirect()->route('purchases.index')
            ->with('success', 'Sale added to ' . $purchase->event_name);
    }
}
