<?php include('server.php') ?>
<!DOCTYPE html>
<html>
<head>
  <title>Registration system PHP and MySQL</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<style>
* {
  margin: 0px;
  padding: 0px;
  box-sizing:border-box;


}
body {
	display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: #f5f5f5;
	background: linear-gradient(135deg, #F8F8FF, #87CEFA);
}


.input-group {
  margin: 10px 0px 10px 0px;
}
.input-group label {
  display: block;
  text-align: left;
  margin: 3px;
 
}
.input-group input {
  height: 50px;
  width: 93%;
  padding: 5px 10px;
  font-size: 16px;
  border-radius: 5px;
  border: 1px solid gray;
}
.btn {
  padding: 10px;
  font-size: 15px;
  color: white;
  background: blue;
  border: none;
  border-radius: 5px;
}
.error {
  width: 92%; 
  margin: 0px auto; 
  padding: 10px; 
  border: 1px solid #a94442; 
  color: #a94442; 
  background: #f2dede; 
  border-radius: 5px; 
  text-align: left;
}
.success {
  color: #3c763d; 
  background: blue; 
  border: 1px solid blue;
  margin-bottom: 20px;
}

.container {
    display: flex;
    width: 80%;
    max-width: 1200px;
    height: 500px;
    background-color: #fff;

}

.image-container {
    flex: 1;
    background-color: #e9e9e9;
    display: flex;
    justify-content: center;
    align-items: center;
    border-right: 1px solid #ccc;
    background-image: url("image/login.jpg");
    background-size: cover;
}


h1 {
	display: flex;
    font-size: 24px;
    margin-bottom: 30px;
    font-weight: bold;
	justify-content: center;
    color: linear-gradient(135deg, #00BFFF, #1E90FF, #4169E1);
	font-weight:bold;

}

.logo-container {
  display: flex;
  align-items: center;
  background-color: #ffffff;
  border-radius: 10px;
  padding: 20px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  background-image:url("image/logo.png");
}
	</style>
<body>
<div class="container">
    <div class="image-container">
	</div>

	 
  <form method="post" action="login.php">
  <h1>LOGIN</h1>
  <div class="logo-container">

</div>
  	<?php include('errors.php'); ?>
  	<div class="input-group">
  		<label>Username</label>
  		<input type="text" name="username" >
  	</div>
  	<div class="input-group">
  		<label>Password</label>
  		<input type="password" name="password">
  	</div>
  	<div class="input-group">
  		<button type="submit" class="btn" name="login_user">Login</button>

  	<p>
  		Not yet a member? <a href="register.php">Sign up</a>
  	</p>
	
  </form>
</div>

   
</body>
</html>