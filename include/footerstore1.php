<!-- banner and form -->

<!-- //banner and form -->



<!-- footer -->
<footer>
	<div class="w3ls-footer-grids py-4" >
		<div class="container py-xl-2 py-lg-3">
			<div class="row">
				<div class="col-lg-12 text-center mb-4">
					<a class="navbar-brand font-weight-bold" href="index.html">
						<img src="images/logo.svg" class="logo">
					</a>
					<p class="mt-4">We pride ourselves on delivering the very best and hassle-free car services. Our cost-effective solutions and highly equipped workshops help our customers find the right solution for their car problems every day. We’ve made it easier to book car service on the go, choose from a wide range of car services, view estimates and get your right fit.
					</p>
					
					<p class="mt-3"><b>Address :</b> 704, 7th floor,Palm Court Sector 14 Gurgaon 122001.
						<br/>
						support@vehiclecare.in ,
						9911-0202-09,9355-302514
					</p>

					<div class="col-lg-12 w3social-icons text-center mt-lg-0 mt-3">
						<ul>
							<li>
								<a href="https://www.facebook.com/vehiclecare.in" class="nofollow" target="_blank">
									<i class="fa fa-facebook-f"></i> Facebook
								</a>
							</li>
							<li class="px-2">
								<a href="https://www.instagram.com/vehiclecare.in/?hl=en" class="nofollow" target="_blank">
									<i class="fa fa-instagram"></i> Instagram
								</a>
							</li>
							<li>
								<a href="https://twitter.com/vehiclecare1" class="nofollow" target="_blank">
									<i class="fa fa-twitter"></i> Twitter
								</a>
							</li>
							<li>
								<a href="https://www.linkedin.com/company/vehiclecare" class="nofollow" target="_blank">
									<i class="fa fa-linkedin"></i> Linkedin
								</a>
							</li>
							<li>
								<a href="https://www.youtube.com/c/VehicleCare" class="nofollow" target="_blank">
									<i class="fa fa-youtube"></i> Youtube
								</a>
							</li>
						</ul>
					</div>


				</div>
				
				
			</div>

			<div class="pt-lg-4 pt-3 text-center">
				<!-- copyright -->
				<p class="copy-right-grids mt-lg-1">© <script>document.write(new Date().getFullYear())</script> Copyright Houseneed Doorstep Services Private Limited. All rights reserved</a>
				</p>
				<!-- //copyright -->
			</div>
		</div>
	</div>
</footer>
<!-- //footer -->

<div class="modal fade" id="brandModelModal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Select Car Brand And Model</h5>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group col-md-12">
								<select onchange="onBrandChange(this.value, '.car_model_modal');" class="car_brand car_brand_modal form-control">
									<option>Select Your Brand</option>
								</select>
							</div>

							<div class="form-group col-md-12">
								<select onchange="getNewServiceList(this.value, '.car_brand_modal');" class="car_model_modal form-control">
									<option>Select Your Model</option>
								</select>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


<!-- Js files -->


<!-- fixed navigation -->
<script src="js/fixed-nav.js"></script>
<!-- //fixed navigation -->
<!-- optional js -->
<script src="js/actions.js"></script>
<!-- optional js -->
<!-- dropdown smooth -->


<script>
	$(document).ready(function () {
			$(".dropdown").hover(
				function () {
					$('.dropdown-menu', this).stop(true, true).slideDown("fast");
					$(this).toggleClass('open');
				},
				function () {
					$('.dropdown-menu', this).stop(true, true).slideUp("fast");
					$(this).toggleClass('open');
				}
			);
		});
	</script>
<!-- //dropdown smooth -->

<!-- search plugin -->




<script>
  $(window).load(function() {
 //   $('#loader').hide();
  });
</script>

<script>
//Get the button
//var mybutton = document.getElementById("myBtn");

// When the user scrolls down 20px from the top of the document, show the button
//window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    mybutton.style.display = "block";
  } else {
    mybutton.style.display = "none";
  }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}
</script>



<script src="js/bootstrap.js"></script>
<!-- Necessary-JavaScript-File-For-Bootstrap -->
<!-- //Js files -->