@extends('layouts.layout')

@section('content')

<div class="container">

    <form method="POST" action="/imc/calcular">
        @csrf

        <h2>Calculadora de IMC + Sono</h2>

        <label>Peso (kg):</label>
        <input type="number" step="0.1" name="peso" required>

        <label>Altura (m):</label>
        <input type="number" step="0.01" name="altura" required>

        <label>Idade:</label>
        <input type="number" name="idade" required>

        <label>Horas de sono:</label>
        <input type="number" step="0.1" name="sono" required>

        <button type="submit">Calcular</button>
    </form>

    @if(isset($resultado))
        <div class="resultado">
            <h2>IMC: {{ $resultado }}</h2>

            <h3 class="
                @if($classificacao == 'Abaixo do peso') baixo
                @elseif($classificacao == 'Peso normal') normal
                @elseif($classificacao == 'Sobrepeso') sobrepeso
                @else obesidade
                @endif
            ">
                {{ $classificacao }}
            </h3>

            <h3>
                Qualidade do sono: {{ $sono }}
            </h3>

            <p style="font-size: 14px; margin-top: 10px;">
                A qualidade do sono é baseada na sua idade e na média de horas dormidas por noite.
            </p>
        </div>
    @endif

</div>

@endsection