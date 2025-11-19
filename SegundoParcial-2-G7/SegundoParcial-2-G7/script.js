/*document.addEventListener("DOMContentLoaded", function() {
    document.getElementById('btn1').addEventListener('click', cargarPregunta1);
    document.getElementById('btn2').addEventListener('click', cargarPregunta2);
    document.getElementById('btn3').addEventListener('click', cargarPregunta3);
    document.getElementById('btn4').addEventListener('click', cargarPregunta4);

    document.getElementById('mensaje').innerHTML = "Sistema inicializado. Listo.";

});*/
window.onload = cargarInicio;
function cargarInicio() {

    document.getElementById('btn1').addEventListener('click', cargarPregunta1);
    document.getElementById('btn2').addEventListener('click', cargarPregunta2);
    document.getElementById('btn3').addEventListener('click', cargarPregunta3);
    document.getElementById('btn4').addEventListener('click', cargarPregunta4);

}
function cargarPregunta1() {
    document.getElementById('mensaje').innerHTML = "Cargando catálogo...";
    
    fetch('catalogo.php')
        .then(response => response.text())
        .then(html => {
            document.getElementById('contenido').innerHTML = html;
            document.getElementById('mensaje').innerHTML = "Catálogo cargado.";
        })
}

function abrirModal(titulo, rutaImagen, tipo) {
    document.getElementById('modal-titulo').innerText = titulo;
    document.getElementById('modal-img').src = rutaImagen;
    document.getElementById('modal-tipo').innerText = "Tipo: " + tipo;
    
    document.getElementById('miModal').style.display = 'flex';
}

function cerrarModal() {
    document.getElementById('miModal').style.display = 'none';
}

function cargarPregunta2() {
    document.getElementById('mensaje').innerHTML = "Cargando listado...";

    fetch('listar_recetas.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('contenido').innerHTML = data;
            document.getElementById('mensaje').innerHTML = "Listado cargado.";
            filtrarRecetas(); 
        })
        .catch(error => console.error('Error P2:', error));
}

function filtrarRecetas() {
    let select = document.getElementById("filtroTipo");
    if (!select) return; 
    let tipo = select.value;
    
    fetch("listar_recetas.php?tipo=" + tipo)
        .then(response => response.text())
        .then(data => {
            document.getElementById("tabla-cuerpo").innerHTML = data;
        });

}

function cargarPregunta3() { 
    console.log("Pregunta 3"); 
}
function cargarPregunta4() { 
    console.log("Pregunta 4"); 
}