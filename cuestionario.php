< !DOCTYPE HTML >  
< html >
< head >
< style >
.error { color : #FF0000 ; }
< /style >
< /head >
< body >  

<?php
// definir variables y establecerlas a valores vacíos
$nameErr = $emailErr = $genderErr = $websiteErr = "" ;
$name = $email = $gender = $comment = $website = "" ;

if ( $_SERVER [ "REQUEST_METHOD" ] == "POST" ) {
  if ( empty ( $_POST [ "name" ])) {
    $nameErr = "El nombre es obligatorio" ;
  } else {
    $name = test_input( $_POST [ "name" ]);
    // comprobar si el nombre solo contiene letras y espacios en blanco
    if (!preg_match( "/^[a-zA-Z-' ]*$/" ,$name)) {
      $nameErr = "Solo se permiten letras y espacios en blanco" ;
    }
  }
  
  if ( empty ( $_POST [ "email" ])) {
    $emailErr = "El correo electrónico es obligatorio" ;
  } else {
    $email = test_input( $_POST [ "email" ]);
    // comprobar si la dirección de correo electrónico está bien formada
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Formato de correo electrónico no válido" ;
    }
  }
    
  if ( empty ( $_POST [ "website" ])) {
    $website = "" ;
  } else {
    $website = test_input( $_POST [ "website" ]);
    // comprueba si la sintaxis de la dirección URL es válida (esta expresión regular también permite guiones en la URL)
    if (!preg_match( "/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i" ,$website)) {
      $websiteErr = "URL no válida" ;
    }
  }

  if ( empty ( $_POST [ "comment" ])) {
    $comment = "" ;
  } else {
    $comment = test_input( $_POST [ "comment" ]);
  }

  if ( empty ( $_POST [ "gender" ])) {
    $genderErr = "El género es obligatorio" ;
  } else {
    $gender = test_input( $_POST [ "gender" ]);
  }
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>

< h2 > Ejemplo de validación de formulario PHP < /h2 >
< p > < span class ="error" > * campo obligatorio < /span > < /p >
< form method ="post" action =" <?php echo htmlspecialchars( $_SERVER [ "PHP_SELF" ]); ?> " >  
  Nombre: < input type ="text" name ="name" value =" <?php echo $name; ?> " >
  < span class ="error" > * <?php echo $nameErr; ?> < /span >
  < br > < br >
  Correo electrónico: < input type ="text" name ="email" value =" <?php echo $email; ?> " >
  < span class ="error" > * <?php echo $emailErr; ?> < /span >
  < br > < br >
  Sitio web:< input type ="text" name ="website" value =" <?php echo $website; ?> " >
  < span class="error" > <?php echo $websiteErr; ?> < /span >
  < br > < br >
  Comentario: < textarea name ="comment" rows ="5" cols ="40" > <?php echo $comment; ?> < /textarea >
  < br > < br >
  Género:
   < input type ="radio" name ="gender" <?php if ( isset ($gender) && $gender== "female" ) echo "checked" ; ?> value ="female" > Femenino
   < input type ="radio" name ="gender" <?php if ( isset ($gender) && $gender== "male" ) echo "checked" ; ?> value ="male" > Masculino
   < input type ="radio" name ="gender" <?php if ( isset ($gender) && $gender== "other" ) echo "checked" ; ?> valor ="otro" > Otro  
   < span class ="error" > * <?php echo $genderErr; ?> < /span >
  < br > < br >
  < input type ="submit" name ="submit" value ="Enviar" >  
< /form >

<?php
echo "<h2>Su entrada:</h2>" ;
echo $name;
echo "<br>" ;
echo $email;
echo "<br>" ;
echo $website;
echo "<br>" ;
echo $comment;
echo "<br>" ;
echo $gender;
?>

< /body >
< /html >