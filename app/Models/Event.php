<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    // 2.1.1: Fillable Fields
    protected $fillable = [
        'user_id', 'kategori_id', 'judul', 'deskripsi', 'lokasi', 'gambar', 'tanggal_waktu'
    ];

    // 2.1.2: Relationships
    public function tikets() { return $this->hasMany(Tiket::class); }
    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function orders() { return $this->hasMany(Order::class); }

    // 2.1.3: Status Attribute
    public function getStatusAttribute()
    {
        $waktuEvent = Carbon::parse($this->tanggal_waktu);
        $sekarang = now();

        if ($waktuEvent->isAfter($sekarang)) {
            return 'Upcoming';
        }
        // Jika sedang berlangsung (rentang 3 jam sejak mulai)
        if ($sekarang->between($waktuEvent, $waktuEvent->copy()->addHours(3))) {
            return 'Ongoing';
        }
        return 'Completed';
    }

    // 2.1.4: Helper Method
    public function hasSales()
    {
        return $this->orders()->count() > 0;
    }

    // 2.1.5: Query Scopes
    public function scopeUpcoming($query) { return $query->where('tanggal_waktu', '>', now()); }
    public function scopeOngoing($query) { return $query->whereBetween('tanggal_waktu', [now()->subHours(3), now()]); }
    public function scopeCompleted($query) { return $query->where('tanggal_waktu', '<', now()->subHours(3)); }

    // 2.1.6: Image URL Accessor
    public function getImageUrlAttribute()
    {
        if (filter_var($this->gambar, FILTER_VALIDATE_URL)) {
            return $this->gambar;
        }
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return Storage::url($this->gambar);
        }
        return asset('images/konser.jpg'); // Pastikan taruh file gambar konser.jpg di public/images/
    }
}