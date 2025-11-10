// ========== EDICIÓN/ELIMINACIÓN DE SUPERVISORES ==========
function cargarSupervisores() {
  fetch('listarSupervisores.php')
    .then(r => r.json())
    .then(data => {
      const ul = document.getElementById('listado-supervisores');
      if (data.success) {
        ul.innerHTML = data.supervisores.map(sup =>
          `<li>
            ${sup.nombre} — ${sup.email}
            <button onclick="editarSupervisor('${sup.id}', '${sup.nombre}', '${sup.email}')">Editar</button>
            <button onclick="eliminarSupervisor('${sup.id}')">Eliminar</button>
          </li>`
        ).join('');
      } else {
        ul.innerHTML = "<li>No hay supervisores.</li>";
      }
    });
}
function editarSupervisor(id, nombre, email) {
  const nuevoNombre = prompt("Nuevo nombre:", nombre);
  const nuevoEmail = prompt("Nuevo email:", email);
  if (nuevoNombre && nuevoEmail) {
    fetch('editarSupervisor.php', {
      method: 'POST',
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id, nombre: nuevoNombre, email: nuevoEmail })
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      cargarSupervisores();
    });
  }
}
function eliminarSupervisor(id) {
  if (confirm('¿Seguro que deseas eliminar este supervisor?')) {
    fetch('eliminarSupervisor.php', {
      method: 'POST',
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id })
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      cargarSupervisores();
    });
  }
}

// ========== EDICIÓN/ELIMINACIÓN DE PASANTES ==========
function cargarPasantesAdmin() {
  fetch('listarPasantes.php')
    .then(r => r.json())
    .then(data => {
      const ul = document.getElementById('listado-pasantes-admin');
      if (data.success) {
        ul.innerHTML = data.pasantes.map(p =>
          `<li>
            ${p.nombre} — ${p.email}
            <button onclick="editarPasante('${p.id}', '${p.nombre}', '${p.email}')">Editar</button>
            <button onclick="eliminarPasante('${p.id}')">Eliminar</button>
          </li>`
        ).join('');
      } else {
        ul.innerHTML = "<li>No hay pasantes.</li>";
      }
    });
}
function editarPasante(id, nombre, email) {
  const nuevoNombre = prompt("Nuevo nombre:", nombre);
  const nuevoEmail = prompt("Nuevo email:", email);
  if (nuevoNombre && nuevoEmail) {
    fetch('editarPasante.php', {
      method: 'POST',
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id, nombre: nuevoNombre, email: nuevoEmail })
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      cargarPasantesAdmin();
    });
  }
}
function eliminarPasante(id) {
  if (confirm('¿Seguro que deseas eliminar este pasante?')) {
    fetch('eliminarPasante.php', {
      method: 'POST',
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id })
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      cargarPasantesAdmin();
    });
  }
}

// ========== CHAT ENTRE SUPERVISORES ==========
function cargarChatSupervisores() {
  fetch('listarSupervisores.php').then(r=>r.json()).then(data=>{
    const chatDiv = document.getElementById('chat-supervisores');
    chatDiv.innerHTML = `
      <select id="destinatario-supervisor">
        ${data.supervisores.map(s=>`<option value="${s.email}">${s.nombre}</option>`).join('')}
      </select>
      <textarea id="mensaje-supervisor" placeholder="Escribe tu mensaje"></textarea>
      <button onclick="enviarMensajeSupervisor()">Enviar</button>
      <div id="mensajes-supervisor"></div>
    `;
    cargarMensajesSupervisor();
  });
}
function enviarMensajeSupervisor() {
  const destinatario = document.getElementById('destinatario-supervisor').value;
  const mensaje = document.getElementById('mensaje-supervisor').value;
  // currentUser.email debe estar definido en tu sistema
  fetch('mensajesSupervisor.php', {
    method: 'POST',
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ destinatario, mensaje, emisor: window.currentUser.email })
  }).then(r=>r.json()).then(data=>{
    document.getElementById('mensaje-supervisor').value = '';
    cargarMensajesSupervisor();
  });
}
function cargarMensajesSupervisor() {
  fetch('mensajesSupervisor.php?recibidos=1&emisor=' + encodeURIComponent(window.currentUser.email))
    .then(r=>r.json())
    .then(data=>{
      const div = document.getElementById('mensajes-supervisor');
      div.innerHTML = data.mensajes.map(m=>
        `<div><b>${m.emisor}</b>: ${m.texto} <small>${m.fecha}</small></div>`
      ).join('');
    });
}

// ========== EVALUACIÓN DE PASANTES ==========
function mostrarEvaluacionPasante(pasanteId) {
  fetch(`getEvaluacionPasante.php?id=${pasanteId}`)
    .then(r=>r.json())
    .then(data=>{
      const evalDiv = document.getElementById(`evaluacion-pasante-${pasanteId}`);
      evalDiv.innerHTML = `
        <label>Calificación final:</label>
        <input type="number" min="0" max="20" id="nota-final-${pasanteId}" value="${data.nota || ''}">
        <label>Comentario:</label>
        <textarea id="comentario-final-${pasanteId}">${data.comentario || ''}</textarea>
        <button onclick="guardarEvaluacionPasante(${pasanteId})">Guardar</button>
      `;
    });
}
function guardarEvaluacionPasante(pasanteId) {
  const nota = document.getElementById(`nota-final-${pasanteId}`).value;
  const comentario = document.getElementById(`comentario-final-${pasanteId}`).value;
  fetch('guardarEvaluacionPasante.php', {
    method: 'POST',
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ pasanteId, nota, comentario })
  }).then(r=>r.json())
    .then(data=>{
      alert(data.message || 'Calificación guardada');
    });
}

// ========== INICIALIZACIÓN ==========
document.addEventListener('DOMContentLoaded', function() {
  // Paneles al cargar
  cargarSupervisores();
  cargarPasantesAdmin();
  cargarChatSupervisores();
  // Ejemplo: mostrar evaluación para pasante con ID 123 (cambiar por el ID real en tu sistema)
  mostrarEvaluacionPasante(123);
});