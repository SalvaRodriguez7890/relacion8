<?php
// Cargo la cabecera.php con las constatnes de los colores y las funciones de guardarCookie() y coloresActuales().
include_once(dirname(__FILE__) . "/../../cabecera.php");

// ---------------------------- CONTROLADOR ----------------------------

//Barra de ubi
$barraUbi = [
    ["TEXTO" => "Inicio", "ENLACE" => "/index.php"],                                          
    ["TEXTO" => "LOGOUT", "ENLACE" => "/aplicacion/acceso/loggout.php"]            
];

$errores = [];


//priemro miro si ya hay algun usuario registrado
//si hay quito al usuario y le dejo que con un boton se vaya si quiere a la pagina de login
if($acceso->hayUsuario()){
  $acceso->quitarRegistroUsuario();
    
}





// ---------------------------- DIBUJO DE LA PÁGINA ----------------------------
inicioCabecera("LOGIN");   
cabecera();                       
finCabecera();                   
inicioCuerpo("Login", $barraUbi);
cuerpo();               
finCuerpo();                      

// ---------------------------- VISTA ----------------------------
//funcion cabecera
function cabecera() {
}

//Funcion cuerpo
function cuerpo()
{


?>
<hr>
    <h2>SE CERRÓ LA SESIÓN</h2>
    
    <a href="/aplicacion/acceso/login.php" class ="boton">IR AL LOGIN</a>
    
<?php
}