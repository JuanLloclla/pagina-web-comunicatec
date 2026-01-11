const tabs = document.querySelectorAll('.tab_btn');
const contenido = document.querySelectorAll('.contenidoProductos');
const fondos = document.querySelectorAll("label");


tabs.forEach((tab, index)=> {
    tab.addEventListener('click', ()=>{
        fondos.forEach(fondo=>{fondo.classList.remove('active')});
        fondos[index+1].classList.add('active');

        contenido.forEach(content=>{content.classList.remove('active')})
        contenido[index].classList.add('active')
    });
});