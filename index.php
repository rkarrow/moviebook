<?php 
    session_start(); 
    if (!isset($_SESSION['username'])) {
        $_SESSION['msg'] = "You must log in first";
        header('location: login.php');
    }
    if (isset($_GET['logout'])) {
        session_destroy();
        unset($_SESSION['username']);
        header("location: login.php");
    } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Movie Theater | Seat Reservation</title>
    <link href="admin/assets/font-awesome/css/all.css" rel="stylesheet" />
    <script src="admin/assets/vendor/jquery/jquery.min.js"></script>
    <script src="admin/assets/font-awesome/js/all.js"></script>
    <link href="css/movie.css" rel="stylesheet" />
</head>
<style>
            body {
            font-family: 'Times New Roman', Times, serif;
            background-color: white;
            color: white;
            text-align: center;
            background-image: url("image/login.jpg");
            background-size: 1500px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f0f0f0;
            background-image: url("image/news.jpg");
        }
        .login{
          
          background-color: blue;
          padding: px 20px;
          border: 1px solid black;
          border-radius: 5px;
          cursor: pointer;
          color: white;
      }
      .signup{
          background-color: blue;
          padding: px 20px;
          border: 1px solid black;
          border-radius: 5px;
          cursor: pointer;
          color: white;
      }

        header .logo {
            font-size: 24px;
        }

        header nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        header nav ul li {
            margin:  25px;

        }

        header nav ul li a {
            text-decoration: none;
            color: white;
        }

        header nav ul li a.active {
            color: white;
        }

        header nav ul li a:hover {
            color: blue;
        }

        header .buy-tickets-btn {
            background-color: red;
            padding: 10px 20px;
            border: 1px solid black;
            border-radius: 5px;
            cursor: pointer;
            color: white;
        }
        header.login{
            color: blue;
            background-color: black;
        }
        header.login :hover{
            color: red;
        }

        .slider-container {
            position: relative;
            max-width: 100%;
            overflow: hidden;
            margin: auto;
            color:blue;
        }
        .slider-wrapper {
            display: flex;
            transition: transform 0.5s ease-in-out;
            color:blue;
        }
        .slider {
            min-width: 100%;
            background-size:50%;
            background-position: center;
            position: relative;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .slider-content {
            font-family: 'Roboto', sans-serif; 
            font-size:200px;
            position: absolute;
            bottom: 20px;
            left: 20px;
            z-index: 10;
            color:white;

         
           

        }
        .slider h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .slider-buttons {
            margin-top: 20px;
        }
        .slider-btn {
            background-color: rgba(0, 0, 0, 0.7);
            border: none;
            color: blue;
            padding: 10px 15px;
            margin-right: 10px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .slider-btn:hover {
            background-color: rgba(0, 0, 0, 0.9);
        }
        .prev, .next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(255, 255, 255, 0.7);
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 50%;
            font-size: 20px;
            z-index: 20;
        }
        .prev {
            left: 10px;
        }
        .next {
            right: 10px;
        }
        .gradient-text {
   color:white; 
    -webkit-background-clip: text; 
    -webkit-text-fill-color: transparent; 
    font-size: 40px; 
}


        .movie-section {
            padding: 40px 0;
           
        }
       .buy-tickets-btn{
        background-color: blue;
        color: blue;
        display: flex;
        justify-content: space-between;
        padding: 10 20px;
        margin: 20px 0;
        position: relative;
        z-index: 10;
        
    }
        .movie-tabs {
            display: flex;
            justify-content: center;
            align-items: center;
            border-bottom: 1px solid white;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .movie-tabs h2 {
            flex: 1;
            margin: 0;
            color: white;
        }

        .movie-tabs .tabs {
            display: flex;
        }

        .movie-tabs .tab-link {
            margin-left: 100px;
            text-decoration: none;
            color: white;
        }

        .movie-tabs .tab-link.active {
            color: red;
        }

        .movie-tabs .tab-link:hover {
            color: red;
        }

        .movie-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .movie-card {
            margin: 10px;
            text-align: center;
        }

        .movie-poster {
            width: 200px;
            height: 300px;
            background-color: black;
            border: 1px solid #000;
        }

        .movie-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .movie-name {
            margin-top: 10px;
            color: white;
        }
         .login-btn{
      color: blue;
      background-color: red;
      border-radius: 5px;
    

        }
        .login-btn:hover{
         color: blue;  

        }


        .buy-now-btn {
            background-color: blue;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        footer {
            background-color: black;
            padding: 30px 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }

        .footer-links {
            display: flex;
            justify-content: space-around;
        }
        .h2{
            color:blue;
        }




            
        
    </style>


<body id="page-top">
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
        <div class="container">
            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto my-2 my-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php?page=home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="movies.php?page=movies">Movie</a></li>
                    <li class="nav-item"><a class="nav-link" href="theaters.php">Theater</a></li>
                    <p>
                        <a href="logout.php" class="btn btn-danger ml-3">Sign Out of Your Account</a>
                    </p>
                </ul>
            </div>
        </div>
    </nav>

    <?php
   
    $servername = "localhost";
    $username = "root"; 
    $password = ""; 
    $dbname = "theater_db"; 

    $conn = new mysqli($servername, $username, $password, $dbname);

   
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

   
    $sql = "SELECT * FROM slider";
    $result = $conn->query($sql);
    ?>

    <div class="slider-container">
        <div class="slider-wrapper">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <section class="slider" style="background-image: url('<?php echo $row['image']; ?>');">
                        <div class="slider-content">
                            <h1 class="gradient-text"><?php echo $row['title']; ?></h1>
                        </div>
                    </section>
                <?php endwhile; ?>
            <?php else: ?>
                <section class="slider" style="background-color: grey;">
                    <div class="slider-content">
                        <h1>No Slides Available</h1>
                    </div>
                </section>
            <?php endif; ?>
        </div>
        <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
        <button class="next" onclick="moveSlide(1)">&#10095;</button>
    </div>

    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slider');
        const totalSlides = slides.length;

        function showSlide(index) {
            currentSlide = (index + totalSlides) % totalSlides;
            const sliderWrapper = document.querySelector('.slider-wrapper');
            sliderWrapper.style.transform = `translateX(-${currentSlide * 100}%)`;
        }

        function moveSlide(direction) {
            showSlide(currentSlide + direction);
        }

        setInterval(() => {
            moveSlide(1);
        }, 5000);

        showSlide(currentSlide);
    </script>
       

       <section class="movie-section">
        <div class="movie-tabs">
            <h2>Movies</h2>
            <div class="tabs">
                <a href="index.php" class="tab-link active">Now Playing</a>
                <a href="comingsoon.php" class="tab-link">Coming Soon</a>
            </div>
        </div>


    <?php

    $conn = new mysqli($servername, $username, $password, $dbname);
    $sql = "SELECT * FROM movie";
    $result = $conn->query($sql);
    ?>

    <section class="movie-section">
        <h2>Available Movies</h2>
        <div class="movie-cards">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="movie-card">
                        <div class="movie-poster">
                            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        </div>
                        <div class="movie-name"><?php echo $row['name']; ?></div>
                        <button class="buy-now-btn" onclick="window.location.href='adminweb.php'">Book Now</button>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No movies available.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php $conn->close(); ?>

    <footer class="bg-light py-5">
        <div class="container">
            <div class="small text-center text-muted">Copyright © 2024 - Movie Theater Seat Reservation System</div>
        </div>
    </footer>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
        
    <?php include('footer.php'); ?>
	<div class="content">
  
  	<?php if (isset($_SESSION['success'])) : ?>
      <div class="error success" >
      	<h3>
          <?php 
          	echo $_SESSION['success']; 
          	unset($_SESSION['success']);
          ?>
      	</h3>
      </div>
  	<?php endif ?>

</body>
</html>
