// Cargar tabla al abrir la página
document.addEventListener("DOMContentLoaded", ListarProductos);

// ─── LISTAR ─────────────────────────────────────────────
function ListarProductos() {
  fetch("registrar.php?Accion=Listar")
    .then(res => res.json())
    .then(data => {
      if (data.success) renderTabla(data.data);
    })
    .catch(() => Swal.fire("Error", "No se pudo conectar con el servidor.", "error"));
}

// ─── GUARDAR / MODIFICAR ────────────────────────────────
function guardarProducto() {
  // 1. Obtener los valores de los inputs limpiando espacios extras
  const id       = document.getElementById("id").value.trim();
  const codigo   = document.getElementById("codigo").value.trim();
  const producto = document.getElementById("producto").value.trim();
  const precio   = document.getElementById("precio").value.trim();
  const cantidad = document.getElementById("cantidad").value.trim();

  // 2. AQUÍ ESTÁ LA COMPROBACIÓN DE CAMPOS OBLIGATORIOS VACÍOS
  if (codigo === "" || producto === "" || precio === "" || cantidad === "") {
    // Si cualquiera de los campos está vacío, salta esta alerta estética
    Swal.fire({
      icon: "warning",
      title: "Campos incompletos",
      text: "Por favor, complete todos los campos antes de registrar el producto.",
      confirmButtonColor: "#3085d6"
    });
    
    return; // ¡ESTO ES LO MÁS IMPORTANTE! 
            // Detiene por completo la función aquí, impidiendo que se ejecute el Fetch.
  }

  // 3. Si los campos NO están vacíos, el código continúa de forma normal
  const accion = id ? "Modificar" : "Guardar";

  const form = new FormData();
  form.append("Accion",   accion);
  form.append("codigo",   codigo);
  form.append("producto", producto);
  form.append("precio",   precio);
  form.append("cantidad", cantidad);
  if (id) form.append("id", id);

  // 4. Se realiza el envío asíncrono seguro
  fetch("registrar.php", { method: "POST", body: form })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        Swal.fire(" Éxito", data.message, "success");
        limpiarForm();
        ListarProductos();
      } else {
        const errores = (data.errors && data.errors.length)
          ? "<ul>" + data.errors.map(e => `<li>${e}</li>`).join("") + "</ul>"
          : data.message;
        Swal.fire({ icon: "warning", title: "Atención", html: errores });
      }
    })
    .catch(() => Swal.fire("Error", "Fallo en la petición.", "error"));
}

// ─── BUSCAR ─────────────────────────────────────────────
function buscarProducto() {
  const termino = document.getElementById("buscador").value.trim();
  if (!termino) { ListarProductos(); return; }

  fetch(`registrar.php?Accion=Buscar&termino=${encodeURIComponent(termino)}`)
    .then(res => res.json())
    .then(data => {
      if (data.success) renderTabla(data.data);
    });
}

// ─── CARGAR EN FORMULARIO PARA EDITAR ───────────────────
function cargarEdicion(id, codigo, producto, precio, cantidad) {
  document.getElementById("id").value       = id;
  document.getElementById("codigo").value   = codigo;
  document.getElementById("producto").value = producto;
  document.getElementById("precio").value   = precio;
  document.getElementById("cantidad").value = cantidad;
  window.scrollTo({ top: 0, behavior: "smooth" });
}

// ─── LIMPIAR FORMULARIO ─────────────────────────────────
function limpiarForm() {
  ["id","codigo","producto","precio","cantidad"].forEach(id => {
    document.getElementById(id).value = "";
  });
}

// ─── ELIMINAR ───────────────────────────────────────────
function eliminarProducto(id) {
  Swal.fire({
    title: "¿Eliminar producto?",
    text: "Esta acción no se puede deshacer.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar"
  }).then(result => {
    if (!result.isConfirmed) return;

    const form = new FormData();
    form.append("Accion", "Eliminar");
    form.append("id", id);

    fetch("registrar.php", { method: "POST", body: form })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          Swal.fire("Eliminado", data.message, "success");
          ListarProductos();
        } else {
          Swal.fire("Error", data.message, "error");
        }
      });
  });
}

// ─── RENDERIZAR TABLA ───────────────────────────────────
function renderTabla(datos) {
  const tbody = document.getElementById("tbody");
  tbody.innerHTML = "";

  if (!datos || datos.length === 0) {
    tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted">Sin resultados</td></tr>`;
    return;
  }

  datos.forEach(p => {
    tbody.innerHTML += `
      <tr>
        <td>${p.id}</td>
        <td>${p.codigo}</td>
        <td>${p.producto}</td>
        <td>$${parseFloat(p.precio).toFixed(2)}</td>
        <td>${p.cantidad}</td>
        <td>
          <button class="btn btn-warning btn-sm me-1"
            onclick="cargarEdicion('${p.id}','${p.codigo}','${p.producto}','${p.precio}','${p.cantidad}')">
            Editar
          </button>
          <button class="btn btn-danger btn-sm"
            onclick="eliminarProducto('${p.id}')">
            Eliminar
          </button>
        </td>
      </tr>`;
  });
}