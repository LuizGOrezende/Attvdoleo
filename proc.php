<?php

$Login = $_POST['Login'];
$Senha = $_POST['Senha'];

if($Login == "admin" && $Senha == "123"){
    header("Location: admin.php");
    exit();
}
elseif($Login == "moderador" && $Senha == "123"){
    header("Location: moderador.php");
    exit();
}
else{
   echo "ERRO!!!";
}

?>
