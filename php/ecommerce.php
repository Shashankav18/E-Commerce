<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="css/style/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
	<title>DBMS miniproject</title>
</head>
<body>
	<section id="header">
		<h2 class="dbms">DBMS</h2>
		<div>
			<ul id="navbar">
				<li><a href="ecommerce.html" class="active">Home</a></li>
				<li><a href="shop.html">Shop</a></li>
				<li><a href="about.html">About</a></li>
				<li><a href="contact.html">Contact</a></li>
				<li><a href="php/login.php"><i class="fa-solid fa-right-from-bracket"></i></a></li>
			</ul>
		</div>
	</section>
	<section id="hero">
		<h4>Trade-in-offer</h4>
		<h2>Super value deals</h2>
		<h1>On all product</h1>
		<p>Save more with coupons & up to 40% off!</p>
		<a href="shop.html"><button>Shop Now</button></a>
		
	</section>

	<section id="feature" class="section-p1">
		<div class="fe-box">
			<img src="">
			<h6>Free shipping</h6>
		</div>
		<div class="fe-box">
			<img src="">
			<h6>Online Order</h6>
		</div>
		<div class="fe-box">
			<img src="">
			<h6>Save Money</h6>
		</div>
		<div class="fe-box">
			<img src="">
			<h6>Support 24/7</h6>
		</div>
	</section>

	<section id="product1" class="section-p1">
		<h2>Featured Product</h2>
		<p>Summer Collection New Morden Design</p>
		<div class="pro-container">
			<div class="pro"  onclick="window.location.href='provivo.html'">
				<img src="vivo.png">
				<div class="des">
					<span>Vivo</span>
					<h5>Vivo x100 5G</h5>
					<div class="star">⭐⭐⭐⭐⭐

					</div>
					<h4>$790</h4>
				</div>
				<a href="#" style="text-decoration: none;" class="cart">🛒</a>
			</div>
			<div class="pro"  onclick="window.location.href='prorog.html'">
				<img src="lap.png">
				<div class="des">
					<span>Asus</span>
					<h5>ASUS ROG Strix Scar 17 SE</h5>
					<div class="star">⭐⭐⭐⭐⭐
					</div>
					<h4>$1300</h4>
				</div>
				<a href="#" style="text-decoration: none;" class="cart">🛒</a>
			</div>
			<div class="pro"  onclick="window.location.href='prowatch.html'">
				<img src="watch.png">
				<div class="des">
					<span>Samsung</span>
					<h5>SAMSUNG Galaxy Watch6</h5>
					<div class="star">⭐⭐⭐⭐⭐
					</div>
					<h4>$300</h4>
				</div>
				<a href="#" style="text-decoration: none;" class="cart">🛒</a>
			</div>
			<div class="pro"  onclick="window.location.href='prosony.html'">
				<img src="head.png">
				<div class="des">
					<span>Sony</span>
					<h5>SONY WH-XB910N </h5>
					<div class="star">⭐⭐⭐⭐⭐
					</div>
					<h4>$120</h4>
				</div>
				<a href="#" style="text-decoration: none;" class="cart">🛒</a>
			</div>
		</div>
	</section>

	<section id="banner" class="section-m1">
			<h4>Repair Services</h4>
			<h2>Up to <span>40% Off</span> All Gadgets & Accessories</h2>
			<button class="normal">Explore More</button>
		</section>

		<section id="product1" class="section-p1">
		<h2>New Arrivals</h2>
		<p>Winter Collection New Morden Gadgets</p>
		<div class="pro-container">
		
				<div class="pro"  onclick="window.location.href='promac.html'">
				<img src="mac.png">
				<div class="des">
					<span>Apple</span>
					<h5>Macbook Air Apple M2</h5>
					<div class="star">⭐⭐⭐⭐⭐
					</div>
					<h4>$1300</h4>
				</div>
				<a href="#" style="text-decoration: none;" class="cart">🛒</a>
			</div>
			<div class="pro"  onclick="window.location.href='prosam.html'">
				<img src="sam.png">
				<div class="des">
					<span>Samsung</span>
					<h5>Samsung s24 ultra</h5>
					<div class="star">⭐⭐⭐⭐⭐
					</div>
					<h4>$1090</h4>
				</div>
				<a href="#" style="text-decoration: none;" class="cart">🛒</a>
			</div>
			<div class="pro"  onclick="window.location.href='proiphone.html'">
				<img src="iphone.png">
				<div class="des">
					<span>Apple</span>
					<h5>Iphone 15 pro max</h5>
					<div class="star">⭐⭐⭐⭐⭐
					</div>
					<h4>$1100</h4>
				</div>
				<a href="#" style="text-decoration: none;" class="cart">🛒</a>
			</div>
			<div class="pro"  onclick="window.location.href='prohover.html'">
				<img src="hover.png">
				<div class="des">
					<span>Hover</span>
					<h5>Hover Air 1</h5>
					<div class="star">⭐⭐⭐⭐⭐
					</div>
					<h4>$250</h4>
				</div>
				<a href="#" style="text-decoration: none;" class="cart">🛒</a>
			</div>
		</div>
	</section>


	

	<section id="newsletter" class="section-p1 section-m1">
		<div class="newstext">
			<h4>Sign Up For Newsletters</h4>
			<p>Get E-mail updates about our latest shop and <span>special offers.</span></p>
		</div>
		<div class="form" >
			<form action="php/connect2.php" method="post" style="display: flex;">
			<input type="text" name="email" placeholder="enter the e-mail">
			<button class="normal" name="Submit">Sign-Up</button>
		</form>
		</div>
	</section>

	<footer class="section-p1">
		<div class="col" >
			<h4 style="font-size:27px;">DBMS</h4><br>
			<h5 style="font-size: 18px;">Contact</h5>
			<p><b>Address:</b>Srinivas Institute of Technology</p>
			<p><b>Phone:</b>(+91) 6948503485 /(+91) 6446346346</p>
			<p><strong>Hours</strong> 10:00 - 18.00 Mon-Sat</p>
			<p><strong>Follow Us</strong></p>
			<div class="icon">
			<i class="fa-brands fa-instagram"></i>		<i class="fa-brands fa-facebook"></i>
			<i class="fa-brands fa-github"></i>
			<i class="fa-brands fa-linkedin"></i>
		</div>
		</div>
		<div class="col">
			<h4>About</h4>
			<a href="#">About Us</a>
			<a href="#">Privacy Policy</a>
			<a href="#">Delivery information</a>
			<a href="#">Terms & Conditions</a>
			<a href="#">Contact Us</a>
		</div>
		<div class="col">
			<h4>My Account</h4>
			<a href="#">Sign In</a>
			<a href="#">View Cart</a>
			<a href="#">My Wishist</a>
			<a href="#">Track My Order</a>
			<a href="#">Help</a>
		</div>

		<div class="col install">
			<h4>Install</h4>
			<p>From Google play or App Store to download </p>
			<div class="icon">			<i class="fa-brands fa-google-play"></i>
			<i class="fa-brands fa-app-store"></i>
			<p>Secured Payment Gateways</p>
			<i class="fa-brands fa-cc-visa"></i>
			<i class="fa-brands fa-google-pay"></i>
			<i class="fa-brands fa-paypal"></i>
		</div>
		</div>

		<div class="copyright">
			<p>DMBS Ecommerce Mini Project ©️</p>
		</div>
	</footer>

	
<script src="script.js"></script>
</body>
</html>