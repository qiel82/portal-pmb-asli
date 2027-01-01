<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    use HasFactory;

    public const STATUSES = ['baru', 'dihubungi', 'selesai'];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'school_origin',
        'study_program_id',
        'admission_path_id',
        'message',
        'status',
    ];

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function admissionPath(): BelongsTo
    {
        return $this->belongsTo(AdmissionPath::class);
    }

    /**
     * Label dan varian badge untuk status minat.
     *
     * @return array{label: string, variant: string}
     */
    public function statusBadge(): array
    {
        return match ($this->status) {
            'dihubungi' => ['label' => 'Dihubungi', 'variant' => 'brand'],
            'selesai' => ['label' => 'Selesai', 'variant' => 'success'],
            default => ['label' => 'Baru', 'variant' => 'warning'],
        };
    }
}
