@extends('layouts.app')

@section('title', 'Perfil')

@section('content')
<div class="container my-5" style="padding-top: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg rounded-3">
                <div class="row g-0">
                    
                    {{-- Kolom gambar --}}
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('img/pntl.png') }}" 
                             alt="Perfil PNTL" 
                             class="img-fluid h-100 w-100 object-fit-cover rounded-start">
                    </div>

                    {{-- Kolom teks --}}
                    <div class="col-md-8">
                        <div class="card-body p-4">
                            <h2 class="fw-bold text-primary mb-3">Perfil PNTL</h2>
                            <p class="text-muted">
                                Polícia Nacional de Timor-Leste (PNTL) nia missão mak garante seguransa no estabilidade ba povu,
                                respeita direitus umanus no servisu iha integridade. PNTL halo esforsu atu aumenta profesionalizmu,
                                dedikasaun no konfiansa publiku.
                            </p>

                            <div class="mt-4">
                                <h5 class="fw-bold">Visão</h5>
                                <p class="text-muted">Hakarak sai instituiçaun seguransa ida ne’ebé fiar, modernu no kapas atu proteje povu Timor-Leste.</p>

                                <h5 class="fw-bold mt-3">Missão</h5>
                                <p class="text-muted">Servisu hodi garante ordens publiku, prevene krimi no hadia relasaun entre komunidade ho polísia.</p>

                                <h5 class="fw-bold mt-3">Valores</h5>
                                <ul class="text-muted">
                                    <li>Integridade</li>
                                    <li>Profisionalizmu</li>
                                    <li>Transparénsia</li>
                                    <li>Dedikasaun</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
