<?php
    class ControllerUser extends Controller{

    private static ?ControllerUser $instance = null; //varible statica de tipo ConrollerUser 
                                                    //llamada $instance nulla
    public static function getInstance(): self{ //metodo paa recuperar una instancia de tipo 
                                                //ControllerUser
        if(self::$instance === null){//si 
        self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryUser();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if($object->getPhone() === "") throw new Exception("Se debe proporcionar un teléfono");
        if($object->getEmail() === "") throw new Exception("Se debe proporcionar un correo electrónico");
        if($object->getPassword() === "") throw new Exception("Se debe proporcionar una contraseña");
        return true;
    }
    public function main():void{
        $listUser = array();
        $errors = [];
        try{
            $listUser = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/mainUserView.php");
        return;
    }
public function new():void{
        $titleDlg = "Agregar información de usuario";
        $tipoPassword = "password";
        $objUser = new User();
        $errors = [];
        
        try{
            if(!empty($_POST)){//el arreglo POST esta vacio? devuelvo true no entra al if
                $objUser->setId($_POST["id"]);//si o lo esta extrae valores y los guarda
                $objUser->setName($_POST["name"]);
                $objUser->setPhone($_POST["phone"]);
                $objUser->setEmail($_POST["email"]);
                if($objUser->getId() === 0){//Usuario 0 es nuevo !=0 ya existe
                    $passwordSeguro = password_hash($_POST["password"],PASSWORD_DEFAULT);
                    $objUser->setPassword($passwordSeguro);
                }else{//dejo la contraseñas que ya traemos
                    $objUser->setPassword($_POST["password"]);
                }
                $this->save($objUser);//este es metodo save le envio ebjDegree
                header("Location: ./main");//rutea a main
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/dataUserView.php");
    }
public function edit():void{
        $titleDlg = "Editar información de oferta academica";
        $tipoPassword = "hidden";
        $objUser = new User();
        $errors = [];
        
        try{
            if(!empty($_POST)){
                $objUser = $this->getRepository()->getById($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/dataUserView.php");
    }
 public function delete():void{
        $errors = [];
        try{
            if(!empty($_POST)){
                $objUser = $this->getInstance()->getRepository()->delete($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        header("Location: ./main");
        return;
    }

    public function login(){
        $errors = [];
        $email = "";
        $password= "";

        try{
            if(!empty($_POST)){
                $email = $_POST["email"];
                $password = $_POST["password"];

                $user = $this->getRepository()->getByEmail($email);
                if($user == null) throw new Exception("No se ha encontrado el usuario");

                $passwordSeguro = password_hash($password, PASSWORD_DEFAULT);
                if (!password_verify($password, $user->getPassword())) {
                    throw new Exception("Contraseña incorrecta");
                }

                header("Location: ./");
                $_SESSION["userName"] = $user->getName();
                $_SESSION["userEmail"] = $user->getEmail();
                $_SESSION["login"] = 1;
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/loginUserView.php");
    }

    public function logout(){
        session_destroy();
        header("Location: ../");
    }
}
?>