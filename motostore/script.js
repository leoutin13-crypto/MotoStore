const productos = [
{ id:1, nombre:"Casco LS2", precio:350000, img:"https://via.placeholder.com/250"},
{ id:2, nombre:"Casco AGV", precio:900000, img:"https://via.placeholder.com/250"},
{ id:3, nombre:"Guantes Fox", precio:120000, img:"https://via.placeholder.com/250"},
{ id:4, nombre:"Intercom Cardo", precio:500000, img:"https://via.placeholder.com/250"}
];

const contenedor = document.getElementById("productos");

function cargar(){
    productos.forEach(p=>{
        contenedor.innerHTML += `
        <div class="card">
            <img src="${p.img}">
            <h3>${p.nombre}</h3>
            <p>$${p.precio}</p>

            <button onclick="ver(${p.id})">
                Ver producto
            </button>
        </div>
        `;
    });
}

function ver(id){
    localStorage.setItem("producto", id);
    window.location.href = "detalle.php";
}

cargar();