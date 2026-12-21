<?php

namespace App\Policies;

use App\Models\Actividad;
use App\Models\Usuario;

class ActividadPolicy
{
    public function update(Usuario $usuario, Actividad $actividad): bool
    {
        return $usuario->can('administrar')
            || (int) $actividad->creado_por_id === $usuario->id;
    }

    public function delete(Usuario $usuario, Actividad $actividad): bool
    {
        return $this->update($usuario, $actividad);
    }
}
