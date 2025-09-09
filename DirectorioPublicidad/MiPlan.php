<?php
session_start();
include('MiPlanLogic.php');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleccionar Plan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background-image: url('images/Fondo_navideño2.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            /* Esto asegura que la imagen permanezca fija en su lugar al hacer scroll */
            background-position: center;
            font-family: Arial, sans-serif;
        }

        .plan-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .plan-card {
            width: 300px;
            border-radius: 12px;
            background: rgba(255, 10, 10, 0.7);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2), 0 4px 30px rgba(255, 255, 255, 0.3);
            text-align: center;
            color: #fff;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .plan-card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(255, 255, 255, 0.4);
        }

        .badge {
            padding: 5px 10px;
            border-radius: 10px;
        }

        .badge.bg-success {
            background-color: #28a745;
        }

        .badge.bg-primary {
            background-color: #007bff;
        }

        .btn-primary {
            background-color: #6c63ff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #5548c8;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Selecciona un Plan</h1>
        <form method="POST" action="MiPlan.php" class="plan-container">
            <?php if (count($planes) > 0): ?>
                <?php foreach ($planes as $plan): ?>
                    <div class="card plan-card">
                        <div class="card-body">
                            <div class="plan-header">
                                <!-- Badge para indicar tipo de plan -->
                                <?= $plan['costo'] == 0 ? '<span class="badge bg-success">Gratis</span>' : '<span class="badge bg-primary">Premium</span>' ?>
                            </div>
                            <h3 class="plan-title"><?= htmlspecialchars($plan['nombre']) ?></h3>
                            <p class="plan-description"><?= htmlspecialchars($plan['descripcion']) ?></p>
                            <p><strong>Costo:</strong> <?= $plan['costo'] == 0 ? 'Gratis' : "$" . number_format($plan['costo'], 2) ?></p>
                            <p><strong>Duración:</strong> <?= $plan['duracion'] ?> días</p>
                            <!-- Input de radio para seleccionar plan -->
                            <input type="radio" name="plan_id" value="<?= htmlspecialchars($plan['id']) ?>" required>
                            <label for="plan_<?= $plan['id'] ?>">Seleccionar</label>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary">Confirmar Selección</button>
                </div>
            <?php else: ?>
                <p class="text-center">No hay planes disponibles en este momento.</p>
            <?php endif; ?>
        </form>
    </div>
</body>

</html>