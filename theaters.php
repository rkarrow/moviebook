<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Movie Theater | Seat Reservation</title>
    <link src="admin/assets/font-awesome/css/all.js"/>
    <script src="admin/assets/vendor/jquery/jquery.min.js"></script>
    <script src="admin/assets/font-awesome/js/all.js"></script>
    <link href="css/movie.css" rel="stylesheet" />
</head>
<style>
body {
            font-family: 'Times New Roman', Times, serif;
            background-color: black;
            color: white;
            text-align: center;
            background-image: url("image/cinema.jpg");
            background-size: cover;
        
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

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: black;
            background-image: url("image/cinema.jpg");
            background-size: cover;
        }

        header .logo {
            font-size: 24px;
        }

        header nav ul {
            list-style: none;
            display: flex;
            margin: 10px;
            padding: 18px;
        }

        header nav ul li {
            margin: 0 15px;
        }

        header nav ul li a {
            text-decoration: none;
            color:white;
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
        .search-bar {
            text-align: center;
            margin: 20px 0;
        }

        .search-bar input {
            padding: 10px;
            width: 250px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .theaters {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            padding: 20px;
            background-color: black;
            background-image: url("assets/img/back.jpg");
            background-size: cover;
            color: white;
        }

        .theater {
            text-align: center;

        }
        .theater img{
            width: 100%;
            height: 100%;
        
            background-color: black;
            border: 1px solid black;
        }

        .image-placeholder {
            width: 100px;
            height: 150px;
            background-color: white;
            margin: 0 auto;
        }

        .rating {
            margin-top: 5px;
        }

        footer {
            background-color: black;
            padding: 20px;
            text-align: center;
        }

        .footer-heading {
            display: flex;
            justify-content: space-between;
            padding: 20px 50px;
        }

        .footer-links {
            margin-top: 20px;
        }

        .footer-links a {
            display: block;
            margin: 5px 0;
            text-decoration: none;
            color: black;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }
        .cinema{
            color: white;
        }
		</style>
<body id="page-top">
    <!-- Navigation Bar -->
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
                </ul>
            </div>
        </div>
    </nav>

    <!-- Display Date Below Navigation -->
    <header>
        <div class="date-container" style="text-align:center; padding: 20px 0;">
            <p><?php echo date("l, F j, Y"); ?></p>
        </div>
    </header>

    <main>
        <!-- Theaters Section -->
        <div class="theaters">
            <div class="theater">
                <div class="image-placeholder">
                    <a href="thaters/milano.html" target="blank">
                        <img src="image/Seat.jpeg" alt="Milano Theater">
                    </a>
                </div>
                <p>Milano</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>
            <div class="theater">
                <div class="image-placeholder">
                <a href="thaters/edccinema.html" target="blank">
                    <img src="image/Edc.jpg" alt="EDC Cinema">
    </a>
                </div>
                <p>EDC Cinema</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>
            <div class="theater">
                <div class="image-placeholder">
                <a href="thaters/imax.html" target="blank">
                    <img src="image/how-imax-3d-works-featured-image-1-1 (1).webp" alt="IMAX 3D">
    </a>
                </div>
                <p>IMAX 3D</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>

            <div class="theater">
                <div class="image-placeholder">
                <a href="thaters/wilmax.html" target="blank"> 
                    <img src="image/336643496_5763407480434695_6101823832660320924_n.jpg" alt="Willmax">
    </a>
                </div>
                <p>Willmax</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>
            <div class="theater">
                <div class="image-placeholder">
                <a href="thaters/jothi.html" target="blank"> 
                    <img src="image/_1f08bdd6-24bb-4a74-838c-812407f91baa.jpeg" alt="Jothi Theater">
    </a>
                </div>

                <p>Jothi</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>
            <div class="theater">
                <div class="image-placeholder">
                <a href="thaters/samantha.html" target="blank"> 
                    <img src="image/image.jpg" alt="Regal Theater">
    </a>
                </div>
                <p>Regal</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>
            <div class="theater">
                <div class="image-placeholder">
                <a href="thaters/tower.html" target="blank"> 
                    <img src="image/MSLP7413.jpg" alt="Tower Theater">
    </a>
                </div>
                <p>Tower</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>
            <div class="theater">
                <div class="image-placeholder">
                <a href="thaters/sinexpo.html" target="blank"> 
                    <img src="image/40f03cd2-d971-4654-b874-074da66beb5b (1).jpg" alt="Cenexpo 3D">
    </a>
                </div>
                <p>Cinexpo 3D</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>
            <div class="theater">
                <div class="image-placeholder">
                <a href="thaters/savoy metro.html" target="blank"> 
                    <img src="image/37988f18-13ff-4e27-8973-ff9ffbcd08f6.jpg" alt="Savoy Metro">
    </a>
                </div>
                <p>Savoy Metro</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>
            <div class="theater">
                <div class="image-placeholder">
                <a href="thaters/cinemax.html" target="blank"> 
                    <img src="image/theater_8_5e1eaab8ce12a_cinemax3D_jaela_logo.jpg" alt="Cinemax 3D">
    </a>
                </div>
                <p>Cinemax 3D</p>
                <div class="rating">☆☆☆☆☆</div>
            </div>
        </div>
    </main>

    <!-- Footer Section -->


    <!-- Bootstrap core JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS -->
    <script src="js/scripts.js"></script>
    <?php include('footer.php'); ?>
	<div class="content">
  	<!-- notification message -->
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
