<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta</title>
</head>
<body>
    <h1>Boleta de Calificaciones</h1>
    <hr>
    <h5>Nombre: {{ $nombre }}</h5>
    <hr>
    <table border="1">
        <tr>
            <th>Materia</th>
            <th>Calificacion</th>
            <th>Estatus</th>
        </tr>
        @foreach ($calificaciones as $index => $c)
          <tr>
            <td>Materia{{ $index +1}}</td>
            <td>{{ $c }}</td>
            <td>
                @if($c>5)
                   Aprobado
                @else
                   Reprobado
                @endif
            </td>
          </tr>

        @endforeach
    </table>
    
</body>
</html>