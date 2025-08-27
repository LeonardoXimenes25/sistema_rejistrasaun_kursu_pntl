<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>{{ $heading ?? 'Laporan Kursu' }}</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header-wrapper {
            text-align: center;
            margin-bottom: 10px;
            padding-top: 5px;
        }
        .header-wrapper img {
            max-height: 60px;
            margin-bottom: 5px;
        }
        .header-wrapper h1,
        .header-wrapper h2,
        .header-wrapper h3,
        .header-wrapper h4 {
            margin: 0;
            line-height: 1.2;
        }
        .sub-heading {
            text-align: left;
            margin: 15px 0 10px;
            font-weight: 600;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            font-size: 11px;
            text-align: center;
        }
        th {
            background-color: #e5e5e5;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="header-wrapper">
        <img src="{{ public_path('img/pntl.png') }}" alt="Logo PNTL">
        <h1>POLISIA NASIONAL TIMOR LESTE</h1>
        <h2>KOMANDU JERAL</h2>
        <h3>KOMANDU PESSOAL NO FORMASAUN</h3>
        <h4>DEPARTAMENTU PESSOAL</h4>
    </div>

    <div class="sub-heading">
        {{ $heading ?? 'Dadus Kursu' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Nu. </th>
                <th>Naran Kursu</th>
                <th>Kategoria</th>
                <th>Tipu Kursu</th>
                <th>Fatin Kursu</th>
                <th>Fundus</th>
                <th>Data Hahu</th>
                <th>Data Remata</th>
                <th>Partisipante (Mane)</th>
                <th>Partisipante (Feto)</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kursus as $index => $kursu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kursu->materia->naran ?? '-' }}</td>
                    <td>{{ $kursu->kategoria->naran ?? '-' }}</td>
                    <td>{{ $kursu->tipu->naran ?? '-' }}</td>
                    <td>{{ $kursu->fatin->naran ?? '-' }}</td>
                    <td>{{ $kursu->fundu->naran ?? '-' }}</td>
                    <td>{{ $kursu->data_hahu?->format('d-m-Y') ?? '-' }}</td>
                    <td>{{ $kursu->data_remata?->format('d-m-Y') ?? '-' }}</td>
                    <td>{{ $kursu->count_m ?? 0 }}</td>
                    <td>{{ $kursu->count_f ?? 0 }}</td>
                    <td>{{ $kursu->total ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
