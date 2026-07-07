<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CRUD Productos</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-4">
  <h2 class="mb-4">📦 Gestión de Productos</h2>

  <!-- FORMULARIO -->
  <div class="card mb-4">
    <div class="card-body">
      <input type="hidden" id="id">
      <div class="row g-2">
        <div class="col-md-3">
          <input type="text" id="codigo" class="form-control" placeholder="Código">
        </div>
        <div class="col-md-3">
          <input type="text" id="producto" class="form-control" placeholder="Nombre del producto">
        </div>
        <div class="col-md-2">
          <input type="number" id="precio" class="form-control" placeholder="Precio" min="0.01" step="0.01">
        </div>
        <div class="col-md-2">
          <input type="number" id="cantidad" class="form-control" placeholder="Cantidad" min="0">
        </div>
        <div class="col-md-2 d-grid gap-1">
          <button class="btn btn-primary" onclick="guardarProducto()">Guardar</button>
          <button class="btn btn-secondary btn-sm" onclick="limpiarForm()">Limpiar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- BUSCADOR -->
  <div class="input-group mb-3">
    <input type="text" id="buscador" class="form-control" placeholder="Buscar por código o nombre...">
    <button class="btn btn-outline-secondary" onclick="buscarProducto()">Buscar</button>
    <button class="btn btn-outline-primary"   onclick="ListarProductos()">Ver todos</button>
  </div>

  <!-- TABLA -->
  <table class="table table-bordered table-hover bg-white">
    <thead class="table-dark">
      <tr>
        <th>ID</th><th>Código</th><th>Producto</th>
        <th>Precio</th><th>Cantidad</th><th>Acciones</th>
      </tr>
    </thead>
    <tbody id="tbody"></tbody>
  </table>
</div>

<script src="script.js?v=2"></script>
</body>
</html>

