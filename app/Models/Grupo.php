<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

/**
 * Carpeta para agrupar personas (por ciudad, ruta o lo que se quiera).
 * Una persona está en un solo grupo o en ninguno, así los totales no se repiten.
 */
class Grupo extends Model implements AuditableContract
{
    use Auditable, HasUlids;

    /** Colores disponibles; cada uno tiene su clase `.g-{clave}` en app.css. */
    public const COLORES = [
        'petroleo' => 'Azul petróleo',
        'verde' => 'Verde',
        'mostaza' => 'Mostaza',
        'terracota' => 'Terracota',
        'vino' => 'Vino',
        'morado' => 'Morado',
        'pizarra' => 'Gris pizarra',
    ];

    protected $fillable = ['nombre', 'color', 'created_by'];

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }

    public function consignaciones()
    {
        return $this->hasManyThrough(Consignacion::class, Persona::class);
    }
}
