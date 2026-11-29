<?php
// Cargo la cabecera.php con las constatnes de los colores y las funciones de guardarCookie() y coloresActuales().
include_once(dirname(__FILE__) . "/../../cabecera.php");

// ---------------------------- CONTROLADOR ----------------------------

//Barra de ubi
$barraUbi = [
    ["TEXTO" => "Inicio", "ENLACE" => "/index.php"],                                          
    ["TEXTO" => "LOGIN", "ENLACE" => "/aplicacion/acceso/login.php"]            
];

$errores = [];


//priemro miro si ya hay algun usuario registrado
//me salgo si lo hay y lo mando al index pero al de personalizar
if($acceso->hayUsuario()){
    header("Location: /aplicacion/personalizar/index.php");//redirigo al index
    exit;
}

// Miro si se ha iniciado la petición
if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    // Miro que se pulse el login
    if (isset($_POST["LOGIN"])) {

        $usuario = trim($_POST["usu"] ?? "");
        $contra = $_POST["pass"] ?? "";

        // Compruebo que el usuario y lacontraseña no esten vacios, si no le mando un error
        if ($usuario == "") {
            $errores["usuarioVacio"] = "No dejes El usuario Vacío";
        } 
        if ($contra == "") {
            $errores["passvacia"] = "No dejes la contraseña vacia";
        }

        //si el usuario y contraseña no estan vacios compruebo que sean correctos
        if(count($errores)==0) {
        //si no hay errores compruebo contraseña y usuario para ver si estan registrados
        if(!$insACLArray->esValido($usuario,$contra)) {
            $errores["ErrorDatos"] = "usuario o contraseña incorrectos";
        }else{
            //si el usuario y contraseña son validos saco el codigodel usuario con el nombre de usuario
            //y con el codigo saco el nombre
            $codigoUsuario = $insACLArray->getCodUsuario($usuario);
            $nombreUsu = $insACLArray->getNombre($codigoUsuario);
            $permisos = $insACLArray->getPermisos($codigoUsuario);

            //ahora inicio la session

            session_regenerate_id(true);
            //al acceso lemeto el uusario en minuscula y la el nombre y permisos
            $acceso->registrarUsuario(mb_strtolower($usuario), $nombreUsu, $permisos);

            //hago el header y lo mando a personalizar / index porque inicio sesion
            header("Location: /aplicacion/personalizar/index.php");
            exit;

        }

        }

        

    }

}


// ---------------------------- DIBUJO DE LA PÁGINA ----------------------------
inicioCabecera("LOGIN");   
cabecera();                       
finCabecera();                   
inicioCuerpo("Login", $barraUbi);
cuerpo($errores);               
finCuerpo();                      

// ---------------------------- VISTA ----------------------------
//funcion cabecera
function cabecera() {
}

//Funcion cuerpo
function cuerpo(array $errores)
{
if(count($errores)!=0){

     foreach ($errores as $er){
            echo "<p class='mensajeError'>".PHP_EOL;
            
            echo $er.PHP_EOL;
            
            echo "</p>".PHP_EOL;

        }


}

?>
    <h2>LOGIN</h2>
    <hr>
    <br>
    <form method="post" action="">

   
            <label for="usuario">Usuario:</label>   
            <input type="text" name="usu" id="usu" required>
            <br>
            <br>
            <label for="pass">Contraseña:</label>   
            <input name="pass" id="pass" type="password" required>

    
        <input type="submit" value="LOGIN" name ="LOGIN">
    </form>
    
<?php
}