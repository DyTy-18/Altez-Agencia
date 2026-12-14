<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;

class ServicioController extends Controller
{
    public function show(string $slug)
    {
        $servicios = $this->servicios();
        $servicio = $servicios->firstWhere('slug', $slug) ?? abort(404);

        $indice = $servicios->search(fn ($s) => $s['slug'] === $slug);
        $siguiente = $servicios->get($indice + 1) ?? $servicios->first();

        return view('servicio', [
            'servicio' => $servicio,
            'area' => config("altez.areas.{$servicio['area']}"),
            'tema' => config("altez.temas.{$servicio['tema']}"),
            'hermanos' => $servicios->where('area', $servicio['area'])->where('slug', '!=', $slug)->values(),
            'siguiente' => $siguiente,
            'enlaceWhatsapp' => config('altez.whatsapp').'?text='.rawurlencode("Hola ALTEZ, quiero información sobre {$servicio['nombre']}"),
            'titulo' => "{$servicio['nombre']} · ALTEZ",
            'descripcion' => $servicio['resumen'],
        ]);
    }

    /** Todos los servicios en una lista plana, cada uno con la clave de su área. */
    private function servicios(): Collection
    {
        return collect(config('altez.areas'))
            ->flatMap(fn ($area, $clave) => collect($area['servicios'])->map(fn ($s) => $s + ['area' => $clave]))
            ->values();
    }
}
