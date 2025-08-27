@extends('layouts.app')

@section('title', 'informasaun')

@section('content')
<div class="container my-5">

    {{-- Tabel Kursus --}}
    <h5 class="mb-4 my-5">Lista Kursus</h5>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Naran Kursu</th>
                <th>Kategoria</th>
                <th>Tipu Kursu</th>
                <th>Fatin Kursu</th>
                <th>Fundus</th>
                <th>Data Hahu</th>
                <th>Data Remata</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kursus as $index => $k)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $k->materia->naran ?? '-' }}</td>
                    <td>{{ $k->kategoria->naran ?? '-' }}</td>
                    <td>{{ $k->tipu->naran ?? '-' }}</td>
                    <td>{{ $k->fatin->naran ?? '-' }}</td>
                    <td>{{ $k->fundu->naran ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($k->data_hahu)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($k->data_remata)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">La iha kursu</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tabel Partisipante --}}
    <h4 class="mt-5 mb-4">Lista Polisia</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Naran</th>
                <th>Sexu</th>
                <th>Unidade</th>
                <th>Departamentu</th>
                <th>Divizaun</th>
            </tr>
        </thead>
        <tbody>
            @forelse($polisia as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->naran }}</td>
                    <td>{{ $p->sexu }}</td>
                    <td>{{ $p->unidade->naran ?? '-' }}</td>
                    <td>{{ $p->departamentu->naran ?? '-' }}</td>
                    <td>{{ $p->diviza->naran ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">La iha partisipante</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
