document.addEventListener("DOMContentLoaded", function () {

    const formulario = document.querySelector("form");

    formulario.addEventListener("submit", function (e) {

        let errores = [];

        const correo = document.querySelector('[name="correo"]').value.trim();
        const password = document.querySelector('[name="password"]').value.trim();

        const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!regexCorreo.test(correo)) {
            errores.push("Ingresa un correo válido.");
        }

        if (password === "") {
            errores.push("Ingresa tu contraseña.");
        }

        if (errores.length > 0) {
            e.preventDefault();
            alert(errores.join("\n"));
        }

    });

});