<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfArchived
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Si es estudiante y pertenece a un grupo, verificar si está archivado.
        if ($user && $user->role === 'student' && $user->group_id) {
            // Cargar la relación 'group' si no está cargada
            $user->loadMissing('group');

            if ($user->group && $user->group->is_archived) {
                // Return a specific view or abort
                abort(403, 'Tu grupo ha sido archivado. Ya no tienes acceso a la plataforma.');
            }
        }

        return $next($request);
    }
}
