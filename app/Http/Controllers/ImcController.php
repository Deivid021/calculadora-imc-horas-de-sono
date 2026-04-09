<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Imc;

class ImcController extends Controller
{
    public function index()
    {
        return view('imc');
    }

    public function calcular(Request $request)
    {
        $peso = $request->peso;
        $altura = $request->altura;

        $imc = $peso / ($altura * $altura);

        if ($imc < 18.5) {
            $classificacao = "Abaixo do peso";
        } elseif ($imc < 25) {
            $classificacao = "Peso normal";
        } elseif ($imc < 30) {
            $classificacao = "Sobrepeso";
        } else {
            $classificacao = "Obesidade";
        }

        $idade = $request->idade;
        $sono = $request->sono;

        if ($idade <= 17) {
            if ($sono < 8) {
                $qualidadeSono = "Sono ruim";
            } elseif ($sono <= 10) {
                $qualidadeSono = "Sono ideal";
            } else {
                $qualidadeSono = "Sono excessivo";
            }
        } elseif ($idade <= 64) {
            if ($sono < 7) {
                $qualidadeSono = "Sono ruim";
            } elseif ($sono <= 9) {
                $qualidadeSono = "Sono ideal";
            } else {
                $qualidadeSono = "Sono excessivo";
            }
        } else {
            if ($sono < 7) {
                $qualidadeSono = "Sono ruim";
            } elseif ($sono <= 8) {
                $qualidadeSono = "Sono ideal";
            } else {
                $qualidadeSono = "Sono excessivo";
            }
        }

        return view('imc', [
            'resultado' => round($imc, 2),
            'classificacao' => $classificacao,
            'sono' => $qualidadeSono
        ]);
    }
}