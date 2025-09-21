<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reporte 5: Buscar Superhéroes</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f9;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      margin: 0;
      padding: 40px;
    }

    .container {
      text-align: center;
      width: 90%;
      max-width: 900px;
    }

    h1 {
      font-size: 32px;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    .form-container {
      margin-bottom: 30px;
    }

    .form-container input,
    .form-container button {
      padding: 10px 15px;
      font-size: 16px;
      border-radius: 5px;
      margin: 10px 5px;
      border: 1px solid #ccc;
    }

    .form-container button {
      background-color: #3498db;
      color: white;
      border: none;
      cursor: pointer;
    }

    .form-container button:hover {
      background-color: #2980b9;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #2c3e50;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #f1f1f1;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Reporte 5: Buscar Superhéroes</h1>

    <!-- Formulario de búsqueda -->
    <div class="form-container">
      <form action="<?= base_url('reporte/reporte5') ?>" method="post">
        <label for="search">Nombre del superhéroe:</label>
        <input type="text" id="search" name="search" value="<?= esc($search ?? '') ?>" placeholder="Ej: Batman" required>
        <button type="submit"><i class="fas fa-search"></i> Buscar</button>
      </form>
    </div>

    <!-- Mostrar resultados -->
    <?php if (!empty($heroes)): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Alias</th>
            <th>Poderes</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($heroes as $hero): ?>
            <tr>
              <td><?= $hero['id'] ?></td>
              <td><?= $hero['superhero_name'] ?></td>
              <td><?= $hero['full_name'] ?></td>
              <td><?= $hero['powers'] ?></td>
              <td>
                <a href="<?= base_url('superheroes/print/'.$hero['id']) ?>" target="_blank" 
                   style="color:#3498db;text-decoration:none">
                  <i class="fas fa-print"></i> Imprimir
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php elseif (isset($search)): ?>
      <p>No se encontraron superhéroes con ese nombre.</p>
    <?php endif; ?>
  </div>
</body>
</html>
