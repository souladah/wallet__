<?php
require_once __DIR__ . '/config/db.php';

$message="";
if($_SERVER['REQUEST_METHOD']==="POST"){
    if(empty($_POST['username']) || empty($_POST['email']) ||empty($_POST['password']) ){
         $message="tout les champs sont obligatoires";
    }else if(!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)){
        $message="email not valide";
    }else if(strlen($_POST['password'])<8){
        $message="le password doit contenir plus que 8 caractere";
    }
    if(empty($message)){
          $stm=$conex->prepare("SELECT email FROM users WHERE email=?");
          $stm->execute([$_POST["email"]]);
          $email=$stm->fetch();
            if (!$email) {
                $stm = $conex->prepare(
                    "INSERT INTO users(full_name, email, password) VALUES(?,?,?)"
                );

                $stm->execute([
                    $_POST['username'],
                    $_POST['email'],
                    password_hash($_POST['password'], PASSWORD_DEFAULT)
                ]);

                header('Location: login.php');
                exit;
            } else {
                $message = "Cet email existe déjà.";
            }
                }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
     <?php if(!empty($message)):?>
        <p><?=htmlspecialchars($message)?></p>
     <?php endif ;?>
    <form action="register.php" method="POST">
        <h2>Créer un compte</h2>

        <div>
            <label for="username">Nom d'utilisateur :</label>
            <input type="text" id="username" name="username" required>
        </div>

        <div>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div>
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">S'inscrire</button>

        <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
    </form>

</body>
</html>
