<?php
// Connessione al database.
    require_once("connessione.php");

    // Procede solo se il form viene inviato via POST.
    if($_SERVER['REQUEST_METHOD']==='POST'){
        // Avvia la sessione per poter salvare messaggi di feedback.
        session_start();
        
        // Recupera i campi inviati dal form, se presenti.
        if(isset($_POST['username']) && $_POST['username']!=""){
            $username=$_POST['username'];
        }

        if(isset($_POST['email']) && $_POST['email']!=""){
            $email=$_POST['email'];

        }
        if(isset($_POST['pass']) && $_POST['pass']!=""){
            $pass=$_POST['pass'];
        }

        try{
            // Controlla se username o email sono già presenti.
            $sql="SELECT COUNT(*) AS numCorrispondenze 
            FROM users WHERE username=:username 
            OR email=:email;";

            $stmt=$conn->prepare($sql);
            $stmt->bindParam(":username",$username);
            $stmt->bindParam(":email",$email);
            $stmt->execute();

            if($stmt->fetchColumn()>0){
                $_SESSION['error']='Username o email già in uso!';
                header('Location: register_form.php');
                exit;
            }

            // Crea l'hash della password prima di salvarla.
            $hashed_password=password_hash($pass,PASSWORD_ARGON2ID);

            // Inserisce il nuovo utente nel database.
            $query="INSERT INTO users (username,email,pasword)
            VALUES (:username,:email,:pasword)";    

            $stmt=$conn->prepare($query);
            $stmt->bindParam(":username",$username);
            $stmt->bindParam(":email",$email);
            $stmt->bindParam(":pasword",$hashed_password);
            $stmt->execute();

            // Al termine riporta alla pagina di login.
            header('Location: index_form.php'); 
            exit;
            } catch(PDOException $e){
            die();
        }

    }else{
        // Evita esecuzioni dirette del file.
        die("Errore! Il form deve essere inviato tramite metodo POST!");
    }
?>