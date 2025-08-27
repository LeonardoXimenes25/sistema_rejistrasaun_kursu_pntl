@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section id="hero" class="py-5 bg-light" style="padding-top: 100px;">
    <div class="container py-5 mt-5">
        <div class="row align-items-center">
            {{-- Kolom tulisan --}}
            <div class="col-md-6 mb-4 mb-md-0">
                <h1 class="fw-bold mb-3 text-primary">BEM VINDU MAI WEBSITE PNTL</h1>
                <p class="text-muted fs-5">
                    Serviu iha Integridade, Profisionalizmu no Dedikasaun
                </p>
            </div>

            {{-- Kolom gambar --}}
            <div class="col-md-6 text-center">
                <img src="{{ asset('img/formasaun-pntl.webp') }}" alt="PNTL" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</section>
@endsection
