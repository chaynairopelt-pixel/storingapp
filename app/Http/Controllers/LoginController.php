<?php
// session starten 
session_start();
// data ophalen uit de POST en vars van maken 
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if(strlen($username) < 1 || strlen($password) < 1){
    die("gebruikersnaam of wachtwoord zijn ongeldig ");
header("Location: " .$base_url . "/login.php?msg=onjuist inloggegevens");    
}
exit();

// 5 stappenplan van database data ophalen op basis van username
//1. Verbinding
    require_once '../../../config/conn.php';

    //2. Query
    $query = "
            SELECT * FROM users
            WHERE username = :username
            AND password = :password
            LIMIT 1
";

    // 3. Prepare
    $statement = $conn->prepare($query);

    //4. Execute
    $statement->execute([
        ":username" => $username,
        ":password" => $password
    ]);
   
    //5. Fetch
    $user = $statement->fetch(); 
   
   // kijken of er een user is, zo nee stuur terug naar inlog formulier 
   if ($statement->rowCount() < 1) {
    die("gebruikersnaam of wachtwoord zijn ongeldig ");
   }
    
    exit();
    
    
    
    // checken of username & password goed zijn 
    if (!password_verify($password, $user['password'])) {
    //wachtwoord is fout

    die("gebruikersnaam of wachtwoord zijn ongeldig ");
           
        
             // if goed -> inloggen (session) en doorsturen naar beveiligde pagina
            $_SESSION['user_id'] = $user['id'] ;
            header("Location: " .$base_url . "/resources/views/meldingen/index.php");
       }



            // if niet goed -> melding sturen (op het inlogformulier)
             $_SESSION['user_id'] = $user['id'] ;

            header("Location: " .$base_url . "/resources/views/meldingen/index.php");
       
        
    

exit();


?>