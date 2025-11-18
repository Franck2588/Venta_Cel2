<div class="row justify-content-center">
	<div class="col-md-8">
		<?php if(isset($dataToView["data"]["exito"]) && $dataToView["data"]["exito"]): ?>
			<!-- Compra Exitosa -->
			<div class="card shadow-lg border-success">
				<div class="card-header bg-success text-white text-center">
					<h3 class="mb-0"><i class="bi bi-check-circle-fill"></i> ¡Compra Realizada Exitosamente!</h3>
				</div>
				<div class="card-body">
					<div class="text-center mb-4">
						<i class="bi bi-check-circle" style="font-size: 5rem; color: #10b981;"></i>
						<h4 class="text-success mt-3">Pedido Confirmado</h4>
						<p class="text-muted">Tu compra ha sido procesada correctamente</p>
					</div>
					
					<hr>
					
					<div class="row mb-3">
						<div class="col-md-6">
							<p><strong>Número de Venta:</strong></p>
							<h5 class="text-primary">#<?php echo str_pad($dataToView["data"]["venta_id"], 6, '0', STR_PAD_LEFT); ?></h5>
						</div>
						<div class="col-md-6 text-end">
							<p><strong>Total Pagado:</strong></p>
							<h4 class="text-success">$<?php echo number_format($dataToView["data"]["total"], 2); ?></h4>
						</div>
					</div>
					
					<hr>
					
					<h5><i class="bi bi-box-seam"></i> Productos Comprados:</h5>
					<div class="table-responsive">
						<table class="table table-hover">
							<thead class="table-light">
								<tr>
									<th>Producto</th>
									<th class="text-center">Cantidad</th>
									<th class="text-end">Precio Unit.</th>
									<th class="text-end">Subtotal</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach($dataToView["data"]["productos"] as $producto): ?>
								<tr>
									<td>
										<strong><?php echo $producto['marca']; ?></strong><br>
										<small class="text-muted"><?php echo $producto['modelo']; ?></small>
									</td>
									<td class="text-center">
										<span class="badge bg-info"><?php echo $producto['cantidad']; ?></span>
									</td>
									<td class="text-end">$<?php echo number_format($producto['precio_unitario'], 2); ?></td>
									<td class="text-end"><strong>$<?php echo number_format($producto['subtotal'], 2); ?></strong></td>
								</tr>
								<?php endforeach; ?>
							</tbody>
							<tfoot class="table-light">
								<tr>
									<th colspan="3" class="text-end">Total:</th>
									<th class="text-end text-success">$<?php echo number_format($dataToView["data"]["total"], 2); ?></th>
								</tr>
							</tfoot>
						</table>
					</div>
					
					<hr>
					
					<div class="alert alert-info">
						<h6 class="alert-heading"><i class="bi bi-envelope"></i> Confirmación Enviada</h6>
						<p class="mb-0">Hemos enviado los detalles de tu compra a tu correo electrónico.</p>
					</div>
					
					<div class="d-grid gap-2 d-md-flex justify-content-md-between">
						<a href="index.php?controller=phone&action=catalogo" class="btn btn-outline-primary">
							<i class="bi bi-arrow-left"></i> Seguir Comprando
						</a>
						<a href="index.php?controller=carrito&action=misCompras" class="btn btn-primary">
							Ver Mis Compras <i class="bi bi-arrow-right"></i>
						</a>
					</div>
				</div>
			</div>
			
		<?php else: ?>
			<!-- Error en la Compra -->
			<div class="card shadow-lg border-danger">
				<div class="card-header bg-danger text-white text-center">
					<h3 class="mb-0"><i class="bi bi-x-circle-fill"></i> Error al Procesar la Compra</h3>
				</div>
				<div class="card-body">
					<div class="text-center mb-4">
						<i class="bi bi-x-circle" style="font-size: 5rem; color: #ef4444;"></i>
						<h4 class="text-danger mt-3">No se pudo completar la compra</h4>
					</div>
					
					<div class="alert alert-danger">
						<strong>Motivo:</strong> <?php echo $dataToView["data"]["mensaje"] ?? 'Error desconocido'; ?>
					</div>
					
					<p class="text-muted">
						Por favor, verifica que:
					</p>
					<ul class="text-muted">
						<li>Los productos tengan stock disponible</li>
						<li>El carrito no esté vacío</li>
						<li>Tu sesión esté activa</li>
					</ul>
					
					<hr>
					
					<div class="d-grid gap-2 d-md-flex justify-content-md-between">
						<a href="index.php?controller=carrito&action=ver" class="btn btn-outline-danger">
							<i class="bi bi-arrow-left"></i> Volver al Carrito
						</a>
						<a href="index.php?controller=phone&action=catalogo" class="btn btn-primary">
							Ir al Catálogo
						</a>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>

<script>
// Limpiar carrito si la compra fue exitosa
<?php if(isset($dataToView["data"]["exito"]) && $dataToView["data"]["exito"]): ?>
	localStorage.removeItem('carrito_phonestore');
	console.log('Carrito limpiado después de compra exitosa');
<?php endif; ?>
</script>