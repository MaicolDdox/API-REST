<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Bienvenida</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f6f6f6, #f3f3f4);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #767676;
            font-family: 'Poppins', sans-serif;
        }
        .card-dashboard {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-dashboard:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        }
        .btn-main {
            background-color: #3b3a3a;
            color: #fdfdfd;
            font-weight: 600;
            padding: 12px 28px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-main:hover {
            background-color: #3f4041;
            color: #fff;
            transform: scale(1.05);
        }
        .icon {
            font-size: 60px;
            color: #5f5e5e;
            margin-bottom: 20px;
        }
        h1 {
            font-weight: 700;
        }
        p {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card-dashboard">
                    <i class="bi bi-clipboard2-pulse icon"></i>
                    <h1 class="mb-3">Bienvenido al Panel de Citas</h1>
                    <p class="mb-4">Administra tus citas médicas fácilmente desde este panel.  
                    Consulta, crea o gestiona todas tus citas en un solo lugar.</p>

                    <a href="{{ route('web.quotes.index') }}" class="btn btn-main shadow">
                        <i class="bi bi-journal-text me-2"></i> Ver Citas
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
