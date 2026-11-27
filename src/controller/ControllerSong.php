<?php
    class ControllerSong extends Controller{

    private static ?ControllerSong $instance = null; //varible statica de tipo ControllerSong
                                                    //llamada $instance nulla
    public static function getInstance(): self{ //metodo para recuperar una instancia de tipo
                                                //ControllerSong
        if(self::$instance === null){//si
        self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositorySong();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        return true;
    }
    public function main():void{
        $listSong = array();
        $errors = [];
        try{
            $listSong = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/song/mainSongView.php");
        return;
    }
public function new():void{
        $titleDlg = "Agregar información de la canción";
        $objSong = new Song();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objSong->setId($_POST["id"]);
                $objSong->setName($_POST["name"]);
                $objSong->setDescription($_POST["description"]);
                $this->save($objSong);//este es metodo save le envio objSong
                header("Location: ./main");
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/song/dataSongView.php");
    }
public function edit():void{
        $titleDlg = "Editar información de la canción";
        $objSong = new Song();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objSong = $this->getRepository()->getById($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/song/dataSongView.php");
    }
 public function delete():void{
        $errors = [];
        try{
            if(!empty($_POST)){
                $objSong = $this->getInstance()->getRepository()->delete($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        header("Location: ./main");
        return;
    }
}
?>
