document.addEventListener('DOMContentLoaded', () => {
    cargarUsuarios();

    const form = document.getElementById('formUsuario');
    const limpiarBtn = document.getElementById('btnLimpiar');

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(form);

        const accion = formData.get('usuario_id') ? 'actualizar' : 'crear';
        formData.append('accion', accion);

        fetch('modules/gestionar_usuarios/UsuarioController.php', {
            method: 'POST',
            body: formData
        })
        .then(res => {
            if (!res.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return res.text();
        })
        .then(text => {
            try {
                const data = JSON.parse(text);
                alert(data.mensaje);
                if (data.exito) {
                    form.reset();
                    document.getElementById('usuario_id').value = '';
                    cargarUsuarios();
                }
            } catch (error) {
                console.error('Error al parsear JSON:', text);
                alert('Error: La respuesta del servidor no es válida');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error al procesar la solicitud');
        });
    });

    limpiarBtn.addEventListener('click', () => {
        form.reset();
        document.getElementById('usuario_id').value = '';
    });
});

function cargarUsuarios() {
    const formData = new FormData();
    formData.append('accion', 'listar');

    fetch('modules/gestionar_usuarios/UsuarioController.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('tablaUsuarios').innerHTML = html;

        document.querySelectorAll('.btn-editar').forEach(btn => {
            btn.addEventListener('click', () => {
                const fd = new FormData();
                fd.append('accion', 'obtener');
                fd.append('id', btn.dataset.id);

                fetch('modules/gestionar_usuarios/UsuarioController.php', {
                    method: 'POST',
                    body: fd
                })
                .then(res => {
                    if (!res.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return res.text();
                })
                .then(text => {
                    try {
                        const data = JSON.parse(text);
                        document.getElementById('usuario_id').value = data.id;
                        document.getElementById('empresa').value = data.empresa;
                        document.getElementById('usuario').value = data.usuario;
                        document.getElementById('alias').value = data.alias;
                        document.getElementById('rol').value = data.rol;
                        
                        // Scroll al formulario
                        document.getElementById('formUsuario').scrollIntoView({ behavior: 'smooth' });
                    } catch (error) {
                        console.error('Error al parsear JSON:', text);
                        alert('Error al cargar los datos del usuario');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Error al obtener el usuario');
                });
            });
        });

        // Botones de activar
        document.querySelectorAll('.btn-activar').forEach(btn => {
            btn.addEventListener('click', () => {
                if (confirm('¿Activar este usuario?')) {
                    cambiarEstado(btn.dataset.id, 1);
                }
            });
        });

        // Botones de desactivar
        document.querySelectorAll('.btn-desactivar').forEach(btn => {
            btn.addEventListener('click', () => {
                if (confirm('¿Desactivar este usuario? No podrá iniciar sesión mientras esté inactivo.')) {
                    cambiarEstado(btn.dataset.id, 0);
                }
            });
        });

        // Botones de eliminar
        document.querySelectorAll('.btn-eliminar').forEach(btn => {
            btn.addEventListener('click', () => {
                if (confirm('⚠️ ADVERTENCIA: Esto eliminará PERMANENTEMENTE el usuario del sistema.\n\n¿Estás seguro? Esta acción no se puede deshacer.\n\n(Si el usuario tiene inspecciones, no podrá ser eliminado)')) {
                    const fd = new FormData();
                    fd.append('accion', 'eliminar');
                    fd.append('id', btn.dataset.id);

                    fetch('modules/gestionar_usuarios/UsuarioController.php', {
                        method: 'POST',
                        body: fd
                    })
                    .then(res => {
                        if (!res.ok) {
                            throw new Error('Error en la respuesta del servidor');
                        }
                        return res.text();
                    })
                    .then(text => {
                        try {
                            const data = JSON.parse(text);
                            alert(data.mensaje);
                            if (data.exito) cargarUsuarios();
                        } catch (error) {
                            console.error('Error al parsear JSON:', text);
                            console.error('Respuesta recibida:', text);
                            alert('Error: La respuesta del servidor no es válida. Revisa la consola para más detalles.');
                        }
                    })
                    .catch(err => {
                        console.error('Error:', err);
                        alert('Error al eliminar el usuario');
                    });
                }
            });
        });
    })
    .catch(err => {
        console.error('Error al cargar usuarios:', err);
        alert('Error al cargar la lista de usuarios');
    });
}

function cambiarEstado(id, nuevoEstado) {
    const fd = new FormData();
    fd.append('accion', 'cambiar_estado');
    fd.append('id', id);
    fd.append('estado', nuevoEstado);

    fetch('modules/gestionar_usuarios/UsuarioController.php', {
        method: 'POST',
        body: fd
    })
    .then(res => {
        if (!res.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return res.text();
    })
    .then(text => {
        try {
            const data = JSON.parse(text);
            alert(data.mensaje);
            if (data.exito) cargarUsuarios();
        } catch (error) {
            console.error('Error al parsear JSON:', text);
            alert('Error al cambiar el estado del usuario');
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Error al cambiar el estado del usuario');
    });
}