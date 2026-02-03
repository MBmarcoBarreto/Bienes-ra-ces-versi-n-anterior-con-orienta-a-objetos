<?php

namespace App;

 class Vendedor extends ActionRecord{

    protected static $columnasDB = ['id','nombre','apellido','telefono'];
   protected static $tabla = 'vendedor';


    public $id;
    public $nombre;
    public $apellido;
    public $telefono;

    //el id= es el nombre de tu tabla de tu bd y el id que esta en [] es el contenido del formulario sus name de los input
    public function __construct($args = [])
    {
        $this -> id=$args['id'] ?? null;
        $this -> nombre=$args['nombre'] ?? '';
        $this -> apellido=$args['apellido'] ?? '';
        $this -> telefono=$args['telefono'] ?? '';
    }

    public function validar(){
        if(!$this->nombre){
        self::$errores[] = 'El nombre es obligatorio';
        }
        if(!$this->apellido){
        self::$errores[] = 'El apellido es obligatorio';
        }
        if(!$this->telefono){
        self::$errores[] = 'El telefono es obligatorio';
        }
         if(!preg_match('/[0-9]{10}/',$this->telefono)){
         self::$errores[] = 'El formato no es valido , poner 9 numeros';
         }

        return self::$errores;
    }
     
    

 }
