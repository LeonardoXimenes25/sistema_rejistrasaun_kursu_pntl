<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kursu extends Model
{
    use HasFactory;

    protected $fillable = [
        'materia_id',
        'tipu_kursu_id',
        'kategoria_id',
        'naran_kursu',
        'fundus_id',
        'fatin_kursu_id',
        'data_hahu',
        'data_remata',
        'user_id',
    ];

    protected $casts = [
        'data_hahu' => 'date',
        'data_remata' => 'date',
    ];

    public function fatin(): BelongsTo
    {
        return $this->belongsTo(FatinKursu::class, 'fatin_kursu_id');
    }

    public function fundu(): BelongsTo
    {
        return $this->belongsTo(Fundus::class, 'fundus_id');
    }

    public function tipu(): BelongsTo
    {
        return $this->belongsTo(Tipukursu::class, 'tipu_kursu_id');
    }

    public function materia(): BelongsTo
    { 
        return $this->belongsTo(Materia::class, 'materia_id'); 
    }

    public function kategoria(): BelongsTo
    { 
        return $this->belongsTo(Kategoria::class, 'kategoria_id'); 
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function partisipantes(): HasMany
    {
        return $this->hasMany(Partisipante::class, 'kursu_id');
    }

    public function partisipanteMane(): HasMany
    {
        return $this->partisipantes()->where('sexu', 'M');
    }

    public function partisipanteFeto(): HasMany
    {
        return $this->partisipantes()->where('sexu', 'F');
    }

    public function totalMane(): int
    {
        return $this->partisipanteMane()->count();
    }

    public function totalFeto(): int
    {
        return $this->partisipanteFeto()->count();
    }

    public function getTotalAttribute(): int
    {
        return $this->partisipantes()->count();
    }

    public function polisias()
    {
        return $this->belongsToMany(Polisia::class, 'partisipantes')->withTimestamps();
    }
}
