<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>{{ $heading ?? 'Relatoriu Polisia' }}</title>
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
        {{ $heading ?? 'Dadus Polisia' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Nu.</th>
                <th>Kodigu</th>
                <th>Naran</th>
                <th>Sexo</th>
                <th>Divisaun</th>
                <th>Unidade</th>
                <th>Departamentu</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($polisias as $index => $polisia)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $polisia->kodigu }}</td>
                    <td>{{ $polisia->naran }}</td>
                    <td>{{ $polisia->sexu == 'M' ? 'Mane' : ($polisia->sexu == 'F' ? 'Feto' : '-') }}</td>
                    <td>{{ $polisia->diviza->naran ?? '-' }}</td>
                    <td>{{ $polisia->unidade->naran ?? '-' }}</td>
                    <td>{{ $polisia->departamentu->naran ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
