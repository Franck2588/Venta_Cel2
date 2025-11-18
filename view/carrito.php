<div class="row mb-3">
	<div class="col-md-12">
		<a href="index.php?controller=phone&action=catalogo" class="btn btn-outline-secondary">
			<i class="bi bi-arrow-left"></i> Seguir Comprando
		</a>
	</div>
</div>

<div class="row">
	<div class="col-md-8">
		<div class="card">
			<div class="card-header bg-primary text-white">
				<h5 class="mb-0"><i class="bi bi-cart3"></i> Mi Carrito de Compras</h5>
			</div>
			<div class="card-body" id="lista-carrito">
				<div class="text-center py-5">
					<div class="spinner-border text-primary" role="status">
						<span class="visually-hidden">Cargando...</span>
					</div>
					<p class="mt-2">Cargando carrito...</p>
				</div>
			</div>
		</div>
	</div>
	
	<div class="col-md-4">
		<div class="card">
			<div class="card-header bg-success text-white">
				<h5 class="mb-0"><i class="bi bi-currency-dollar"></i> Resumen de Compra</h5>
			</div>
			<div class="card-body">
				<table class="table table-borderless">
					<tbody>
						<tr>
							<td><strong>Productos:</strong></td>
							<td class="text-end" id="total-productos">0</td>
						</tr>
						<tr>
							<td><strong>Subtotal:</strong></td>
							<td class="text-end" id="subtotal-compra">$0.00</td>
						</tr>
						<tr class="border-top">
							<td><h5 class="mb-0"><strong>Total:</strong></h5></td>
							<td class="text-end"><h5 class="mb-0 text-success" id="total-compra">$0.00</h5></td>
						</tr>
					</tbody>
				</table>
				
				<hr>
				
				<div class="d-grid gap-2">
					<button id="btn-finalizar-compra" class="btn btn-success btn-lg" onclick="finalizarCompra()" disabled>
						Finalizar Compra
					</button>
					<button class="btn btn-outline-danger" onclick="vaciarCarrito()">
						Vaciar Carrito
					</button>
				</div>
			</div>
		</div>
		
		<div class="card mt-3">
			<div class="card-body">
				<small class="text-muted">
					<strong><i class="bi bi-credit-card"></i> Métodos de pago aceptados:</strong><br>
					• Tarjeta de crédito/débito<br>
					• Transferencia bancaria<br>
					• Efectivo contra entrega
				</small>
			</div>
		</div>
	</div>
</div>

<style>
.producto-carrito {
	transition: all 0.3s ease;
}

.producto-carrito:hover {
	background-color: #f8f9fa;
}

.btn-cantidad {
	width: 35px;
	height: 35px;
	padding: 0;
	font-size: 18px;
}

.cantidad-input {
	width: 60px;
	text-align: center;
	font-weight: bold;
}
</style>

<script>
// Cargar carrito desde localStorage
let carrito = JSON.parse(localStorage.getItem('carrito_phonestore') || '[]');

// Renderizar el carrito
function renderizarCarrito(){
	const listaCarrito = document.getElementById('lista-carrito');
	const btnFinalizar = document.getElementById('btn-finalizar-compra');
	
	if(carrito.length === 0){
		listaCarrito.innerHTML = `
			<div class="text-center py-5">
				<div class="mb-3">
					<i class="bi bi-cart-x" style="font-size: 5rem; color: #ddd;"></i>
				</div>
				<h5 class="text-muted">Tu carrito está vacío</h5>
				<p class="text-muted">Agrega productos desde el catálogo</p>
				<a href="index.php?controller=phone&action=catalogo" class="btn btn-primary">
					Ver Catálogo
				</a>
			</div>
		`;
		btnFinalizar.disabled = true;
		actualizarResumen();
		return;
	}
	
	let html = '<div class="list-group list-group-flush">';
	
	carrito.forEach((item, index) => {
		const subtotal = item.precio * item.cantidad;
		html += `
			<div class="list-group-item producto-carrito">
				<div class="row align-items-center">
					<div class="col-md-2">
						${item.imagen ? 
							`<img src="uploads/${item.imagen}" class="img-fluid rounded" alt="${item.modelo}">` :
							`<div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 60px;">
								<small>Sin img</small>
							</div>`
						}
					</div>
					<div class="col-md-4">
						<h6 class="mb-0">${item.marca} ${item.modelo}</h6>
						<small class="text-muted">Precio: $${item.precio.toFixed(2)}</small>
					</div>
					<div class="col-md-3">
						<div class="input-group input-group-sm">
							<button class="btn btn-outline-secondary btn-cantidad" onclick="cambiarCantidad(${index}, -1)">-</button>
							<input type="text" class="form-control cantidad-input" value="${item.cantidad}" readonly>
							<button class="btn btn-outline-secondary btn-cantidad" onclick="cambiarCantidad(${index}, 1)">+</button>
						</div>
						<small class="text-muted d-block mt-1">Stock: ${item.stock}</small>
					</div>
					<div class="col-md-2 text-end">
						<strong class="text-success">$${subtotal.toFixed(2)}</strong>
					</div>
					<div class="col-md-1 text-end">
						<button class="btn btn-sm btn-outline-danger" onclick="eliminarDelCarrito(${index})" title="Eliminar">
							<i class="bi bi-trash"></i>
						</button>
					</div>
				</div>
			</div>
		`;
	});
	
	html += '</div>';
	listaCarrito.innerHTML = html;
	btnFinalizar.disabled = false;
	actualizarResumen();
}

// Actualizar resumen de compra
function actualizarResumen(){
	const totalProductos = carrito.reduce((sum, item) => sum + item.cantidad, 0);
	const totalCompra = carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
	
	document.getElementById('total-productos').textContent = totalProductos;
	document.getElementById('subtotal-compra').textContent = '$' + totalCompra.toFixed(2);
	document.getElementById('total-compra').textContent = '$' + totalCompra.toFixed(2);
}

// Cambiar cantidad de un producto
function cambiarCantidad(index, delta){
	const nuevaCantidad = carrito[index].cantidad + delta;
	
	if(nuevaCantidad < 1){
		if(confirm('¿Deseas eliminar este producto del carrito?')){
			eliminarDelCarrito(index);
		}
		return;
	}
	
	if(nuevaCantidad > carrito[index].stock){
		alert('No hay suficiente stock disponible');
		return;
	}
	
	carrito[index].cantidad = nuevaCantidad;
	guardarCarrito();
	renderizarCarrito();
}

// Eliminar producto del carrito
function eliminarDelCarrito(index){
	if(confirm('¿Estás seguro de eliminar este producto?')){
		carrito.splice(index, 1);
		guardarCarrito();
		renderizarCarrito();
	}
}

// Vaciar carrito completo
function vaciarCarrito(){
	if(confirm('¿Estás seguro de vaciar todo el carrito?')){
		carrito = [];
		guardarCarrito();
		renderizarCarrito();
	}
}

// Guardar carrito en localStorage
function guardarCarrito(){
	localStorage.setItem('carrito_phonestore', JSON.stringify(carrito));
}

// Finalizar compra
function finalizarCompra(){
	if(carrito.length === 0){
		alert('El carrito está vacío');
		return;
	}
	
	if(!confirm('¿Confirmas la compra de estos productos?')){
		return;
	}
	
	const btnFinalizar = document.getElementById('btn-finalizar-compra');
	btnFinalizar.disabled = true;
	btnFinalizar.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Procesando...';
	
	// Crear formulario para enviar datos
	const form = document.createElement('form');
	form.method = 'POST';
	form.action = 'index.php?controller=carrito&action=procesarCompra';
	
	const input = document.createElement('input');
	input.type = 'hidden';
	input.name = 'carrito_data';
	input.value = JSON.stringify(carrito);
	
	form.appendChild(input);
	document.body.appendChild(form);
	form.submit();
}

// Inicializar al cargar
document.addEventListener('DOMContentLoaded', function(){
	renderizarCarrito();
});
</script>