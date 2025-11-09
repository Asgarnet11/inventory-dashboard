<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Number; // Kita perlu ini untuk format

class Purchase extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'event_name',
        'event_date',
        'quantity',
        'cost_per_ticket',
        'currency',
    ];

    /**
     * Relasi: Satu Purchase memiliki banyak Sales
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    // --- KALKULASI OTOMATIS (ACCESSORS) ---

    /**
     * Dapatkan total tiket yang terjual untuk purchase ini.
     */
    public function getTicketsSoldAttribute(): int
    {
        // Menjumlahkan kolom 'quantity' dari semua sales terkait
        return $this->sales->sum('quantity');
    }

    /**
     * Dapatkan total tiket yang tersisa.
     */
    public function getTicketsRemainingAttribute(): int
    {
        return $this->quantity - $this->tickets_sold;
    }

    /**
     * Dapatkan total biaya pembelian.
     */
    public function getTotalCostAttribute(): float
    {
        return $this->quantity * $this->cost_per_ticket;
    }

    /**
     * Dapatkan total pendapatan dari penjualan.
     */
    public function getTotalRevenueAttribute(): float
    {
        // Mengalikan quantity * price_per_ticket untuk setiap sale, lalu menjumlahkannya
        return $this->sales->sum(function ($sale) {
            return $sale->quantity * $sale->price_per_ticket;
        });
    }

    /**
     * Dapatkan profit (Revenue - Cost).
     */
    public function getProfitAttribute(): float
    {
        return $this->total_revenue - $this->total_cost;
    }

    /**
     * Dapatkan ROI (Return on Investment) dalam persentase.
     */
    public function getRoiAttribute(): float
    {
        // Hindari pembagian dengan nol jika biaya 0
        if ($this->total_cost == 0) {
            return 0.0;
        }
        return ($this->profit / $this->total_cost) * 100;
    }

    // --- Helper untuk Format Tampilan ---

    public function formatCurrency($amount): string
    {
        return Number::currency($amount, in: $this->currency);
    }
}
