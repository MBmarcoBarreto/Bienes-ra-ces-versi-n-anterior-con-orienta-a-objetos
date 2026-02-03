<?php

namespace App;

class ActionRecord{
     //base de datos
    protected static $db; 
    protected static $columnasDB = [];
    protected static $tabla = '';

    //erorres
    protected static $errores = [];

    //definir la conexcion a la base de datos
     public static function setDB($database){
        self::$db = $database;
    }

    public function guardar(){
        if (!is_null( $this->id)){
            //actualizar
            $this->actualizar();
        }else {
            //crear un nuevo registro
            $this->crear();
        }
    }

    public function crear(){
        //sanitizar los datos
        $atributos = $this->sanitizarDatos();
       
        //inserta en la base de datos
        $query = " INSERT INTO ". static::$tabla . " ( ";
        $query.= join(', ', array_keys($atributos));
        $query.=" ) VALUES (' ";
        $query.= join("','", array_values($atributos));
        $query.=" ') ";

        //debugear($query);
        
        $resultado= self::$db->query($query);
        //manejo el exit
        if($resultado){
            header('Location: /proyecto-portafolio-udemy-5/admin/index.php?resultado=1');
        }

    }

    public function actualizar(){
        //sanitizar los datos
        $atributos = $this->sanitizarDatos();
        $valores=[];
        foreach ($atributos as $key => $value) {
            $valores[]= "{$key}='{$value}'";
        }

        $query= "UPDATE ". static::$tabla ." SET ";
        $query.= join(', ', $valores );
        $query.=" WHERE id= '". self::$db -> escape_string($this->id) . "' ";
        $query.= " LIMIT 1 ";

        $resultado= self::$db->query($query);
        
        if($resultado){
            header('Location: /proyecto-portafolio-udemy-5/admin/index.php?resultado=2');
        }

    }
    
    //eliminar un registro
    public function eliminar(){
       $query= "DELETE FROM ". static::$tabla . " WHERE id= ". self::$db -> escape_string($this->id) . " LIMIT 1";
        $resultado= self::$db->query($query);

        if($resultado){
            $this->borrarImagen();
            header('Location: /proyecto-portafolio-udemy-5/admin/index.php?resultado=3');
        }
    }

   // identifica y une los atributos de la bd
   public function atributos(){
        $atributos= [];
        foreach(static::$columnasDB as $columna){
            if($columna === 'id') continue;
            $atributos[$columna] = $this->$columna;
        }
        return $atributos;
   }
    
   public function sanitizarDatos(){
    $atributos= $this->atributos();
    $sanitizado = [];

      foreach($atributos as $key=> $value ){
        $sanitizado[$key] = self::$db-> escape_string($value);
      }

      return $sanitizado;
   }

   //validacion
   public static function getErrores(){
    return static::$errores;
   }


   public function validar(){
    static::$errores = [];
    return static::$errores;

   }

   //subida de archivos
   public function setImagen($imagen){
        //eliminar la imagen previa
        if (!is_null( $this->id)) {
            $this->borrarImagen();
        }
        //asignar el atributo de la imagen a la imagen
     if ($imagen) {
        $this->imagen = $imagen;
     }
   }

   //eliminar la imagen 
   public function borrarImagen(){
        //comprobar si existe la imagen
        $existeArchivo = file_exists(CARPETA_IMAGENES.$this->imagen);

        if ($existeArchivo) {
            unlink(CARPETA_IMAGENES.$this->imagen);
        }
   }

   //listar todos los registros
   public static function all(){
      $query = "SELECT * FROM " . static::$tabla;
      $resultado=self::ConsultarSQL($query);

      return $resultado;
   }

   //obtener un determinado numero de registro
   public static function get($cantidad){
      $query = "SELECT * FROM " . static::$tabla . " LIMIT ". $cantidad;
      $resultado=self::ConsultarSQL($query);

      return $resultado;
   }

   //listar un registro por su id
   public static function find($id){
        $query = "SELECT * FROM ". static::$tabla . " WHERE id= ${id}";
        $resultado = self::ConsultarSQL($query);

        return  array_shift($resultado);
   }

   public static function ConsultarSQL($query) {
        //consultar la base de datos
     $resultado= self::$db->query($query);

        //iterar los resultados
         $arry=[];
         while ($registro = $resultado->fetch_assoc()) {
            $arry[] = static::crearObjetos($registro);
         }

        //liberar la memoria
         $resultado->free();

        //retornar los resultados
         return $arry;
   }

    protected static function crearObjetos($registros)  {
      $objeto = new static;

      foreach ($registros as $key => $value) {
       if (property_exists($objeto, $key)) {
             $objeto ->$key = $value;
         }
      }
      return $objeto;
    }

    //sincroniza los cambios en memoria por los cambios realizados por el usuario
    public function sincronizar($args= []){
        foreach ($args as $key => $value) {
           if (property_exists($this,$key) && !is_null($value)) {
            $this ->$key = $value;
           }
        }
    }
}