<?php
require_once __DIR__ . '/config/db.php';
 session_start();
  $message="";

if($_SERVER['REQUEST_METHOD']==="POST"){
    if(empty($_POST['email']) ||empty($_POST['password']) ){
         $message="tout les champs sont obligatoires"; 
    }else if(!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)){
        $message="email not valide";
    }else if(strlen($_POST['password'])<8 ){
        $message="le password doit contenir plus que 8 caractere";
    }
    if(empty($message)){ 

        $stm=$conex->prepare("SELECT * FROM users WHERE email=?");
        $stm->execute([$_POST['email']]);
        $user=$stm->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($_POST['password'], $user['password'])) { 
                session_regenerate_id(true);
                $_SESSION['user_id']=$user['id'];
                $_SESSION['user_name']=$user['full_name'];
                header("location:dashboard.php");
                exit;
            }else{
                $message="password ou email incorect";
            }    

 }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>

    <?php if (!empty($message)): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <h2>Se connecter</h2>

        <div>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div>
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Se connecter</button>

        <p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
    </form>

</body>
</html>