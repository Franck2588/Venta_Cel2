<?php
$id = $modelo = $marca = $precio = $imagen = $stock = $pantalla = $procesador = $ram = $almacenamiento = $camara = $bateria = $sistema_operativo = $descripcion = "";
$destacado = 0;

if(isset($dataToView["data"]["id"])) $id = $dataToView["data"]["id"];
if(isset($dataToView["data"]["modelo"])) $modelo = $dataToView["data"]["modelo"];
if(isset($dataToView["data"]["marca"])) $marca = $dataToView["data"]["marca"];
if(isset($dataToView["data"]["precio"])) $precio = $dataToView["data"]["precio"];
if(isset($dataToView["data"]["imagen"])) $imagen = $dataToView["data"]["imagen"];
if(isset($dataToView["data"]["stock"])) $stock = $dataToView["data"]["stock"];
if(isset($dataToView["data"]["pantalla"])) $pantalla = $dataToView["data"]["pantalla"];
if(isset($dataToView["data"]["procesador"])) $procesador = $dataToView["data"]["procesador"];
if(isset($dataToView["data"]["ram"])) $ram = $dataToView["data"]["ram"];
if(isset($dataToView["data"]["almacenamiento"])) $almacenamiento = $dataToView["data"]["almacenamiento"];
if(isset($dataToView["data"]["camara"])) $camara = $dataToView["data"]["camara"];
if(isset($dataToView["data"]["bateria"])) $bateria = $dataToView["data"]["bateria"];
if(isset($dataToView["data"]["sistema_operativo"])) $sistema_operativo = $dataToView["data"]["sistema_operativo"];
if(isset($dataToView["data"]["descripcion"])) $descripcion = $dataToView["data"]["descripcion"];
if(isset($dataToView["data"]["destacado"])) $destacado = $dataToView["data"]["destacado"];

?>
<div class="row">
	<?php
	if(isset($_GET["response"]) and $_GET["response"] === true){
		?>
		<div class="alert alert-success">
			Operación realizada correctamente. <a href="index.php?controller=phone&action=list">Volver al catálogo</a>
		</div>
		<?php
	}
	?>
	<form class="form" action="index.php?controller=phone&action=save" method="POST" enctype="multipart/form-data">
		<input type="hidden" name="id" value="<?php echo $id; ?>" />
		
		<div class="row">
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>Modelo</label>
					<input class="form-control" type="text" name="modelo" value="<?php echo $modelo; ?>" required />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>Marca</label>
					<input class="form-control" type="text" name="marca" value="<?php echo $marca; ?>" required />
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>Precio</label>
					<input class="form-control" type="number" step="0.01" name="precio" value="<?php echo $precio; ?>" required />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>Stock</label>
					<input class="form-control" type="number" name="stock" value="<?php echo $stock; ?>" required />
				</div>
			</div>
		</div>

		<div class="form-group mb-2">
			<label>Imagen</label>
			<?php if($imagen): ?>
				<div class="mb-2">
					<img src="uploads/<?php echo $imagen; ?>" style="max-width: 200px;" class="img-thumbnail" />
				</div>
			<?php endif; ?>
			<input class="form-control" type="file" name="imagen" accept="image/*" />
		</div>

		<div class="row">
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>Pantalla</label>
					<input class="form-control" type="text" name="pantalla" value="<?php echo $pantalla; ?>" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>Procesador</label>
					<input class="form-control" type="text" name="procesador" value="<?php echo $procesador; ?>" />
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>RAM</label>
					<input class="form-control" type="text" name="ram" value="<?php echo $ram; ?>" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>Almacenamiento</label>
					<input class="form-control" type="text" name="almacenamiento" value="<?php echo $almacenamiento; ?>" />
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>Cámara</label>
					<input class="form-control" type="text" name="camara" value="<?php echo $camara; ?>" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group mb-2">
					<label>Batería</label>
					<input class="form-control" type="text" name="bateria" value="<?php echo $bateria; ?>" />
				</div>
			</div>
		</div>

		<div class="form-group mb-2">
			<label>Sistema Operativo</label>
			<input class="form-control" type="text" name="sistema_operativo" value="<?php echo $sistema_operativo; ?>" />
		</div>

		<div class="form-group mb-2">
			<label>Descripción</label>
			<textarea class="form-control" name="descripcion" rows="4"><?php echo $descripcion; ?></textarea>
		</div>

		<div class="form-check mb-3">
			<input class="form-check-input" type="checkbox" name="destacado" id="destacado" <?php echo $destacado ? 'checked' : ''; ?>>
			<label class="form-check-label" for="destacado">
				Producto Destacado
			</label>
		</div>

		<input type="submit" value="Guardar" class="btn btn-primary"/>
		<a class="btn btn-outline-danger" href="index.php?controller=phone&action=list">Cancelar</a>
	</form>
</div>