<?php

namespace App;

 class propiedad extends ActionRecord{

   protected static $columnasDB = ['id','titulo','precio','imagen','descripcion','habitaciones',
    'wc','estacionamiento','creado','vendedor_id']; 
   protected static $tabla = 'propiedades';

    public $id;
    public $titulo;
    public $precio;
    public $imagen;
    public $descripcion;
    public $habitaciones;
    public $wc;
    public $estacionamiento;
    public $creado;
    public $vendedor_id;


    //el id= es el nombre de tu tabla de tu bd y el id que esta en [] es el contenido del formulario sus name de los input
    public function __construct($args = [])
    {
        $this -> id=$args['id'] ?? null;
        $this -> titulo=$args['titulo'] ?? '';
        $this -> precio=$args['precio'] ?? '';
        $this -> imagen=$args['imagen'] ?? '';
        $this -> descripcion=$args['descripcion'] ?? '';
        $this -> habitaciones=$args['habitaciones'] ?? '';
        $this -> wc=$args['wc'] ?? '';
        $this -> estacionamiento=$args['estacionamiento'] ?? '';
        $this -> creado=date('y/m/d');
        $this -> vendedor_id=$args['vendedor_id'] ?? '';
    }

    public function validar(){
     
    if(!$this->titulo){
        self::$errores[] = 'Debes añadir un titulo';
    }

    if(!$this->precio){
        self::$errores[] = 'Debes añadir un precio y debe ser menor a 99.999.999';
    }

    if($this->precio > 99999999){
        self::$errores[] = 'Debes añadir un precio menor a 99.999.999';
    }

    if( strlen( $this->descripcion) < 50){
        self::$errores[] = 'la descripcion es obligatoria y debe tener al menos 50 caracteres';
    }

    if(!$this->wc){
        self::$errores[] = 'el numero de baños es obligatorio';
    }
    if(!$this->habitaciones){
        self::$errores[] = 'el numero de habitacion es obligatorio';
    }

    if(!$this->estacionamiento){
        self::$errores[] = 'el numero de lugares de estacionamiento es obligatorio';
    }

    if(!$this->vendedor_id){
        self::$errores[] = 'elige un vendedor ';
    }

    if(!$this->imagen){
         self::$errores[] = 'la imagen es obligatoria';
    }

    return self::$errores;

   }

 }

