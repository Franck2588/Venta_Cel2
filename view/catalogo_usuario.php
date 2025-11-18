<?php
$productos = $dataToView["data"]["productos"] ?? [];
$marcas = $dataToView["data"]["marcas"] ?? [];
$filtroActual = $dataToView["data"]["filtro_actual"] ?? [];
?>

<div class="row mb-4">
	<div class="col-md-12">
		<!-- Barra de navegación superior -->
		<div class="d-flex justify-content-between align-items-center mb-3">
			<div>
				<a href="index.php?controller=usuario&action=perfil" class="btn btn-outline-primary">
					<i class="bi bi-person-circle"></i> Mi Perfil
				</a>
				<a href="index.php?controller=carrito&action=misCompras" class="btn btn-outline-info">
					<i class="bi bi-bag-check"></i> Mis Compras
				</a>
			</div>
			<div>
				<button onclick="verCarrito()" class="btn btn-success position-relative">
					<i class="bi bi-cart3"></i> Ver Carrito
					<span id="badge-carrito" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none;">
						0
					</span>
				</button>
				<a href="index.php?controller=usuario&action=cerrarSesion" class="btn btn-outline-danger">
					Cerrar Sesión
				</a>
			</div>
		</div>
		<hr/>
	</div>
</div>

<!-- Filtros y Búsqueda -->
<div class="row mb-4">
	<div class="col-md-12">
		<div class="card">
			<div class="card-body">
				<form method="GET" action="index.php" class="row g-3">
					<input type="hidden" name="controller" value="phone">
					<input type="hidden" name="action" value="catalogo">
					
					<div class="col-md-4">
						<label class="form-label"><i class="bi bi-search"></i> Buscar</label>
						<input type="text" name="busqueda" class="form-control" placeholder="Buscar por modelo o marca..." value="<?php echo htmlspecialchars($filtroActual['busqueda'] ?? ''); ?>">
					</div>
					
					<div class="col-md-3">
						<label class="form-label"><i class="bi bi-tag"></i> Marca</label>
						<select name="marca" class="form-control">
							<option value="todas">Todas las marcas</option>
							<?php foreach($marcas as $marca): ?>
								<option value="<?php echo htmlspecialchars($marca); ?>" <?php echo ($filtroActual['marca'] ?? '') === $marca ? 'selected' : ''; ?>>
									<?php echo htmlspecialchars($marca); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					
					<div class="col-md-3">
						<label class="form-label"><i class="bi bi-currency-dollar"></i> Ordenar por Precio</label>
						<select name="orden" class="form-control">
							<option value="">Sin orden</option>
							<option value="asc" <?php echo ($filtroActual['orden'] ?? '') === 'asc' ? 'selected' : ''; ?>>Menor a Mayor</option>
							<option value="desc" <?php echo ($filtroActual['orden'] ?? '') === 'desc' ? 'selected' : ''; ?>>Mayor a Menor</option>
						</select>
					</div>
					
					<div class="col-md-2 d-flex align-items-end">
						<button type="submit" class="btn btn-primary w-100">Filtrar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Catálogo de Productos -->
<div class="row">
	<?php if(count($productos) > 0): ?>
		<?php foreach($productos as $producto): ?>
		<div class="col-md-4 mb-4">
			<div class="card h-100 producto-card">
				<?php if($producto['imagen']): ?>
					<img src="uploads/<?php echo $producto['imagen']; ?>" class="card-img-top" alt="<?php echo $producto['modelo']; ?>" style="height: 250px; object-fit: cover;">
				<?php else: ?>
					<div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 250px;">
						<span>Sin imagen</span>
					</div>
				<?php endif; ?>
				
				<div class="card-body">
					<?php if($producto['destacado']): ?>
						<span class="badge bg-warning text-dark mb-2"><i class="bi bi-star-fill"></i> Destacado</span>
					<?php endif; ?>
					
					<h5 class="card-title"><?php echo $producto['marca'].' '.$producto['modelo']; ?></h5>
					<p class="card-text text-muted small"><?php echo substr($producto['descripcion'], 0, 80); ?>...</p>
					
					<div class="mb-2">
						<span class="fs-4 text-success fw-bold">$<?php echo number_format($producto['precio'], 2); ?></span>
					</div>
					
					<ul class="list-unstyled small mb-3">
						<li><strong><i class="bi bi-phone"></i> Pantalla:</strong> <?php echo $producto['pantalla']; ?></li>
						<li><strong><i class="bi bi-memory"></i> RAM:</strong> <?php echo $producto['ram']; ?></li>
						<li><strong><i class="bi bi-disc"></i> Almacenamiento:</strong> <?php echo $producto['almacenamiento']; ?></li>
						<li>
							<strong><i class="bi bi-box-seam"></i> Stock:</strong> 
							<?php if($producto['stock'] > 0): ?>
								<span class="badge bg-success"><?php echo $producto['stock']; ?> disponibles</span>
							<?php else: ?>
								<span class="badge bg-danger">Agotado</span>
							<?php endif; ?>
						</li>
					</ul>
				</div>
				
				<div class="card-footer bg-transparent">
					<div class="d-grid gap-2">
						<a href="index.php?controller=phone&action=detalle&id=<?php echo $producto['id']; ?>" class="btn btn-outline-primary btn-sm">
							Ver Detalles
						</a>
						<?php if($producto['stock'] > 0): ?>
							<button onclick="agregarAlCarrito(<?php echo htmlspecialchars(json_encode($producto)); ?>)" class="btn btn-success btn-sm">
								<i class="bi bi-cart-plus"></i> Agregar al Carrito
							</button>
						<?php else: ?>
							<button class="btn btn-secondary btn-sm" disabled>
								Sin Stock
							</button>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	<?php else: ?>
		<div class="col-md-12">
			<div class="alert alert-info text-center">
				<h5>No se encontraron productos con los filtros seleccionados</h5>
				<a href="index.php?controller=phone&action=catalogo" class="btn btn-primary mt-2">Ver todos los productos</a>
			</div>
		</div>
	<?php endif; ?>
</div>

<style>
.producto-card {
	transition: all 0.3s ease;
}

.producto-card:hover {
	transform: translateY(-10px);
	box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}
</style>

<!-- Script del Carrito con LocalStorage -->
<script>
// Inicializar carrito desde localStorage
let carrito = JSON.parse(localStorage.getItem('carrito_phonestore') || '[]');

// Actualizar badge del carrito
function actualizarBadgeCarrito(){
	const badge = document.getElementById('badge-carrito');
	const totalItems = carrito.reduce((sum, item) => sum + item.cantidad, 0);
	
	if(totalItems > 0){
		badge.textContent = totalItems;
		badge.style.display = 'inline-block';
	} else {
		badge.style.display = 'none';
	}
	
	// Guardar en localStorage
	localStorage.setItem('carrito_phonestore', JSON.stringify(carrito));
}

// Agregar producto al carrito
function agregarAlCarrito(producto){
	// Verificar si el producto ya está en el carrito
	const indexExistente = carrito.findIndex(item => item.id === producto.id);
	
	if(indexExistente >= 0){
		// Incrementar cantidad si ya existe
		if(carrito[indexExistente].cantidad < producto.stock){
			carrito[indexExistente].cantidad++;
			alert('✓ Cantidad actualizada en el carrito');
		} else {
			alert('⚠️ No hay más stock disponible de este producto');
			return;
		}
	} else {
		// Agregar nuevo producto
		carrito.push({
			id: producto.id,
			modelo: producto.modelo,
			marca: producto.marca,
			precio: parseFloat(producto.precio),
			imagen: producto.imagen,
			stock: producto.stock,
			cantidad: 1
		});
		alert('✓ Producto agregado al carrito');
	}
	
	actualizarBadgeCarrito();
}

// Ver carrito
function verCarrito(){
	window.location.href = 'index.php?controller=carrito&action=ver';
}

// Inicializar al cargar la página
document.addEventListener('DOMContentLoaded', function(){
	actualizarBadgeCarrito();
});
</script>