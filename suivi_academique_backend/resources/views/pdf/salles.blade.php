<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des Salles</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
        }
        .disponible {
            background-color: #28a745;
            color: white;
        }
        .occupée {
            background-color: #dc3545;
            color: white;
        }
        .maintenance {
            background-color: #ffc107;
            color: black;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>Liste des Salles</h1>
    <p>Date de génération : {{ date('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre d'élèves</th>
                <th>Statut</th>
                <th>Date de création</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salles as $salle)
            <tr>
                <td>{{ $salle->num_salle }}</td>
                <td>{{ $salle->contenance }}</td>
                <td>
                    <span class="badge {{ $salle->statut }}">
                        {{ ucfirst($salle->statut) }}
                    </span>
                </td>
                <td>{{ $salle->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total : {{ count($salles) }} salle(s)</p>
        <p>Document généré automatiquement par le système</p>
    </div>
</body>
</html>
