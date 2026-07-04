<?php
session_start();

session_destroy();

?>

<!DOCTYPE html>
<html>
<head>

<title>Logout</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}


body{

background:#fff4f8;
height:100vh;
display:flex;
align-items:center;
justify-content:center;

}



/* logout card */

.card{

width:500px;
background:white;
padding:50px;
border-radius:25px;
text-align:center;
box-shadow:0 10px 30px #ddd;

}


.icon{

font-size:70px;
color:#f43f75;
margin-bottom:20px;

}


h1{

color:#064d20;
margin-bottom:20px;

}


p{

color:#666;
font-size:18px;
margin-bottom:30px;

}



.btn{

display:block;
text-decoration:none;
padding:15px;
margin:15px;
border-radius:12px;
font-size:18px;

}


.login{

background:#f43f75;
color:white;

}



.home{

border:2px solid #f43f75;
color:#f43f75;

}


.btn:hover{

opacity:0.8;

}



</style>

</head>


<body>


<div class="card">


<div class="icon">
🌸🚪
</div>


<h1>
You have been logged out!
</h1>


<p>
Thank you for using Nature's Bloom Admin Panel.
<br>
Your account has been successfully logged out.
</p>



<a class="btn login" href="index.php">
🏠 Back to Login
</a>



<a class="btn home" href="home.php">
🌺 Go to Home Page
</a>



</div>



</body>

</html>