<div class="footer">
    <div class="wrap">
        <div class="footer-top">
            <div class="col_1_of_4 span_1_of_4">
                <div class="footer-nav">
                    <ul>
                        <li><a href="index.php">Home</a></li>  
                        <li><a href="movies_events.php">Movies</a></li>
                        <li><a href="theaters.php">theater</a></li>
                    </ul>
                </div>
            </div>
            <div class="col_1_of_4 span_1_of_4">
                <div class="textcontact">
                    <p><strong>Theatre Assistance</strong><br>
                        Online Movie Booking System<br>
                        Phone: <a href="tel:6969786969">0703274145</a><br>
                    </p>
                </div>
            </div>
            <div class="col_1_of_4 span_1_of_4">
                <div class="call_info">
                    <p class="txt_3">Call us toll free:</p>
                    <p class="txt_4"><a href="tel:120069639669">1 200 696 39669</a></p>
                </div>
            </div>
            <div class="col_1_of_4 span_1_of_4">
                <div class="social">
                    <a href="#"><img src="image/fb.png" alt="Facebook"/></a>
                    <a href="#"><img src="image/twitter.png" alt="Twitter"/></a>
                    <a href="#"><img src="image/dribble.png" alt="Dribbble"/></a>
                    <a href="#"><img src="image/printrest.png" alt="Pinterest"/></a>
                </div>
            </div>
            <div class="clear"></div>
        </div>
    </div>
</div>
</body>
</html>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.footer {
    background-color: #333;
    color: #fff;
    padding: 40px 0;
}

.footer-top {
    display: flex;
    justify-content: space-between;
    max-width: 1200px;
    margin: 0 auto;
}

.footer-nav ul {
    list-style: none;
}

.footer-nav ul li {
    margin-bottom: 10px;
}

.footer-nav ul li a {
    color: #fff;
    text-decoration: none;
    font-size: 16px;
    font-weight: 500;
    transition: color 0.3s ease;
}

.footer-nav ul li a:hover {
    color: #ca072b;
}

.textcontact, .call_info, .social {
    font-size: 14px;
    line-height: 1.8em;
}

.textcontact p, .call_info p {
    margin-bottom: 10px;
}

.txt_3 {
    font-weight: bold;
}

.txt_4 {
    font-size: 18px;
    font-weight: bold;
}

.txt_4 a {
    color: #ca072b;
    text-decoration: none;
}

.txt_4 a:hover {
    text-decoration: underline;
}

.social a {
    margin-right: 10px;
    display: inline-block;
}

.social a img {
    width: 30px;
    transition: transform 0.3s ease;
}

.social a:hover img {
    transform: scale(1.1);
}

.clear {
    clear: both;
}

@media only screen and (max-width: 768px) {
    .footer-top {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .footer-nav ul li {
        display: inline;
        margin-right: 15px;
    }

    .footer-nav ul li:last-child {
        margin-right: 0;
    }
}
</style>
