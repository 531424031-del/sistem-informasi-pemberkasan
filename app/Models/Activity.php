<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Activity extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'kode',
        'nama',
        'durasi',
        'is_milestone',
        'urutan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'durasi' => 'integer',
            'is_milestone' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    /** Kode aktivitas selalu disimpan dalam huruf kapital. */
    public function setKodeAttribute(?string $value): void
    {
        $this->attributes['kode'] = Str::upper(trim((string) $value));
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** Aktivitas yang harus selesai lebih dulu. */
    public function predecessors(): BelongsToMany
    {
        return $this->belongsToMany(
            Activity::class,
            'activity_dependencies',
            'activity_id',
            'predecessor_id'
        )->withTimestamps();
    }

    /** Aktivitas yang menunggu aktivitas ini selesai. */
    public function successors(): BelongsToMany
    {
        return $this->belongsToMany(
            Activity::class,
            'activity_dependencies',
            'predecessor_id',
            'activity_id'
        )->withTimestamps();
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }
}
