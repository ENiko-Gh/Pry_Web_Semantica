<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Perfil del Médico - Clínica Salud Integral</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        h1 {
            color: #007bff;
            text-align: center;
            margin-bottom: 20px;
        }

        h2 {
            color: #333;
            margin-top: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        p {
            margin: 8px 0;
            line-height: 1.6;
        }

        .label {
            font-weight: bold;
            color: #495057;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>🏥 Bienvenido a la aplicación de citas médicas</h1>

        <h2>Perfil del Médico</h2>
        <p><span class="label">Nombre:</span> {{ $doctor->name }}</p>
        <p><span class="label">Email:</span> {{ $doctor->email }}</p>
        <p><span class="label">Especialidad:</span> {{ $doctor->specialty ?? 'General' }}</p>
        <p><span class="label">Teléfono:</span> {{ $doctor->phone }}</p>
        <p><span class="label">Afiliación:</span> {{ $doctor->name_afiliation ?? 'Clínica Central' }}</p>
    </div>
</body>

</html>