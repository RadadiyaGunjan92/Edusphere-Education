<?php
session_start();
include("../DB_Files/db.php");
$errors=[];

if(isset($_POST['login'])){
    $sigInEmail=$_POST['email2'];
    if(empty($sigInEmail)){
        $error_msg['Email2'] = "Email Address is Required.";
    }

    $signInPassword=$_POST['password2'];
    if(empty($signInPassword)){
        $error_msg['Password2'] = "Password is Required.";
    }

    if($sigInEmail && $signInPassword){
        $sql="SELECT * FROM admin WHERE email='".$sigInEmail."' AND password='".$signInPassword."'";
        if($user_data=$conn->query($sql)){
            if($user_data->num_rows > 0){
                $user=mysqli_fetch_assoc($user_data);
                $_SESSION['id']=$user['id'];
                $_SESSION['email']=$user['email'];
                header("Location:Dashboard.php");
                exit;
            }else{
                $errors[]="Recheck Email & Password.";
            }
        }else{
            $errors[]="Logging Failed";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>

<style>
body {
    margin:0;
    font-family: 'Segoe UI';
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background: linear-gradient(315deg, #ffc041 0%, #ec9f05 74%);
}
/* ================= BACK BUTTON ================= */
.back-btn{
    position:absolute;
    top:20px;
    left:20px;
    background:linear-gradient(315deg,#ffc041,#ec9f05);
    color:#fff;
    padding:10px 15px;
    border-radius:25px;
    text-decoration:none;
    font-weight:600;
    font-size:14px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    transition:0.3s;
}

.back-btn:hover{
    transform:scale(1.05);
    color:#fff;
}
/* CARD */
.login-box {
    background:#dadede;
    padding:40px;
    border-radius:15px;
    width:350px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    text-align:center;
}

/* TITLE */
.login-box h1 {
     font-weight: 900;
    font-size: 45px;
    margin-bottom: 1.25rem;
    font-weight: 900;
    color:#d7502b;
    /* font-size:35px; */
    /* margin-bottom:25px; */
}

/* INPUT */
.input-box {
    width:100%;
    margin-bottom:20px;
    color: #f75842;
}

.input-box input {
    width:100%;
    padding:10px;
    border:none;
    border-bottom:2px solid #999;
    outline:none;
    background:transparent;
}

/* ERROR */
.alert {
    color:red;
    margin-bottom:10px;
}

/* BUTTON (same style as student CTA) */
/* .cta {
    border: 0;
    position: relative;
    background: transparent;
    padding: 15px 25px;
    color: #fff;
    cursor:pointer;
}

.cta:before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    border-radius: 30px;
    background: linear-gradient(315deg, #ffc041 0%, #ec9f05 74%);
    width: 55px;
    height: 55px;
    transition: 0.3s;
}

.cta span {
    position: relative;
    font-weight: bold;
    letter-spacing: 2px;
}

.cta:hover:before {
    width: 100%;
} */

.cta {
    border: 0;
    position: relative;
    background: transparent;
    padding: 19px 22px;
    color: #ffffff;
    transition: all 0.2s ease;
    font-family: 'Smooch Sans', sans-serif;
}

.cta:before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    border-radius: 28px;
    background-image: linear-gradient(315deg, #ffc041 0%, #ec9f05 74%);
    width: 56px;
    height: 56px;
    transition: all 0.3s ease;
}

.cta span {
    position: relative;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 0.25em;
    text-transform: uppercase;
}

.cta svg {
    position: relative;
    margin-left: 10px;
    stroke: white;
    stroke-width: 2;
    transform: translateX(-5px);
    transition: 0.3s;
}

.cta:hover:before {
    width: 100%;
}

.cta:hover svg {
    transform: translateX(0);
}

.cta:active {
    transform: scale(0.96);
}

</style>
</head>

<body>
<!-- 🔙 BACK BUTTON -->
<a href="../Login&SignIn.php" class="back-btn">← Student Login</a>
<div class="login-box">
    <h1>Admin Login</h1>

    <?php
    if (!empty($errors)) {
        foreach ($errors as $value) {
            echo "<div class='alert'>$value</div>";
        }
    }
    ?>

    <form method="post">
        <div class="input-box">
            <input type="email" name="email2" placeholder="Email">
        </div>

        <div class="input-box">
            <input type="password" name="password2" placeholder="Password">
        </div>

        <!-- <button type="submit" name="login" class="cta">
            <span>LOGIN</span>
        </button> -->
        <button type="submit" name="login" class="cta">
    <span>Log In</span>
    <svg width="13px" height="10px" viewBox="0 0 13 10">
        <path d="M1,5 L11,5"></path>
        <polyline points="8 1 12 5 8 9"></polyline>
    </svg>
</button>
    </form>
</div>

</body>
</html>