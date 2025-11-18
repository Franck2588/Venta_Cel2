<div class="row">
	<div class="col-md-8 offset-md-2">
		<div class="card">
			<div class="card-header bg-success text-white">
				<h5 class="mb-0">🛒 Venta de Celular</h5>
			</div>
			<div class="card-body">
				<?php if($dataToView["data"]["stock"] > 0): ?>
					<div class="alert alert-info">
						<h5>¿Confirma que desea vender este celular?</h5>
					</div>
					
					<div class="row mb-4">
						<div class="col-md-4">
							<?php if($dataToView["data"]["imagen"]): ?>
								<img src="uploads/<?php echo $dataToView["data"]["imagen"]; ?>" class="img-fluid rounded" alt="<?php echo $dataToView["data"]["modelo"]; ?>">
							<?php else: ?>
								<div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 150px;">
									<span>Sin imagen</span>
								</div>
							<?php endif; ?>
						</div>
						<div class="col-md-8">
							<h4><?php echo $dataToView["data"]["marca"].' '.$dataToView["data"]["modelo"]; ?></h4>
							<ul class="list-unstyled">
								<li><strong>Precio:</strong> <span class="text-success fs-5">$<?php echo number_format($dataToView["data"]["precio"], 2); ?></span></li>
								<li><strong>Stock disponible:</strong> <span class="badge bg-success"><?php echo $dataToView["data"]["stock"]; ?> unidades</span></li>
								<li><strong>Pantalla:</strong> <?php echo $dataToView["data"]["pantalla"]; ?></li>
								<li><strong>RAM:</strong> <?php echo $dataToView["data"]["ram"]; ?> | <strong>Almacenamiento:</strong> <?php echo $dataToView["data"]["almacenamiento"]; ?></li>
							</ul>
						</div>
					</div>

					<form class="form" action="index.php?controller=phone&action=sell" method="POST">
						<input type="hidden" name="id" value="<?php echo $dataToView["data"]["id"]; ?>" />
						
						<div class="form-group mb-3">
							<label for="cantidad" class="form-label"><strong>Cantidad a vender:</strong></label>
							<input type="number" class="form-control" id="cantidad" name="cantidad" value="1" min="1" max="<?php echo $dataToView["data"]["stock"]; ?>" required />
							<small class="text-muted">Máximo disponible: <?php echo $dataToView["data"]["stock"]; ?> unidades</small>
						</div>

						<div class="d-grid gap-2 d-md-flex justify-content-md-end">
							<a class="btn btn-outline-secondary" href="index.php?controller=phone&action=list">Cancelar</a>
							<button type="submit" class="btn btn-success">✓ Confirmar Venta</button>
						</div>
					</form>
				<?php else: ?>
					<div class="alert alert-danger">
						<strong>¡Sin stock disponible!</strong> No se puede vender este celular.
					</div>
					<a class="btn btn-outline-primary" href="index.php?controller=phone&action=list">Volver al catálogo</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>