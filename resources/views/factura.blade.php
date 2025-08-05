<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura</title>
</head>
<body>
    <h1>Formulario de Factura</h1>
    <form method="POST" action="/factura">
        @csrf
        <label>Nombre del Cliente:</label><br>
        <input type="text" name="cliente" required><br><br>

        <label>Nombre del Producto:</label><br>
        <input type="text" name="producto" required><br><br>

        <label>Cantidad:</label><br>
        <input type="number" name="cantidad" required min="1"><br><br>

        <label>Precio Unitario:</label><br>
        <input type="number" name="precio" required step="0.01" min="0"><br><br>

        <label>IVA (%):</label><br>
        <input type="number" name="iva" step="0.01" placeholder="12"><br><br>

        <button type="submit">Calcular</button>
    </form>

    @if(isset($resultado))
        <h2>Resultado</h2>
        <p><strong>Cliente:</strong> {{ $resultado['cliente'] }}</p>
        <p><strong>Producto:</strong> {{ $resultado['producto'] }}</p>
        <p><strong>Cantidad:</strong> {{ $resultado['cantidad'] }}</p>
        <p><strong>Precio unitario:</strong> ${{ number_format($resultado['precio'], 2) }}</p>
        <p><strong>Subtotal:</strong> ${{ number_format($resultado['subtotal'], 2) }}</p>
        <p><strong>IVA ({{ $resultado['iva'] }}%):</strong> ${{ number_format($resultado['valor_iva'], 2) }}</p>
        <p><strong>Total a pagar:</strong> ${{ number_format($resultado['total'], 2) }}</p>
    @endif
</body>
</html>
