<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos</title>
</head>
<body>
    <table>
      <thead>
        <tr>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Numero de Control</th>
        </tr>
      </thead>
      <tbody>
        <tr>
            <th>{{ $nombre }}</th>
            <th>{{ $edad }}</th>
            <th>{{ $numero_control }}</th>
        </tr>
      </tbody>
    </table>
</body>
</html>