<?php
class FrontController{
    private $prefix;

    public function __construct(){
    $this->prefix = rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/");
    }
    //funcion para validar que exista una sesion iniciada, si no existe manda al login
    private function validarSesion(){
        if(!isset($_SESSION["login"])){
            header("Location: ../user/login");
            exit;
        }
    }
    //funcion para obtener la ruta y rutear a la vista que corresponda
    public function getRoute(){
         //captura la url actual xe /contacto, /noticias etc
        $route = str_replace($this->prefix,"", $_SERVER["REQUEST_URI"]);
        switch($route){
            //rutas de artistas (la lista es publica, el CRUD requiere sesion)
            case "/artistas/main":
                ControllerArtist::getInstance()->main();
                break;
            case "/artistas/new":
                $this->validarSesion();
                ControllerArtist::getInstance()->new();
                break;
            case "/artistas/edit":
                $this->validarSesion();
                ControllerArtist::getInstance()->edit();
                break;
            case "/artistas/delete":
                $this->validarSesion();
                ControllerArtist::getInstance()->delete();
                break;

            //rutas de canciones (seccion bajo autenticacion)
            case "/canciones/main":
                $this->validarSesion();
                ControllerSong::getInstance()->main();
                break;
            case "/canciones/new":
                $this->validarSesion();
                ControllerSong::getInstance()->new();
                break;
            case "/canciones/edit":
                $this->validarSesion();
                ControllerSong::getInstance()->edit();
                break;
            case "/canciones/delete":
                $this->validarSesion();
                ControllerSong::getInstance()->delete();
                break;

            /* Rutas usuarios/User */
            case "/user/main":
                $this->validarSesion();
                ControllerUser::getInstance()->main();
                break;
            case "/user/new":
                $this->validarSesion();
                ControllerUser::getInstance()->new();
                break;
            case "/user/edit":
                $this->validarSesion();
                ControllerUser::getInstance()->edit();
                break;
            case "/user/delete":
                $this->validarSesion();
                ControllerUser::getInstance()->delete();
                break;
            case "/user/login":
                ControllerUser::getInstance()->login();
                break;
            case "/user/logout":
                ControllerUser::getInstance()->logout();
                break;
            default:
                require_once("./view/inicio.php");
        }
    }

}
?>
