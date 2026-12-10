<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Sugerencia de un nuevo punto verde enviada por un usuario.
 *
 * user_id y estado no son asignables en masa: el autor se fija con
 * $user->sugerenciasPunto()->create([...]) y el estado lo cambia el admin.
 */
class SugerenciaPunto extends Model
{
    use HasFactory;

    public const PENDIENTE = 'pendiente';

    public const REVISADA = 'revisada';

    public const DESCARTADA = 'descartada';

    public const ESTADOS = [
        self::PENDIENTE => 'Pendiente',
        self::REVISADA => 'Revisada',
        self::DESCARTADA => 'Descartada',
    ];

    protected $table = 'sugerencias_punto';

    protected $fillable = ['nombre', 'direccion', 'materiales', 'horarios'];

    protected $attributes = [
        'estado' => self::PENDIENTE,
    ];

    protected function casts(): array
    {
        return [
            'revisada_at' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
