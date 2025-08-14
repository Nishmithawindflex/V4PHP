<?php include 'header.php'; ?>
	
	
<!-- Start of Breadcrumb section
	============================================= -->
	<section id="clinox-breadcrumb" class="clinox-breadcrumb-section position-relative top-position" data-background="assets/img/bg/br-bg1.jpg">
		<div class="banner-shape position-absolute"><img src="assets/img/bg/GAL.jpg" alt=""></div>
		<div class="container">
			<div class="breadcrumb-content headline ul-li position-relative">
				<h2>Contact Us</h2>
				<ul>
				<li><a href="index.php" style="text-decoration:none;">Home</a></li>

					<li>Contact Us</li>
				</ul>
			</div>
		</div>
	</section>	
<!-- End of Breadcrumb section
	============================================= -->

<!-- Start of Booking form section
	============================================= -->
	<section id="clinox-booking-form" class="clinox-booking-form-section page-section-padding">
		<div class="container">
			<div class="booking-form-content">
				<div class="row">
					<div class="col-lg-6">
						<div class="booking-form-img">
							<div class="clinox-faq-img-wrap position-relative">
								<span class="bg-shape position-absolute"></span>
								<div class="faq-img1 bg-img-area">
									<img src="assets/img/about/last.jpg" alt="">
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="clinox-contact-form-wrap">
							<div class="clinox-section-title headline pera-content">
								<span class="sub-title" style="font-family: 'Times New Roman', serif; font-size: 32px;">Get In Touch</span>

								<h2>Have Any
									<span>Question?</span>
								</h2>
							</div>
							<div class="clinox-contact-form">
								<form action="#" method="get">
									<div class="row">
										<div class="col-md-6">
											<input type="text" name="name" placeholder="Name">
										</div>
										<div class="col-md-6">
											<input type="email" name="email" placeholder="Email">
										</div>
										<div class="col-md-6">
											<input type="text" name="phone" placeholder="Phone">
										</div>
										<div class="col-md-6">
											<div class="service-select position-relative">
												<select name="#">
													<option value="#">Service</option>
													<option value="#">Dismantling</option>
													<option value="#">Installation</option>
													<option value="#">Repair Service</option>
													<option value="#">Deep Cleaning Service</option>
													<option value="#">Chimney Pipe Installation</option>
													<option value="#">Hob Cleaning Service</option>
												</select>
											</div>
										</div>
										<div class="col-md-12">
											<textarea name="message" placeholder="Message"></textarea>
										</div>
									</div>
									<button type="submit">Submit Now</button>
								</form>
							</div>
						</div>
					</div>
				</div>
				<div class="booking-form-cta-content">
					<div class="clinox-section-title text-center headline pera-content">
						<span class="sub-title" style="font-family: 'Times New Roman', serif; font-size: 32px;">Contact Us</span>

						<h2>Contact
							<span>Information.</span>
						</h2>
					</div>
					<div class="row justify-content-center">
						<div class="col-lg-4 col-md-6">
							<div class="booking-cta-item d-flex">
								<div class="inner-icon">
									<img src="assets/img/icon/ic15.png" alt="">
								</div>
								<div class="inner-text headline">
									<h4>Office Address:</h4>
									<span>Judicial layout , gkvk , Yelahanka, Bangalore</span>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-6">
							<div class="booking-cta-item d-flex">
								<div class="inner-icon">
									<img src="assets/img/icon/ic16.png" alt="">
								</div>
								<div class="inner-text headline">
									<h4>Mail Us </h4>
									<span>charvikachimneyhobservices@gmail.com</span>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-6">
							<div class="booking-cta-item d-flex">
								<div class="inner-icon">
									<img src="assets/img/icon/ic17.png" alt="">
								</div>
								<div class="inner-text headline">
									<h4>Call Us</h4>
									<span>(+91) 6362890675</span>
									
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>	
<!-- End of Booking form section
	============================================= -->		

<?php include 'footer.php'; ?>


	<!-- For Js Library -->
	<script src="assets/js/jquery.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="assets/js/popper.min.js"></script>
	<script src="assets/js/jquery.magnific-popup.min.js"></script>
	<script src="assets/js/appear.js"></script>
	<script src="assets/js/slick.js"></script>
	<script src="assets/js/jquery.counterup.min.js"></script>
	<script src="assets/js/waypoints.min.js"></script>
	<script src="assets/js/imagesloaded.pkgd.min.js"></script>
	<script src="assets/js/jquery.filterizr.js"></script>
	<script src="assets/js/wow.min.js"></script>
	<script src="assets/js/gmap3.min.js"></script>
	<script src='http://maps.google.com/maps/api/js?key=AIzaSyB6w8j2weabWNNnmQbh4Vsi2-sd7Sqv5zM&#038;ver=5.3.2'></script>
	<script src="assets/js/script.js"></script>
	<!-- Bootstrap JS Bundle -->

	<script>
		const video = document.getElementById('aboutVideo');
	  
		const observer = new IntersectionObserver(
		  (entries) => {
			entries.forEach(entry => {
			  if (entry.isIntersecting) {
				video.play();
			  } else {
				video.pause();
			  }
			});
		  },
		  { threshold: 0.5 }
		);
	  
		observer.observe(video);
	  </script>
<!-- Floating Contact Buttons -->
<div class="floating-buttons" style="position:fixed">
	<a href="tel:+916362890675" class="call-btn" title="Call Us">
        📞
    </a>
    <a href="https://wa.me/916362890675" target="_blank" class="chat-btn" title="Chat with us">
        <img src="assets/img/logo/whatsapp-logo.png" alt="Chat with us">
    </a>
</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.getElementById("mobile-menu-toggle");
    const mobileNav = document.getElementById("mobile-nav");

    toggleBtn.addEventListener("click", function () {
        if (mobileNav.style.display === "none" || mobileNav.style.display === "") {
            mobileNav.style.display = "block";
        } else {
            mobileNav.style.display = "none";
        }
    });
});
</script>

</body>
</html>		