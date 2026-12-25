<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $nombre
 * @property string $apellido_paterno
 * @property string $apellido_materno
 * @property string $fecha_nacimiento año-mes-día
 * @property ?string $foto ruta en el disco público
 * @property-read string $edad_completa
 * @property-read string $foto_url
 */
class Usuario extends Model
{
    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'fecha_nacimiento',
        'foto',
    ];

    public function getEdadCompletaAttribute(): string
    {
        $edad = Carbon::parse($this->fecha_nacimiento)->diff(Carbon::now());

        return "{$edad->y} años, {$edad->m} meses, {$edad->d} días";
    }

    public function getFotoUrlAttribute(): string
    {
        return match (true) {
            str_starts_with((string) $this->foto, 'fotos/') => asset('storage/'.$this->foto),
            str_starts_with((string) $this->foto, 'images/') => asset($this->foto),
            default => asset('images/default-user.png'),
        };
    }
}
