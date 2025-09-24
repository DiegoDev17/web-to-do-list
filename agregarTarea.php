<?php

// -------------------------
// CONEXIÓN A LA BASE DE DATOS
// -------------------------

try{
// Crea una conexión PDO a la base de datos MySQL llamada "aplicacion"
// Usuario: root, Contraseña: '' (vacía en este caso)
$conn= new PDO('mysql:host=localhost;dbname=aplicacion','root','');
}catch(PDOException $e){
// Si falla la conexión, muestra un mensaje de error    
    echo "Error de conexion:";
}


// -------------------------
// ACTUALIZAR TAREA (completada o no)
// -------------------------
if(isset($_POST['id'])){
    
    // Recibe el id de la tarea desde el formulario
    $id=$_POST['id'];
    // Si el checkbox "completado" existe en el POST, se marca como 1, si no, queda en 0
    $completado=(isset($_POST['completado']))?1:0;

    // Sentencia SQL para actualizar el estado de la tarea (completada/no completada)
    $sql="UPDATE tareas SET completado=? WHERE id=?";
    $sentencia=$conn->prepare($sql);

    // Ejecuta la consulta con los valores
    $sentencia->execute([$completado,$id]);
    
}

// -------------------------
// AGREGAR UNA NUEVA TAREA
// -------------------------

if(isset($_POST['agregar_tarea'])){

    // Obtiene la tarea desde el formulario
    $tarea=($_POST['tarea']);

     // Inserta la nueva tarea en la tabla
    $sql='INSERT INTO tareas (tarea) VALUE(?)';
    $sentencia= $conn->prepare($sql);

    // Ejecuta la consulta con el texto de la tarea
    $sentencia->execute([$tarea]);
}

// -------------------------
// ELIMINAR UNA TAREA
// -------------------------

// Obtiene el id de la tarea desde la URL (?id=)
if(isset($_GET['id'])){

    $id=$_GET['id'];

    // Sentencia SQL para eliminar la tarea por id
    $sql="DELETE FROM tareas WHERE id=?";
    $sentencia=$conn->prepare($sql);
    
    // Ejecuta la consulta
    $sentencia->execute([$id]);
}


// -------------------------
// MOSTRAR TODAS LAS TAREAS
// -------------------------
$sql="SELECT * FROM tareas";
$registros=$conn->query($sql); // Devuelve todas las filas de la tabla "tareas"


?>