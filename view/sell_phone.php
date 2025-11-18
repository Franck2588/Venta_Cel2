<div class="row">
	<div class="col-md-8 offset-md-2">
		<?php
		if($dataToView["data"]["success"]){
			?>
			<div class="alert alert-success alert-dismissible fade show" role="alert">
				<h4 class="alert-heading">✓ ¡Venta realizada con éxito!</h4>
				<hr>
				<p><strong>Celular vendido:</strong> <?php echo $dataToView["data"]["phone"]["marca"].' '.$dataToView["data"]["phone"]["modelo"]; ?></p>
				<p><strong>Cantidad vendida:</strong> <?php echo $dataToView["data"]["cantidad"]; ?> unidad(es)</p>
				<p><strong>Precio unitario:</strong> $<?php echo number_format($dataToView["data"]["phone"]["precio"], 2); ?></p>
				<p><strong>Total:</strong> <span class="fs-5 text-success">$<?php echo number_format($dataToView["data"]["phone"]["precio"] * $dataToView["data"]["cantidad"], 2); ?></span></p>
				<hr>
				<p><strong>Stock restante:</strong> <span class="badge bg-info"><?php echo $dataToView["data"]["phone"]["stock"]; ?> unidades</span></p>
			</div>
			<?php
		}else{
			?>
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				<h4 class="alert-heading">✗ Error en la venta</h4>
				<hr>
				<p><?php echo $dataToView["data"]["message"]; ?></p>
				<?php if(isset($dataToView["data"]["phone"])): ?>
					<p><strong>Stock disponible:</strong> <?php echo $dataToView["data"]["phone"]["stock"]; ?> unidades</p>
				<?php endif; ?>
			</div>
			<?php
		}
		?>
		<div class="d-grid gap-2">
			<a href="index.php?controller=phone&action=list" class="btn btn-primary">Volver al catálogo</a>
		</div>
	</div>
</div>