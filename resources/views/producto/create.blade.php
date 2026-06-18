<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow-sm" style="max-width: 600px;">
        <h2 class="mb-4">Nuevo Producto</h2>

        <form action="{{ route('producto.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Código del Producto</label>
                <input type="text" name="codigo" class="form-control" required placeholder="Ej: PROD-001">
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" required placeholder="Nombre del producto">
            </div>

            <div class="mb-3">
                <label class="form-label">Precio ($)</label>
                <input type="number" step="0.01" name="precio" class="form-control" required placeholder="0.00">
            </div>

            <div class="mb-3">
                <label class="form-label">Cantidad (Stock)</label>
                <input type="number" name="cantidad" class="form-control" required placeholder="0">
            </div>

            <div class="mb-3">
                <label class="form-label">Categoría</label>
                <input type="text" name="categoria" class="form-control" required placeholder="Ej: Electrónica">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('producto.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-success">Guardar Producto</button>
            </div>
        </form>
    </div>
</body>
</html>