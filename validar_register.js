document.addEventListener("DOMContentLoaded", function () {

    const formulario = document.querySelector("form");

    formulario.addEventListener("submit", function (e) {

        let errores = [];

        const nombre = document.querySelector('[name="nombre"]').value.trim();
        const correo = document.querySelector('[name="correo"]').value.trim();
        const password = document.querySelector('[name="password"]').value.trim();
        const telefono = document.querySelector('[name="telefono"]').value.trim();
        const fechaNacimiento = document.querySelector('[name="fecha_nacimiento"]').value.trim();
        const direccion = document.querySelector('[name="direccion"]').value.trim();

        if (nombre.length < 3) {
            errores.push("El nombre debe tener mínimo 3 caracteres.");
        }

        const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!regexCorreo.test(correo)) {
            errores.push("El correo no es válido.");
        }

        if (password.length < 8) {
            errores.push("La contraseña debe tener mínimo 8 caracteres.");
        }

        const regexTelefono = /^[0-9+\s-]{7,15}$/;
        if (!regexTelefono.test(telefono)) {
            errores.push("El teléfono no es válido.");
        }

        if (fechaNacimiento === "") {
            errores.push("La fecha de nacimiento es obligatoria.");
        } else {
            const hoy = new Date();
            const nacimiento = new Date(fechaNacimiento);
            let edad = hoy.getFullYear() - nacimiento.getFullYear();
            const mes = hoy.getMonth() - nacimiento.getMonth();
            if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
                edad--;
            }
            if (edad < 18) {
                errores.push("Debes ser mayor de 18 años para registrarte.");
            }
        }

        if (direccion.length < 5) {
            errores.push("La dirección debe tener mínimo 5 caracteres.");
        }

        if (errores.length > 0) {
            e.preventDefault();
            alert(errores.join("\n"));
        }

    });

});