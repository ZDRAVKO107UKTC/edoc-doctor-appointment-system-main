<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/login.css">
        
    <title>Вход</title>

    
    
</head>
<body>
    <?php

    //learn from w3schools.com
    //Unset all the server side variables

    session_start();

    $_SESSION["user"]="";
    $_SESSION["usertype"]="";
    
    // Set the new timezone
    date_default_timezone_set('Asia/Kolkata');
    $date = date('Y-m-d');

    $_SESSION["date"]=$date;
    

    //import database
    include("connection.php");

    



    if($_POST){

        $email=$_POST['useremail'];
        $password=$_POST['userpassword'];
        
        $error='<label for="promter" class="form-label"></label>';

        $accounts=array(
            'p'=>array('patient','pemail','ppassword','patient/index.php'),
            'a'=>array('admin','aemail','apassword','admin/index.php'),
            'd'=>array('doctor','docemail','docpassword','doctor/index.php'),
        );
        $user=$database->execute_query("select usertype from webuser where email=?", [$email])->fetch_assoc();
        $signedin=false;
        if($user && isset($accounts[$user['usertype']])){
            // Table and column names come from the fixed list above, never from the request.
            [$table,$emailcol,$passcol,$home]=$accounts[$user['usertype']];
            $row=$database->execute_query("select $passcol as password from $table where $emailcol=?", [$email])->fetch_assoc();
            $signedin=$row && password_matches($password,$row['password']);
        }

        if($signedin){
            if(password_needs_rehash($row['password'],PASSWORD_DEFAULT)){
                $database->execute_query("update $table set $passcol=? where $emailcol=?", [password_hash($password,PASSWORD_DEFAULT),$email]);
            }
            session_regenerate_id(true);
            $_SESSION['user']=$email;
            $_SESSION['usertype']=$user['usertype'];
            header('location: '.$home);
            exit;
        }
        $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Грешни данни: невалиден имейл или парола</label>';

    }else{
        $error='<label for="promter" class="form-label">&nbsp;</label>';
    }

    ?>





    <center>
    <div class="container">
        <table border="0" style="margin: 0;padding: 0;width: 60%;">
            <tr>
                <td>
                    <p class="header-text">Добре дошли отново!</p>
                </td>
            </tr>
        <div class="form-body">
            <tr>
                <td>
                    <p class="sub-text">Влезте с вашите данни, за да продължите</p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" ><?php echo csrf_field(); ?>
                <td class="label-td">
                    <label for="useremail" class="form-label">Имейл: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="email" name="useremail" class="input-text" placeholder="Имейл адрес" required>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <label for="userpassword" class="form-label">Парола: </label>
                </td>
            </tr>

            <tr>
                <td class="label-td">
                    <input type="Password" name="userpassword" class="input-text" placeholder="Парола" required>
                </td>
            </tr>


            <tr>
                <td><br>
                <?php echo $error ?>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="submit" value="Вход" class="login-btn btn-primary btn">
                </td>
            </tr>
        </div>
            <tr>
                <td>
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Нямате акаунт&#63; </label>
                    <a href="signup.php" class="hover-link1 non-style-link">Регистрация</a>
                    <br><br><br>
                </td>
            </tr>
                        
                        
    
                        
                    </form>
        </table>

    </div>
</center>
</body>
</html>
