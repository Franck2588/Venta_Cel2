<?php
$producto = $dataToView["data"];
?>

<div class="row mb-3">
	<div class="col-md-12">
		<a href="index.php?controller=phone&action=catalogo" class="btn btn-outline-secondary">
			<i class="bi bi-arrow-left"></i> Volver al Catálogo
		</a>
		<button onclick="verCarrito()" class="btn btn-success float-end">
			<i class="bi bi-cart3"></i> Ver Carrito
			<span id="badge-carrito" class="badge bg-danger" style="display: none;">0</span>
		</button>
	</div>
</div>

<?php if($producto): ?>
<div class="row">
	<div class="col-md-5">
		<div class="card">
			<?php if($producto['imagen']): ?>
				<img src="uploads/<?php echo $producto['imagen']; ?>" class="card-img-top" alt="<?php echo $producto['modelo']; ?>">
			<?php else: ?>
				<div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 400px;">
					<span class="fs-1">Sin imagen</span>
				</div>
			<?php endif; ?>
		</div>
	</div>
	
	<div class="col-md-7">
		<div class="card">
			<div class="card-body">
				<?php if($producto['destacado']): ?>
					<span class="badge bg-warning text-dark mb-3">
						<i class="bi bi-star-fill"></i> Producto Destacado
					</span>
				<?php endif; ?>
				
				<h2 class="card-title mb-3"><?php echo $producto['marca'].' '.$producto['modelo']; ?></h2>
				
				<div class="mb-4">
					<span class="fs-1 text-success fw-bold">$<?php echo number_format($producto['precio'], 2); ?></span>
				</div>
				
				<div class="mb-3">
					<strong>Estado:</strong>
					<?php if($producto['stock'] > 0): ?>
						<span class="badge bg-success fs-6">
							<i class="bi bi-check-circle"></i> Disponible (<?php echo $producto['stock']; ?> unidades)
						</span>
					<?php else: ?>
						<span class="badge bg-danger fs-6">
							<i class="bi bi-x-circle"></i> Agotado
						</span>
					<?php endif; ?>
				</div>
				
				<hr>
				
				<h5><i class="bi bi-clipboard-text"></i> Descripción</h5>
				<p class="text-muted"><?php echo nl2br(htmlspecialchars($producto['descripcion'])); ?></p>
				
				<hr>
				
				<h5><i class="bi bi-phone"></i> Especificaciones Técnicas</h5>
				<table class="table table-borderless">
					<tbody>
						<tr>
							<td><strong><i class="bi bi-display"></i> Pantalla:</strong></td>
							<td><?php echo $producto['pantalla']; ?></td>
						</tr>
						<tr>
							<td><strong><i class="bi bi-gear"></i> Procesador:</strong></td>
							<td><?php echo $producto['procesador']; ?></td>
						</tr>
						<tr>
							<td><strong><i class="bi bi-memory"></i> RAM:</strong></td>
							<td><?php echo $producto['ram']; ?></td>
						</tr>
						<tr>
							<td><strong><i class="bi bi-disc"></i> Almacenamiento:</strong></td>
							<td><?php echo $producto['almacenamiento']; ?></td>
						</tr>
						<tr>
							<td><strong><i class="bi bi-camera"></i> Cámara:</strong></td>
							<td><?php echo $producto['camara']; ?></td>
						</tr>
						<tr>
							<td><strong><i class="bi bi-battery-charging"></i> Batería:</strong></td>
							<td><?php echo $producto['bateria']; ?></td>
						</tr>
						<tr>
							<td><strong><i class="bi bi-laptop"></i> Sistema Operativo:</strong></td>
							<td><?php echo $producto['sistema_operativo']; ?></td>
						</tr>
					</tbody>
				</table>
				
				<hr>
				
				<?php if($producto['stock'] > 0): ?>
					<div class="d-grid gap-2">
						<button onclick="agregarAlCarrito(<?php echo htmlspecialchars(json_encode($producto)); ?>)" class="btn btn-success btn-lg">
							<i class="bi bi-cart-plus"></i> Agregar al Carrito
						</button>
					</div>
				<?php else: ?>
					<div class="alert alert-warning">
						<strong><i class="bi bi-exclamation-triangle"></i> Producto Agotado</strong><br>
						Este producto no está disponible actualmente.
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
<?php else: ?>
<div class="alert alert-danger">
	Producto no encontrado.
</div>
<?php endif; ?>

<script>
// Carrito en localStorage
let carrito = JSON.parse(localStorage.getItem('carrito_phonestore') || '[]');

function actualizarBadgeCarrito(){
	const badge = document.getElementById('badge-carrito');
	const totalItems = carrito.reduce((sum, item) => sum + item.cantidad, 0);
	
	if(totalItems > 0){
		badge.textContent = totalItems;
		badge.style.display = 'inline-block';
	} else {
		badge.style.display = 'none';
	}
	
	localStorage.setItem('carrito_phonestore', JSON.stringify(carrito));
}

function agregarAlCarrito(producto){
	const indexExistente = carrito.findIndex(item => item.id === producto.id);
	
	if(indexExistente >= 0){
		if(carrito[indexExistente].cantidad < producto.stock){
			carrito[indexExistente].cantidad++;
			alert('✓ Cantidad actualizada en el carrito');
		} else {
			alert('⚠️ No hay más stock disponible');
			return;
		}
	} else {
		carrito.push({
			id: producto.id,
			modelo: producto.modelo,
			marca: producto.marca,
			precio: parseFloat(producto.precio),
			imagen: producto.imagen,
			stock: producto.stock,
			cantidad: 1
		});
		alert('✓ Producto agregado al carrito exitosamente');
	}
	
	actualizarBadgeCarrito();
}

function verCarrito(){
	window.location.href = 'index.php?controller=carrito&action=ver';
}

document.addEventListener('DOMContentLoaded', function(){
	actualizarBadgeCarrito();
});
</script>