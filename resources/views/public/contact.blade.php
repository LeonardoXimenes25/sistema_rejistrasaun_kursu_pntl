@extends('layouts.app')

@section('title', 'Kontaktu')

@section('content')
<section id="kontak" class="py-5" style="background: linear-gradient(135deg, #e0f7fa, #fff);">
    <div class="container">
        {{-- Judul --}}
        <div class="row justify-content-center text-center mb-5">
            <div class="col-md-8">
                <h1 class="fw-bold mb-3" style="color: #0d6efd; letter-spacing: 1px;">Kontaktu Ami</h1>
                <p class="text-muted fs-5">Kontaktu ami husi informasaun sira iha kraik</p>
            </div>
        </div>

        {{-- Info kontak --}}
        <div class="row justify-content-center g-4">
            {{-- Alamat --}}
            <div class="col-md-4">
                <div class="card border-0 text-center p-4 shadow-sm hover-effect" style="background: rgba(255,255,255,0.85); backdrop-filter: blur(5px);">
                    <div class="mb-3">
                        <i class="bi bi-geo-alt-fill text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Fatin</h5>
                    <p class="mb-0">Rua de Caicoli</p>
                </div>
            </div>

            {{-- Telepon --}}
            <div class="col-md-4">
                <div class="card border-0 text-center p-4 shadow-sm hover-effect" style="background: rgba(255,255,255,0.85); backdrop-filter: blur(5px);">
                    <div class="mb-3">
                        <i class="bi bi-telephone-fill text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Nu. Telemocel</h5>
                    <p class="mb-0">+(670) 75526182 (Ajente Polisia)</p>
                </div>
            </div>

            {{-- Email --}}
            <div class="col-md-4">
                <div class="card border-0 text-center p-4 shadow-sm hover-effect" style="background: rgba(255,255,255,0.85); backdrop-filter: blur(5px);">
                    <div class="mb-3">
                        <i class="bi bi-envelope-fill text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Email</h5>
                    <p class="mb-0"><a href="mailto:recnginden@gmail.com" class="text-decoration-none">pntl@gmail.com</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CSS tambahan --}}
<style>
.hover-effect {
    transition: all 0.4s ease;
}
.hover-effect:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 1rem 2rem rgba(0,0,0,0.25) !important;
}
</style>
@endsection
