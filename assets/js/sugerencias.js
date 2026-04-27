// console.log("funcionando")
// almacena los datos sin refrescar el sitio
$("#sugerencias").submit(function(event){
    event.preventDefault(); 
    enviar();
});
function enviar (){
    // console.log("ejecutando");
    var datos = $("#sugerencias").serialize();
    $.ajax({
        type: "post",
        url: "sugerencias.php",
        data: datos,
        success: function(texto){
            if(texto=="exito"){
                correcto();
            }else{
                phperror(texto);
            }
        }
    })
}
function correcto(){
    $("#mexito").removeClass("d-none");
    $("#merror").addClass("d-none");
}
function phperror(texto){
    $("#merror").removeClass("d-none");
    $("#merror").html(texto);
}