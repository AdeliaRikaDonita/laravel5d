<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Payment extends Model
{
    // Data rekening contoh untuk keperluan demo tugas
    public const METHODS = [
        'Transfer BCA' => '8830 1234 56 a.n. Shelter AdopsiPet',
        'Transfer BRI' => '0123 01 000456 30 1 a.n. Shelter AdopsiPet',
        'Transfer Mandiri' => '1230 0098 7654 3 a.n. Shelter AdopsiPet',
        'DANA / OVO' => '0812 0000 0000 a.n. Shelter AdopsiPet',
    ];

    protected $fillable = [
        'adoption_id', 'invoice_number', 'amount', 'method',
        'proof', 'status', 'note', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    public function adoption()
    {
        return $this->belongsTo(Adoption::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'unpaid' => 'Belum dibayar',
            'waiting' => 'Menunggu verifikasi',
            'paid' => 'Lunas',
            default => 'Bukti ditolak',
        };
    }

    public function getStatusToneAttribute(): string
    {
        return match ($this->status) {
            'unpaid' => 'warning',
            'waiting' => 'info',
            'paid' => 'success',
            default => 'danger',
        };
    }

    public function getProofUrlAttribute(): ?string
    {
        return $this->proof ? asset('storage/' . $this->proof) : null;
    }

    public function markPaid(): void
    {
        DB::transaction(function () {
            $this->update(['status' => 'paid', 'paid_at' => now(), 'note' => null]);

            $adoption = $this->adoption;
            $adoption->update(['adoption_date' => now()->toDateString()]);
            $adoption->pet->update(['status' => 'adopted']);

            Adoption::where('pet_id', $adoption->pet_id)
                ->where('id', '!=', $adoption->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);
        });
    }
}