<div class="row">
	<div class="col-md-12 text-right">
		<a href="index.php?controller=phone&action=edit" class="btn btn-outline-primary">
			<i class="bi bi-plus-circle"></i> Agregar Celular
		</a>
		<hr/>
	</div>
	<?php
	if(count($dataToView["data"])>0){
		foreach($dataToView["data"] as $phone){
			?>
			<div class="col-md-4 mb-4">
				<div class="card h-100">
					<?php if($phone['imagen']): ?>
						<img src="uploads/<?php echo $phone['imagen']; ?>" class="card-img-top" alt="<?php echo $phone['modelo']; ?>" style="height: 250px; object-fit: cover;">
					<?php else: ?>
						<div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 250px;">
							<span>Sin imagen</span>
						</div>
					<?php endif; ?>
					<div class="card-body">
						<?php if($phone['destacado']): ?>
							<span class="badge bg-warning text-dark mb-2">
								<i class="bi bi-star-fill"></i> Destacado
							</span>
						<?php endif; ?>
						<h5 class="card-title"><?php echo $phone['marca'].' '.$phone['modelo']; ?></h5>
						<p class="card-text text-muted small"><?php echo substr($phone['descripcion'], 0, 100); ?>...</p>
						<ul class="list-unstyled small">
							<li><strong><i class="bi bi-currency-dollar"></i> Precio:</strong> $<?php echo number_format($phone['precio'], 2); ?></li>
							<li>
								<strong><i class="bi bi-box-seam"></i> Stock:</strong> 
								<span class="badge <?php echo $phone['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
									<?php echo $phone['stock']; ?> unidades
								</span>
							</li>
							<li><strong><i class="bi bi-display"></i> Pantalla:</strong> <?php echo $phone['pantalla']; ?></li>
							<li><strong><i class="bi bi-memory"></i> RAM:</strong> <?php echo $phone['ram']; ?></li>
							<li><strong><i class="bi bi-disc"></i> Almacenamiento:</strong> <?php echo $phone['almacenamiento']; ?></li>
						</ul>
					</div>
					<div class="card-footer bg-transparent">
						<?php if($phone['stock'] > 0): ?>
							<a href="index.php?controller=phone&action=confirmSell&id=<?php echo $phone['id']; ?>" class="btn btn-sm btn-success">
								<i class="bi bi-cart-check"></i> Vender
							</a>
						<?php else: ?>
							<button class="btn btn-sm btn-secondary" disabled>
								Sin Stock
							</button>
						<?php endif; ?>
						<a href="index.php?controller=phone&action=edit&id=<?php echo $phone['id']; ?>" class="btn btn-sm btn-primary">
							<i class="bi bi-pencil"></i> Editar
						</a>
						<a href="index.php?controller=phone&action=confirmDelete&id=<?php echo $phone['id']; ?>" class="btn btn-sm btn-danger">
							<i class="bi bi-trash"></i> Eliminar
						</a>
					</div>
				</div>
			</div>
			<?php
		}
	}else{
		?>
		<div class="alert alert-info">
			<i class="bi bi-info-circle"></i> Actualmente no existen celulares en el catálogo.
		</div>
		<?php
	}
	?>
</div>