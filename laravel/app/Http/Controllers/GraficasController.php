<?php

namespace App\Http\Controllers;

use App\Services\Usuario\EstadisticasService;
use Illuminate\View\View;

class GraficasController extends Controller
{
    public function __invoke(EstadisticasService $estadisticas): View
    {
        return view('usuarios.graficas', [
            'rangos' => $estadisticas->porEdad(),
            'porAnio' => $estadisticas->porAnio(),
            'porMes' => $estadisticas->porMes(),
        ]);
    }
}
