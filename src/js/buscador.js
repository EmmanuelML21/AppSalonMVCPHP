document.addEventListener('DOMContentLoaded',function(){
    iniciarApp();
});
function iniciarApp(){
    buscarFecha();
}
function buscarFecha(){
    const fechaInput = document.querySelector('#fecha');
    fechaInput.addEventListener('input', function(e){
        const fechaSeleccionada = e.target.value;//obtener fecha
        
        window.location = `?fecha=${fechaSeleccionada}`;//poner fecha el url
    });
}