<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adoption extends Model
{
    protected $fillable = [
        'user_id', 'pet_id', 'reason', 'status', 'adoption_date',
    ];

    protected function casts(): array
    {
        return ['adoption_date' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            default => 'Ditolak',
        };
    }

    public function getStageAttribute(): array
    {
        if ($this->status === 'pending') {
            return ['label' => 'Menunggu persetujuan', 'tone' => 'warning'];
        }
        if ($this->status === 'rejected') {
            return ['label' => 'Ditolak', 'tone' => 'danger'];
        }

        return match ($this->payment?->status) {
            'unpaid' => ['label' => 'Menunggu pembayaran', 'tone' => 'warning'],
            'waiting' => ['label' => 'Menunggu verifikasi', 'tone' => 'info'],
            'rejected' => ['label' => 'Bukti ditolak', 'tone' => 'danger'],
            'paid' => ['label' => 'Selesai', 'tone' => 'success'],
            default => ['label' => 'Disetujui', 'tone' => 'success'],
        };
    }
}