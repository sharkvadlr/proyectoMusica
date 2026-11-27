<?php
    class ControllerArtist extends Controller{

    private static ?ControllerArtist $instance = null; //varible statica de tipo ControllerArtist
                                                    //llamada $instance nulla
    public static function getInstance(): self{ //metodo para recuperar una instancia de tipo
                                                //ControllerArtist
        if(self::$instance === null){//si
        self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryArtist();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        return true;
    }
    public function main():void{
        $listArtist = array();
        $errors = [];
        try{
            $listArtist = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/artist/mainArtistView.php");
        return;
    }
public function new():void{
        $titleDlg = "Agregar información del artista";
        $objArtist = new Artist();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objArtist->setId($_POST["id"]);
                $objArtist->setName($_POST["name"]);
                $objArtist->setDescription($_POST["description"]);
                $this->save($objArtist);//este es metodo save le envio objArtist
                header("Location: ./main");
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/artist/dataArtistView.php");
    }
public function edit():void{
        $titleDlg = "Editar información del artista";
        $objArtist = new Artist();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objArtist = $this->getRepository()->getById($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/artist/dataArtistView.php");
    }
 public function delete():void{
        $errors = [];
        try{
            if(!empty($_POST)){
                $objArtist = $this->getInstance()->getRepository()->delete($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        header("Location: ./main");
        return;
    }
}
?>
