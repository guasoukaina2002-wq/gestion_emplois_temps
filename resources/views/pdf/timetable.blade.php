<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emploi du Temps</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 11px;
            color: #000;
        }
        
        .header-box {
            border: 1px solid #ddd;
            width: 100%;
            margin-bottom: 20px;
            table-layout: fixed;
            border-collapse: collapse;
        }
        
        .header-box td {
            padding: 10px;
            vertical-align: middle;
            text-align: center;
        }
        
        .header-box .logo-cmc {
            width: 25%;
            border-right: 1px solid #ddd;
        }
        
        .header-box .title-center {
            width: 50%;
        }
        
        .header-box .title-center h1 {
            color: #4a4a4a;
            font-size: 18px;
            margin: 0;
            margin-bottom: 5px;
            font-weight: normal;
        }
        
        .header-box .title-center h2 {
            font-size: 14px;
            margin: 0;
            font-weight: normal;
        }
        
        .header-box .logo-ofppt {
            width: 25%;
            border-left: 1px solid #ddd;
        }
        
        .header-box img {
            max-height: 70px;
        }

        .info-bar {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
            font-size: 13px;
        }

        .info-bar td {
            font-weight: bold;
        }

        .info-left {
            text-align: left;
            width: 33%;
        }

        .info-center {
            text-align: center;
            width: 34%;
        }

        .info-right {
            text-align: right;
            width: 33%;
        }

        .grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            table-layout: fixed;
        }

        .grid-table th, .grid-table td {
            border: 1px solid #ccc;
            text-align: center;
        }

        .grid-table th {
            color: white;
            padding: 10px 5px;
            font-size: 12px;
        }

        .th-corner {
            background-color: #2F99B7; /* Teal from screenshot */
        }

        .th-time {
            background-color: #179EBE; /* Bright cyan/teal */
        }

        .time-range {
            display: inline-block;
            width: 100%;
        }

        .time-start {
            float: left;
        }

        .time-end {
            float: right;
        }

        .grid-table td.day-cell {
            font-weight: bold;
            background-color: #F8F9FA;
            padding: 15px 5px;
            text-transform: capitalize;
        }

        .grid-table td.seance-cell {
            padding: 6px;
            vertical-align: middle;
            color: white;
            background-color: #4A72B4; /* Blue from screenshot */
            font-size: 10px;
            font-weight: bold;
        }

        .grid-table td.empty-cell {
            color: #000;
        }
    </style>
</head>
<body>

    <table class="header-box">
        <tr>
            <td class="logo-cmc">
                <img src="data:image/png;base64,{{ $cmcLogo }}" alt="CMC">
            </td>
            <td class="title-center">
                <h1>مكتب التكوين المهني و إنعاش الشغل</h1>
                <h2>Office de la formation professionnelle et<br>de la promotion du travail</h2>
            </td>
            <td class="logo-ofppt">
                <img src="data:image/png;base64,{{ $ofpptLogo }}" alt="OFPPT">
            </td>
        </tr>
    </table>

    <table class="info-bar">
        <tr>
            <td class="info-left">{{ $titre }}</td>
            <td class="info-center">Masse Horaire Hebdomadaire : {{ $totalHours }}h</td>
            <td class="info-right">Année de Formation : {{ $annee }}</td>
        </tr>
    </table>

    <table class="grid-table">
        <thead>
            <tr>
                <th class="th-corner" style="width: 16%;">Jour / Horaire</th>
                <th class="th-time" style="width: 21%;">
                    <div class="time-range"><span class="time-start">08:30</span><span class="time-end">11:00</span></div>
                </th>
                <th class="th-time" style="width: 21%;">
                    <div class="time-range"><span class="time-start">11:00</span><span class="time-end">13:30</span></div>
                </th>
                <th class="th-time" style="width: 21%;">
                    <div class="time-range"><span class="time-start">13:30</span><span class="time-end">16:00</span></div>
                </th>
                <th class="th-time" style="width: 21%;">
                    <div class="time-range"><span class="time-start">16:00</span><span class="time-end">18:30</span></div>
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach(['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'] as $jour)
                <tr>
                    <td class="day-cell">{{ $jour }}</td>
                    @for($c = 1; $c <= 4; $c++)
                        @php $seance = $grid[$jour][$c]; @endphp
                        @if($seance)
                            <td class="seance-cell">
                                @if($type === 'groupe')
                                    FORMATEUR : {{ strtoupper($seance->formateur->nom) }} {{ strtoupper($seance->formateur->prenom) }}<br>
                                    SALLE : {{ $seance->salle->code }}
                                @elseif($type === 'formateur')
                                    {{ strtoupper($seance->groupe->code) }}<br>
                                    SALLE : {{ $seance->salle->code }}
                                @elseif($type === 'salle')
                                    {{ strtoupper($seance->groupe->code) }}<br>
                                    FORMATEUR : {{ strtoupper($seance->formateur->nom) }} {{ strtoupper($seance->formateur->prenom) }}
                                @endif
                            </td>
                        @else
                            <td class="empty-cell">-</td>
                        @endif
                    @endfor
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
