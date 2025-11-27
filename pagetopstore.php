<!-- TOP -->
<section class="banner-bottom-w3layouts " id="services" style="margin-top:4.5rem;">
		<div class="container-fluid pl-5 pr-5">
      <div class="row">
      <h1 class="title-w3  mb-2 text-dark font-weight-bold">Car Service Center In <?php echo $subZone ;?> ,<?php echo $city ;?> </h1>  
      </div>

			<div class="row">
				
					<div class="col-md-4 col-12 border-right border-info">
          <div class="card border-0 " >
                  <h3 class="card-header heading  border-bottom border-secondary" id="speakableIntro" title="<?php echo $storeDetail['title'];?>"> <?php echo $storeDetail['title'];?> </h3>
                 
                  <div class="card-body" >
                    <ul class="list-unstyled info-group">
                      
                      <li class="my-1">
                      
                        <div class="d-flex">
                        <div class="mr-2"><img src="images/icon/car-repair.png" style="width:25px;"></div> 
                        <div><span><?php echo $storeAddress;?>
                         <br/><?php echo $city;?>, <?php echo $storeAddressArray['postalCode'];?></span>
                        </div>
 
                        </div>
                      </li>
                      <li class="my-1">
                      
                      <div class="d-flex">
                     <div class="mr-2"> 
                      <img src="images/icon/location.png" style="width:25px;">
</div>
<div> <span><?php echo $subZone ;?> ,<?php echo $city ;?> ,<?php echo $state;?></span>
</div>

                      </div>
                    </li>

                    <li class="my-1">
                      
                      <div class="d-flex">
                     <div class="mr-2"> 
                      <img src="images/icon/phone.png" style="width:25px;">
                    </div>
                    <div> <span><a href="tel:<?php echo $storePhoneArray['primaryPhone'];?>"> 
                    <?php echo $storePhoneArray['primaryPhone'];?> </a></span>
                    </div>

                      </div>
                    </li>

                    <li class=" my-3">
                      
                      <div class="info-text">
                      <a href="tel:<?php echo $storePhoneArray['primaryPhone'];?>" class="btn btn-primary p-2 px-4 mx-1">Call</a> 
                      <a href="https://www.google.com/maps/place/<?php echo $storeLatlngArray['latitude'].','.$storeLatlngArray['longitude'];?>" class="btn btn-primary p-2 px-4 mx-1">Map <i class="fa fa-map-marker"></i></a>
                      </div>
                    </li>

               <?php if(isset($storeTiminingArray['periods']) && count($storeTiminingArray['periods'])>0){ ?>

                      <li class="my-3">
                        <div class="d-flex">
                      <div class="mr-2"> 
                      <img src="images/icon/clock.png" style="width:25px;">
                    </div>
                    <div> 
                    <span class="font-weight-bold">Business Hour</span><br/>
                    <span class="info-text"><span class="font-weight-bold">Mon - Sun :</span> <?php echo $storeTiminingArray['periods'][0]['openTime']['hours'];?>AM - <?php echo ($storeTiminingArray['periods'][0]['closeTime']['hours']-12);?>PM</span>
                    </div>
                  </div>

                      </li>

                      <?php } ?>
                      
                      <li class="my-3">
                        <div class="d-flex">
                      <div class="mr-2"> 
                      <img src="images/icon/cashless-payment.png" style="width:25px;">
                    </div>
                    <div> 
                    <span class="font-weight-bold">Payment Options</span>
                    <div class="row mx-auto mt-2" >
<div class="col-md-6 col-6 pl-0"><i class="fa fa-check"></i> Cash</div>
<div class="col-md-6 col-6 pl-0"><i class="fa fa-check"></i> Master Card</div>
<div class="col-md-6 col-6 pl-0"><i class="fa fa-check"></i> Debit Card</div>
<div class="col-md-6 col-6 pl-0"><i class="fa fa-check"></i> Visa</div>
<div class="col-md-6 col-6 pl-0"><i class="fa fa-check"></i> Paytm</div>
<div class="col-md-6 col-6 pl-0"><i class="fa fa-check"></i> Bhim UPI</div>
               </div>


                    </div>
                  </div>

                      </li>


                    </ul>
                  </div>
                </div>

<?php if(count($storeMediaArray)>0){ ?>
<!-- Image Slider -->
<?php include('photos-slider.php'); ?>
<!-- Image Slider -->
<?php } ?>

<?php if(count($storeReviewsArray)>0){ ?>
	
                <?php include('pagereview.php'); ?>
<?php } ?>

  </div>
				
  <div class="col-md-8 col-12">

  <!-- <div class="col-lg-5 pt-sm-5 d-flex align-items-center justify-content-center px-5 "> -->
					<div class="comment-top formBoxShadow">
						<h3 class="text-dark font-weight-bold">A Simpler Way To Car Service</h3>
            <p>Get instant service quote</p>
						<form id="selectBrandModel" class="mt-2">
							<div class="form-group">
								<select
									onchange="getAllCarModels(this.value, $('.car_model_price'));createCookie('selected_carBrandModel', '', 10);"
									name="car_brand" class="car_brand list">
									<option>Select Your Brand</option>
								</select>
							</div>

							<div class="form-group">
								<select
									onchange="createCookie('selected_carBrandModel', this.value, 10);makeSubmitActive('#selectBrandModel');"
									class="car_model_price" id="form_brandModel" name="car_model">
									<option>Select Your Model</option>
								</select>
							</div>
							<div class="form-group">
								<input type="text" placeholder="Enter Mobile No." minlength="10" maxlength="10"
									id="mobile" name="mobile" required="" onpaste="return false;"
									onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							<input disabled type="submit" name="submit" value="Check Price"
								class="btn btn-block button-style mt-sm-4 mt-4 mb-3">
						</form>
					</div>
				<!-- </div> -->


<!-- services -->
<section class="banner-bottom-w3layouts py-3" id="services">
		<div class="container-fluid pl-5 pr-5 ">
			<div class="row">
				<div class="col-12"><br/>
					<h3 class="title-w3 mb-sm-5 mb-4 text-dark font-weight-bold">Car Service Available In <?php echo $storeDetail['title'];?></h3>
					<p class="title-para mx-auto mb-sm-5 mb-4">Find the best service packages for your car. Select from a wide range of car services, from general service, car wash, accidental repair  to custom repairs, cashless insurance claims and much more. 
					</p>
				</div>
				<div class="col-12">
					<div class="row pt-sm-4">
					
					<div class="col-lg-3 col-sm-6 col-6 about-in text-center">
						<div class="card">
							<div class="card-body">
								<a href="https://vehiclecare.in" class="text-secondary" class="text-secondary"> 
									<img style="width:60%;" alt="Car Wash" 
									src="images/service/washingdetailing.svg">
									<h5 class="card-title mb-3"> car wash</h5>
								</a>
							</div>
						</div>
					</div>
					

					<div class="col-lg-3 col-sm-6 col-6 about-in text-center">
						<div class="card">
							<div class="card-body">
								<a href="https://vehiclecare.in" class="text-secondary" class="text-secondary"> 
									<img style="width:60%;" alt="wheel care" 
									src="images/service/wheelcare.svg">
									<h5 class="card-title mb-3"> wheel care</h5>
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-sm-6 col-6 about-in text-center">
						<div class="card">
							<div class="card-body">
								<a href="https://vehiclecare.in" class="text-secondary"> 
									<img style="width:60%;" alt="car ac repair" 
									src="images/service/acrepair.svg">
									<h5 class="card-title mb-3"> car ac repair</h5>
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-sm-6 col-6 about-in text-center">
						<div class="card">
							<div class="card-body">
								<a href="https://vehiclecare.in" class="text-secondary" class="text-secondary"> 
									<img style="width:60%;" alt="car batteries" src="images/service/batteriessupport.svg">
									<h5 class="card-title mb-3"> car battery</h5>
								</a>
							</div>
						</div>
					</div>
					</div>

					<div class="row mt-lg-4">
					<div class="col-lg-3 col-sm-6 col-6 about-in text-center">
						<div class="card">
							<div class="card-body">
								<a href="https://vehiclecare.in" class="text-secondary" class="text-secondary"> 
									<img style="width:60%;" alt="denting & painting" 
									src="images/service/dentingpainting.svg">
									<h5 class="card-title mb-3"> denting & painting </h5>
								</a>
							</div>
						</div>
					</div>

					<div class="col-lg-3 col-sm-6 col-6 about-in text-center">
						<div class="card">
							<div class="card-body">
								<a href="https://vehiclecare.in" class="text-secondary" class="text-secondary"> 
									<img style="width:60%;" alt="custom repairs" 
									src="images/service/customrepairs.svg">
									<h5 class="card-title mb-3"> custom repairs </h5>
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-sm-6 col-6 about-in text-center">
						<div class="card">
							<div class="card-body">
								<a href="https://vehiclecare.in" class="text-secondary" class="text-secondary"> 
									<img style="width:60%;" alt="periodic service" 
									src="images/service/periodicservice.svg">
									<h5 class="card-title mb-3"> periodic service</h5>
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-sm-6 col-6 about-in text-center">
						<div class="card">
							<div class="card-body">
								<a href="https://vehiclecare.in" class="text-secondary" class="text-secondary"> 
									<img style="width:60%;" alt="insurance claim" 
									src="images/service/insuranceclaim.svg">
									<h5 class="card-title mb-3"> insurance claim</h5>
								</a>
							</div>
						</div>
					</div>
					
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- //services -->




</div>
				
				
			</div>
		</div>
	</section>
	<!-- //TOP -->

  <script>
    $selectCarBrand = $('.car_brand.list');
    $body = $('body');
    const citySelectedName = 'gurgaon';

	$(document).ready(function () {
			
				getAllCarBrands();
				
			});


      const getAllCarBrands = () => {
				getBrandNamesPageStore((response) => {
					result = JSON.parse(response);
					$selectCarBrand.html('');
					$selectCarBrand.append('<option value="">Select Your Brand</option>');

					$.each(result, function (key, val) {
						var brand = val.car_brand;
						var id = val.id;
						$selectCarBrand.append('<option name="' + brand + '" value="' + id + '">' + brand + '</option>');
					});
				});
			}

      const getAllCarModels = (id, $selectCarModel) => {
				createCookie('selected_carBrandName', id, 1);
				getModelNamesPageStore(id, (response) => {
					result = JSON.parse(response);
					$selectCarModel.html('');
					$selectCarModel.append('<option value="">Select Your Model</option>');

					$.each(result, function (key, val) {
						var brand = val.model_name;
						var id = val.id;
						$selectCarModel.append('<option name="' + brand + '" value="' + id + '">' + brand + '</option>');
					});
				});
			}


  const getModelNamesPageStore = (id, callback) => {
    $.ajax({
      type: "POST",
      url: "<?php echo $websiteDomain;?>/stores/controller/index.php?task=getCarModels",
      data:{brandId: id},
      success: function(result){
        callback(result);
      }
    });
  }
      const getBrandNamesPageStore = (callback) => {
    $.ajax({
      type: "POST",
      url: "<?php echo $websiteDomain;?>/stores/controller/index.php?task=getCarBrands",
      success: function(result){
        callback(result);
      }
    });
  }

  const makeSubmitActive = (id) => {
				$(id).find('input[type="submit"]').prop('disabled', false);
			}

      const saveServiceQueryPageStore = (params, callback) => {
    $.ajax({
      type: "POST",
      url: "<?php echo $websiteDomain;?>/stores/controller/index.php?task=saveServiceQuery",
      data: {...params},
      success: function(result){
        sendWhatsappEnquiryMessage(params, response => {});
        callback(result);
      }
    });
  }

  const getCarDetailsPageStore = (params, callback) => {
    $.ajax({
      type: "POST",
      url: "<?php echo $websiteDomain;?>/stores/controller/index.php?task=getCarDetails",
      data: {modelId: params.modelId, brandId: params.brandId},
      success: function(result){
        callback(result);
      }
    });
  }


      $body.on('submit', '#selectBrandModel', (event) => {
				event.preventDefault();
				var carBrand = $('.car_brand').val().trim();
				var carModel = $('.car_model_price').val().trim();
				var mobile = $('#mobile').val().trim();
				var target = 'Workshop Locator';
				city = citySelectedName;
				if (!city) { city = "gurgaon"; }
				createCookie('userMobile', mobile, 10);
				saveServiceQueryPageStore({ mobile, target, carBrand, carModel, city }, (response) => {
					getCarDetailsPageStore({ brandId: carBrand, modelId: carModel }, (response) => {
						result = JSON.parse(response);
						//http://127.0.0.2/gurgaon/services/periodic-car-services/audi-a3-petrol
						
						location.href = `<?php echo $websiteDomain;?>/${citySelectedName}/services/periodic-car-services/${result.brand.replace(/ /g, "-").toLowerCase()}-${result.model.replace(/ /g, "-").toLowerCase()}`;
					});
				});

			});

</script>
  