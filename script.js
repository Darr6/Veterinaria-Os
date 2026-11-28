// pedir confirmacion antes de eliminar
function confirmarEliminar() {
    return confirm("¿Seguro que deseas eliminar este registro?");
}

// revisar que la busqueda no este vacia
function validarBusqueda(form) {
    if (form.buscar.value.trim() == "") {
        alert("Escribe algo para buscar");
        return false;
    }
    return true;
}

// revisar telefonos de 10 digitos
function validarFormulario(form) {
    var tels = form.getElementsByClassName("tel");
    for (var i = 0; i < tels.length; i++) {
        if (!/^[0-9]{10}$/.test(tels[i].value)) {
            alert("El campo " + tels[i].name + " debe tener 10 digitos");
            return false;
        }
    }
    return true;
}

// al eliminar un cliente avisar que tambien se borran sus mascotas
function confirmarEliminarCliente(mascotas) {
    var texto = "¿Seguro que deseas eliminar este cliente?";
    if (mascotas > 0) {
        texto += "\nTambien se eliminaran sus " + mascotas + " mascota(s).";
    }
    return confirm(texto);
}

// mostrar u ocultar la contraseña en el login
function verClave(casilla) {
    document.getElementById("clave").type = casilla.checked ? "text" : "password";
}

// ver la foto de la mascota antes de guardarla
function verFoto(input) {
    var img = document.getElementById("vista-foto");
    if (input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.style.display = "block";
        document.getElementById("sin-foto").style.display = "none";
    }
}

// contador de letras de la descripcion
function contarLetras(caja) {
    var aviso = caja.parentNode.getElementsByClassName("contador-letras")[0];
    if (aviso) aviso.innerHTML = caja.value.length + " / " + caja.maxLength + " letras";
}

// barra de avance: cuenta cuantos campos obligatorios ya estan bien llenos
function revisarAvance(form) {
    var campos = form.querySelectorAll("input[required], select[required], textarea[required]");
    var llenos = 0;
    for (var i = 0; i < campos.length; i++) {
        var caja = campos[i].closest(".campo");
        if (campos[i].value.trim() != "" && campos[i].checkValidity()) {
            llenos++;
            caja.classList.add("lleno");
        } else {
            caja.classList.remove("lleno");
        }
    }
    var tarjeta = form.closest(".tarjeta-form");
    var barra = tarjeta.getElementsByClassName("barra-llena")[0];
    var texto = tarjeta.getElementsByClassName("texto-avance")[0];
    var porcentaje = Math.round(llenos * 100 / campos.length);
    barra.style.width = porcentaje + "%";
    if (llenos == campos.length) {
        texto.innerHTML = "¡Listo para guardar! 🐾";
        tarjeta.classList.add("completo-form");
    } else {
        texto.innerHTML = "Llevas " + llenos + " de " + campos.length + " campos obligatorios";
        tarjeta.classList.remove("completo-form");
    }
}

// activar la barra de avance en los formularios
window.addEventListener("load", function () {
    var forms = document.getElementsByClassName("form-dinamico");
    for (var i = 0; i < forms.length; i++) {
        (function (form) {
            form.addEventListener("input", function () { revisarAvance(form); });
            form.addEventListener("change", function () { revisarAvance(form); });
            revisarAvance(form);
        })(forms[i]);
    }
    var textos = document.querySelectorAll("textarea[maxlength]");
    for (var j = 0; j < textos.length; j++) contarLetras(textos[j]);
});

// los mensajes verdes se quitan solos despues de 4 segundos
window.addEventListener("load", function () {
    var mensajes = document.getElementsByClassName("exito");
    if (mensajes.length > 0) {
        setTimeout(function () {
            for (var i = 0; i < mensajes.length; i++) {
                mensajes[i].style.display = "none";
            }
        }, 4000);
    }
});

// llena el combo de razas segun la especie elegida
// (la variable "razas" la pone la vista con los datos de la base de datos)
function cargarRazas() {
    var especie = document.getElementById("especie").value;
    var sel = document.getElementById("raza");
    var lista = (typeof razas !== "undefined" && razas[especie]) ? razas[especie] : null;
    sel.innerHTML = "";
    if (especie == "" || !lista) {
        sel.innerHTML = "<option value=''>-- Primero elige la especie --</option>";
        return;
    }
    sel.innerHTML = "<option value=''>-- Selecciona --</option>";
    for (var i = 0; i < lista.length; i++) {
        var op = document.createElement("option");
        op.value = lista[i].id_raza;
        op.text = lista[i].nombre;
        if (String(lista[i].id_raza) == razaGuardada) op.selected = true;
        sel.appendChild(op);
    }
}
