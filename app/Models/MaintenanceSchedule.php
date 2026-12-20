<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceSchedule extends Model
{
    // Batas "Segera Servis": sisa <= 200 km atau sisa <= 14 hari
    const WARNING_KM = 200;
    const WARNING_DAYS = 14;

    // Level 0, 1, 2 = Aman, Segera Servis, Terlambat
    const STATUS_LABELS = ['Aman', 'Segera Servis', 'Terlambat'];
    const STATUS_CLASSES = ['success', 'warning', 'danger'];

    protected $fillable = [
        'motorcycle_id', 'item_name', 'interval_km', 'interval_months',
        'last_service_km', 'last_service_date',
    ];

    protected $casts = [
        'last_service_date' => 'date',
    ];

    public function motorcycle()
    {
        return $this->belongsTo(Motorcycle::class);
    }

    // ---------- Jadwal berikutnya ----------

    // Servis berikutnya pada kilometer berapa (null kalau tidak pakai interval km)
    public function nextDueKm(): ?int
    {
        if (! $this->interval_km) {
            return null;
        }

        return $this->last_service_km + $this->interval_km;
    }

    // Servis berikutnya pada tanggal berapa (null kalau tidak pakai interval bulan)
    public function nextDueDate()
    {
        if (! $this->interval_months || ! $this->last_service_date) {
            return null;
        }

        return $this->last_service_date->copy()->addMonthsNoOverflow($this->interval_months);
    }

    // ---------- Sisa ----------

    // Sisa kilometer (negatif = sudah lewat)
    public function remainingKm(): ?int
    {
        $due = $this->nextDueKm();

        if ($due === null) {
            return null;
        }

        return $due - $this->motorcycle->current_km;
    }

    // Sisa hari (negatif = sudah lewat)
    public function remainingDays(): ?int
    {
        $due = $this->nextDueDate();

        if ($due === null) {
            return null;
        }

        $today = now()->startOfDay();
        $dueDate = $due->startOfDay();
        $difference = (int) $today->diffInDays($dueDate);

        return $dueDate->greaterThanOrEqualTo($today) ? $difference : -$difference;
    }

    // ---------- Status ----------

    // 0 = Aman, 1 = Segera Servis, 2 = Terlambat (diambil yang terburuk)
    public function statusLevel(): int
    {
        $levels = [0];

        $km = $this->remainingKm();
        if ($km !== null) {
            if ($km < 0) {
                $levels[] = 2;
            } elseif ($km <= self::WARNING_KM) {
                $levels[] = 1;
            }
        }

        $days = $this->remainingDays();
        if ($days !== null) {
            if ($days < 0) {
                $levels[] = 2;
            } elseif ($days <= self::WARNING_DAYS) {
                $levels[] = 1;
            }
        }

        return max($levels);
    }

    public function status(): string
    {
        return self::STATUS_LABELS[$this->statusLevel()];
    }

    public function statusClass(): string
    {
        return self::STATUS_CLASSES[$this->statusLevel()];
    }

    // ---------- Teks untuk ditampilkan ----------

    // Contoh: "12.500 km atau 20 Jan 2027"
    public function dueText(): string
    {
        $parts = [];

        if ($this->nextDueKm() !== null) {
            $parts[] = number_format($this->nextDueKm(), 0, ',', '.') . ' km';
        }
        if ($this->nextDueDate() !== null) {
            $parts[] = $this->nextDueDate()->translatedFormat('d M Y');
        }

        return implode(' atau ', $parts);
    }

    // Contoh: "300 km lagi / 12 hari lagi" atau "lewat 150 km"
    public function remainingText(): string
    {
        $parts = [];

        $km = $this->remainingKm();
        if ($km !== null) {
            $parts[] = $km >= 0
                ? number_format($km, 0, ',', '.') . ' km lagi'
                : 'lewat ' . number_format(abs($km), 0, ',', '.') . ' km';
        }

        $days = $this->remainingDays();
        if ($days !== null) {
            $parts[] = $days >= 0
                ? $days . ' hari lagi'
                : 'lewat ' . abs($days) . ' hari';
        }

        return implode(' / ', $parts);
    }

    // Rekomendasi perawatan sesuai status
    public function recommendation(): string
    {
        $item = $this->item_name;
        $sisa = $this->remainingText();

        return match ($this->statusLevel()) {
            2 => "$item sudah melewati jadwal ($sisa). Segera lakukan servis agar motor tetap aman dan awet.",
            1 => "$item hampir jatuh tempo ($sisa). Siapkan waktu dan biaya untuk servis.",
            default => "$item masih aman ($sisa). Pantau terus kilometer motormu.",
        };
    }

    // Urutkan dari yang paling mendesak
    public static function sortByUrgency($schedules)
    {
        return $schedules->sort(function ($a, $b) {
            if ($a->statusLevel() !== $b->statusLevel()) {
                return $b->statusLevel() <=> $a->statusLevel();
            }

            return ($a->remainingKm() ?? PHP_INT_MAX) <=> ($b->remainingKm() ?? PHP_INT_MAX);
        })->values();
    }
}