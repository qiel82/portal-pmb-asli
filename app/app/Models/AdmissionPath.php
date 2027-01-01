<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class AdmissionPath extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'requirements',
        'quota',
        'open_date',
        'close_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'open_date' => 'date',
            'close_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Daftar syarat dalam bentuk array per baris.
     *
     * @return array<int, string>
     */
    public function requirementsList(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->requirements))
            ->map(fn (string $line) => trim($line))
            ->filter(fn (string $line) => $line !== '')
            ->values()
            ->all();
    }

    /**
     * Label dan varian badge status jadwal pendaftaran berdasarkan tanggal hari ini.
     *
     * @return array{label: string, variant: string}
     */
    public function statusBadge(): array
    {
        if (! $this->is_active) {
            return ['label' => 'Nonaktif', 'variant' => 'neutral'];
        }

        $today = Carbon::today();

        if ($this->open_date && $today->lt($this->open_date)) {
            return ['label' => 'Segera', 'variant' => 'warning'];
        }

        if ($this->close_date && $today->gt($this->close_date)) {
            return ['label' => 'Ditutup', 'variant' => 'danger'];
        }

        return ['label' => 'Dibuka', 'variant' => 'success'];
    }
}
