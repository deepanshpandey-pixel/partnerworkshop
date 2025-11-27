<?php 
//$connection = mysqli_connect("vc-dev-rds-database.cxz46hhszpxe.ap-south-1.rds.amazonaws.com","vc_rds_dev_admin","8KDxi8NY5X4NMWjoF8Zo","vehicle_care");

$connection = mysqli_connect("localhost","root","VehicleCare","vehicle_care");


define('F_APIKEY', "AIzaSyA1maZ4DWkW4jn2HCy7lze3pgpWCvZatqc");
define('F_AUTHDOMAIN', "AIzaSyA1maZ4DWkW4jn2HCy7lze3pgpWCvZatqc");
define('F_DATABASEURL', "AIzaSyA1maZ4DWkW4jn2HCy7lze3pgpWCvZatqc");
define('F_PROJECTID', "AIzaSyA1maZ4DWkW4jn2HCy7lze3pgpWCvZatqc");
define('F_STORAGEBUCKET', "AIzaSyA1maZ4DWkW4jn2HCy7lze3pgpWCvZatqc");
define('F_MESSAGINGSENDERID', "AIzaSyA1maZ4DWkW4jn2HCy7lze3pgpWCvZatqc");
define('F_APPID', "AIzaSyA1maZ4DWkW4jn2HCy7lze3pgpWCvZatqc");

 ?>

<?php 
//echo $actual_link = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$basePath = '/stores/';
$websiteDomain = 'https://vehiclecare.in';

if(!isset($_SERVER['REQUEST_URI']) || $_SERVER['REQUEST_URI'] == $basePath)
{
   // print_r('<h1>404</h1>');exit();
    header("Location: https://vehiclecare.in/stores/workshop-locator.php");
die();

}


function fixJSON($json) {
    $regex = <<<'REGEX'
~
    "[^"\\]*(?:\\.|[^"\\]*)*"
    (*SKIP)(*F)
  | '([^'\\]*(?:\\.|[^'\\]*)*)'
~x
REGEX;

    return preg_replace_callback($regex, function($matches) {
        return '"' . preg_replace('~\\\\.(*SKIP)(*F)|"~', '\\"', $matches[1]) . '"';
    }, $json);
}

function startRatingHtml($ratingT)
{
$textToNumber = array(
	'ONE'=> 1,
	'TWO'=> 2,
	'THREE'=> 3,
	'FOUR'=> 4,
	'FIVE'=> 5
);
$html = '';
$i =1;
for($i == 1;$i< 6;$i++)
{
	if($i <= $textToNumber[$ratingT])
	{
		$html .= '<a href="#"><i class="fa fa-star"></i></a>';
	}
	else{
		$html .= '<a href="#"><i class="fa fa-star start-inactive"></i></a>';
	}

}

return $html;
}


function startRatingWithHalfHtml($rating)
{

$html = '';

if($rating > 0 && $rating <=.5)
{
	$html = '<a href="#"><i class="fa fa-star-half"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a>';
}
elseif($rating > .5 && $rating <=1)
{
	$html = '<a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a>';
}
elseif($rating > 1 && $rating <=1.5)
{
	$html = '<a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star-half "></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a>';
}
elseif($rating > 1.5 && $rating <=2)
{
	$html = '<a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star "></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a>';
}
elseif($rating > 2 && $rating <=2.5)
{
	$html = '<a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star "></i></a><a href="#"><i class="fa fa-star-half"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a>';
}
elseif($rating > 2.5 && $rating <=3)
{
	$html = '<a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star "></i></a><a href="#"><i class="fa fa-star "></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a>';
}
elseif($rating > 3 && $rating <=3.5)
{
	$html = '<a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star "></i></a><a href="#"><i class="fa fa-star "></i></a><a href="#"><i class="fa fa-star-half"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a>';
}
elseif($rating > 3.5 && $rating <=4)
{
	$html = '<a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star "></i></a><a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star start-inactive"></i></a>';
}
elseif($rating > 4 && $rating <=4.5)
{
	$html = '<a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star-half"></i></a>';
}
elseif($rating > 4.5 && $rating <=5)
{
	$html = '<a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star"></i></a><a href="#"><i class="fa fa-star"></i></a>';
}
else{
	$html = '';
}


return $html;
}



$urlParam = explode('/',$_SERVER['REQUEST_URI']);
$urlPathSelected = end($urlParam);
// check if car-workshop-in- exist

$storeArr = explode('-',$urlPathSelected);
$store_id = end($storeArr);
//print_r($store_id);exit();
//  $sqlListing = "SELECT  store_listing_media.media,store_listing_review.reviews,rating,total_review FROM store_locator_listing
//  inner join store_listing_media on store_listing_media.location_id =  store_locator_listing.location_id inner join store_listing_review on 
//  store_listing_review.location_id = store_locator_listing.location_id WHERE store_id = '$store_id'";

$sqlListing = "SELECT store_locator_listing.* FROM store_locator_listing WHERE store_id = '$store_id'";

$queryListing = $connection->query($sqlListing);
$storeDetail = array();
while ($rowListing = $queryListing->fetch_assoc()) {
  $storeDetail = $rowListing;
}

if(count($storeDetail)< 1)
{
  print_r('<h1>404</h1>');exit();
}

$location_id = $storeDetail['location_id'];

// fetch media data
$sqlMedia = "SELECT media FROM store_listing_media WHERE location_id = '$location_id'";
$queryMedia = $connection->query($sqlMedia);
$mediaArray = array();
while ($rowMedia = $queryMedia->fetch_assoc()) {
	$mediaArray = $rowMedia;
}

// fetch Media Data

// fetch review data
$sqlReview = "SELECT reviews,rating,total_review FROM store_listing_review WHERE location_id = '$location_id'";
$queryReview = $connection->query($sqlReview);
$reviewArray = array();
while ($rowReview = $queryReview->fetch_assoc()) {
	$reviewArray = $rowReview;
}

// fetch review data

$titleArr = explode('-',$storeDetail['title']);


$workShopName = $titleArr[1];

$storeAddressArray  =  (array)json_decode(str_replace("'",'"',$storeDetail['storefront_address']),true);

$storeAddress =   implode(' ',$storeAddressArray['addressLines']);
$locality = $storeAddressArray['locality'];
$city = $storeDetail['city_name'];
$state = $storeAddressArray['administrativeArea'];
$subZone = $storeDetail['area_name_display'];
$storePhoneArray  =  (array)json_decode(str_replace("'",'"',$storeDetail['phone_numbers']),true);

// temp
$storePhoneArray['primaryPhone'] = '9355302514';

$storeTiminingArray = (array)json_decode(str_replace("'",'"',$storeDetail['regular_hours']),true);

// nearby workshop , same city
$sqlNearBy = "SELECT store_id , title , area_name,area_name_display,city_name FROM store_locator_listing WHERE city_name like '$city' limit 5";
$queryNearBy = $connection->query($sqlNearBy);
$storeNearBy = array();
while ($rowNearBy = $queryNearBy->fetch_assoc()) {
	$storeNearBy[] = $rowNearBy;
}

//print_r($storeNearBy);exit();
// nearby workshop
$storeLatlngArray = (array)json_decode(fixJSON($storeDetail['latlng']),true);


// media
$storeImgaesJsonLD = array();
if(count($mediaArray)>0){ 
$storeMediaArray = (array)json_decode(fixJSON($mediaArray['media']),true);
foreach($storeMediaArray as $storeM2)
{
  $storeImgaesJsonLD[] = $storeM2['googleUrl'];
}
}
else{
	$storeMediaArray = array();
  $storeImgaesJsonLD = array(
    'https://lh3.googleusercontent.com/lebNeJFfUIw8ZtFF6A4u9hzzN-cYW7guAZF1OHLT0aWaiS9MTG9a16NwbujiYmd-PfOQCYl292u1ajZ3=s0',
    'https://lh3.googleusercontent.com/2AJfnXTk-38K-tb9P9srN9O_ajGQIqgBcymokfanDsE7BzRE54RMMkMntz5UD9Cl5wO-etltr2B7ZvUx=s0',
    'https://lh3.googleusercontent.com/GTxSYQ4sEfda8tL7uHRf6_42FUgXtjVsOpFfJF8fTxY3rMVbNE8EwiR50YAJnyXphdPU_MJJwfjDiCSw=s0'
  );
}

// rating and review
if(count($reviewArray)>0){ 
$rating = $reviewArray['rating'];
$totalReview = $reviewArray['total_review'];
$storeReviewsArray = (array)json_decode(fixJSON($reviewArray['reviews']),true);
}
else{
	$rating = null;
	$totalReview = null;
	$storeReviewsArray = array();
}


// print_r($reviewArray);exit();

$faqArray = array(
  array(
    'q'=> "Why should you choose VehicleCare in {$subZone}, {$locality}?",
    'a'=> "With the trust of over a million car owners and 2 million+ cars serviced, we are India's most beloved car service provider. 
    Enjoy a wide range of services from basic maintenance to insurance repairs, all at the best prices with up to 30% savings. Experience the 
    convenience of free doorstep pickup and drop anywhere in {$locality}."
  ),
  array(
    'q'=> "How can you book your car service with VehicleCare in {$subZone}, {$locality}?",
    'a'=> "It's as easy as 1-2-3! Select your car brand/model/fuel type, choose your desired service package, and mention your preferred time 
    slot. Voila! Your car service is booked."
  ),
  array(
    'q'=> "What car services can you avail with VehicleCare?",
    'a'=> "The options are endless! Whether you need an oil change, Teflon or Ceramic coating, or repairs covered by insurance, we've got you covered. 
    Explore a wide range of services tailored to your car's needs."
  ),

  array(
    'q'=> "What are the starting charges for car service in {$locality}?",
    'a'=> "A basic car service package starts at just ₹1,999, covering all the essentials to keep your car road-worthy. Upgrade your service with our Standard and 
    Comprehensive packages for a more comprehensive experience."
  ),
  array(
    'q'=> "Do you have to drop your car at the workshop?",
    'a'=> "The nearest VehicleCare workshop is conveniently located at [Store Address], but you don't have to worry about getting there. Enjoy the comfort of free doorstep 
    pick-up and drop-off. Sit back and relax while we take care of your car."
  ),
  array(
    'q'=> "What if you're not satisfied with your car service?",
    'a'=> "Your satisfaction is our top priority. That's why VehicleCare offers a 1000 km or 1-month network warranty on car services, redeemable anywhere in {$locality}. 
    We aim to provide complete peace of mind with our services."
  ),
);



?>


<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $workShopName.'-'.' VehicleCare';?></title>
	<!-- Meta tag Keywords -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<meta charset="UTF-8" />

	<meta name="description" content="Book Car Service at Nearest Service Center <?php echo trim($workShopName);?> <?php echo $storeAddress;?> <?php echo $locality ;?> for Scheduled Maintenance, Tyres, Batteries, Denting, Painting, Washing or Insurance Claims."/>
	
	
	<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "AutoRepair",
      "image": <?php echo json_encode($storeImgaesJsonLD);?>,
      "name": "<?php echo $workShopName.'-'.' VehicleCare';?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo $storeAddress;?>",
        "addressLocality": "<?php echo $city;?>",
        "postalCode": "<?php echo $storeAddressArray['postalCode'];?>",
        "addressCountry": "IN"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": <?php echo $storeLatlngArray['latitude'];?>,
        "longitude": <?php echo $storeLatlngArray['longitude'];?>
      },
      "url": "https://vehiclecare.in<?php echo $_SERVER['REQUEST_URI'];?>",
      "telephone": "+91-<?php echo $storePhoneArray['primaryPhone'];?>",
      "priceRange": "$$",
      "hasMap": "http://www.google.com/maps/place/<?php echo $storeLatlngArray['latitude'].','.$storeLatlngArray['longitude'];?>",
      "openingHoursSpecification": {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
      "opens": "09:00",
      "closes": "21:00"
      },
      "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+91-<?php echo $storePhoneArray['primaryPhone'];?>",
      "contactType": "Customer Service"
    }
    }
    </script>
	
	
	
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-145201897-1"></script>
	<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());

	gtag('config', 'UA-145201897-1');
	</script>

	<!-- //Meta tag Keywords -->
	<link rel="shortcut icon" href="images/vehiclecare_title.png"> 

	<!-- Custom-Files -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- <link rel="stylesheet" href="css/style.css" type="text/css" media="all" /> -->

	<!-- Bootstrap-Core-CSS -->
	<link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
	<link rel="stylesheet" href="css/single.css" type="text/css" media="all" />
	<!-- Style-CSS -->
	<link rel="stylesheet" href="css/font-awesome.css">
	<!-- Font-Awesome-Icons-CSS -->
	<!-- JavaScript -->
<script src="js/jquery-2.2.3.min.js"></script>
<!-- Default-JavaScript-File -->
<script src="js/bootstrap.js"></script>
<!-- Necessary-JavaScript-File-For-Bootstrap -->
	<!-- //Custom-Files -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>

	<!-- Web-Fonts -->
	<link href="//fonts.googleapis.com/css?family=Lato:100,100i,300,300i,400,400i,700,700i,900,900i&amp;subset=latin-ext"
	 rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	 rel="stylesheet">
	<!-- //Web-Fonts -->

	<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-935FFFW772"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-935FFFW772');
</script>



<style>

::-webkit-scrollbar {
  width: 6px;
}

/* Track */
::-webkit-scrollbar-track {
  background: #f1f1f1; 
}
 
/* Handle */
::-webkit-scrollbar-thumb {
  background: #888; 
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #555; 
}
html {
   font-size:13px;
}


</style>
</head>
<body>

<?php include('headerstore.php'); ?>

<?php include('pagetopstore.php'); ?>


<?php if(count($storeNearBy)>0){ ?>
<!-- nearby store -->
<section class="banner-bottom-w3layouts py-3" id="services">
		<div class="container-fluid pl-5 pr-5 ">
			<div class="row">
				<div class="col-12"><br/>
					<h3 class="title-w3 mb-sm-5 mb-2 text-dark font-weight-bold">Nearby Store</h3>
				</div>
				<div class="col-12">
					<div class="row pt-sm-4">
					
					<?php foreach($storeNearBy as $storeN){
						$storeLink = $basePath.'/car-workshop-in-'.$storeN['area_name'].'-'.str_replace(' ','-',strtolower($storeN['city_name'])).'-'.$storeN['store_id'].'';
						?>
					<div class="col-lg-3 col-sm-6 col-6 about-in text-center my-1">
						<div class="card p-3 border border-danger">
							<div class="card-body">
								<a href="<?php echo $storeLink;?>" class="text-secondary" class="text-secondary"> 
									
									<h5 class="card-title mb-3"> <?php echo str_replace('VehicleCare -','',$storeN['title']);?></h5>
									<h6 class="card-title mb-3"> <?php echo $storeN['area_name_display'].' ,'.$storeN['city_name'];?></h6>
								</a>
							</div>
						</div>
					</div>
					<?php } ?>

					</div>
				</div>
			</div>
		</div>
	</section>
	
<!-- near by store -->
<?php } ?>



  <div class="join-w3l1 py-3">
		<div class="container-fluid pl-5 pr-5 py-xl-5 py-lg-3">
			<h3 class="title-w3 title-w3-3 mb-sm-5 mb-4 text-dark font-weight-bold"> More About VehicleCare Car Service Center in <?php echo $subZone ;?> <?php echo $city ;?></h3>
      <p>Discover the top car garage in <?php echo $locality ;?> at VehicleCare! Our service center in <?php echo $subZone ;?>, <?php echo $storeAddressArray['postalCode'];?> offers premium car services and repairs.
         With state-of-the-art workshops and skilled OEM-trained mechanics, we specialize in engine oil replacement, car cleaning, Teflon & Ceramic coating, wheel alignment/balancing, 
         denting painting services, and more. Enjoy affordable rates, FREE doorstep pick-up and drop, up to 40% savings, and unbeatable prices. Visit our workshop at <?php echo $storeAddress ;?> for all your car care needs.
</p>
			<div class="row join-agile2 text-center pt-md-5 pt-4">
				<div class="col-md-3 steps-reach-w3l text-center">
					<img src="images/whychooseus/ingenioussolutions.svg" alt="genuine spare parts">
					<p class="mt-3">Genuine Parts</p>
					<h6>Top-notch quality with OEM/OES spares only.</h6>
				</div>
				<div class="col-md-3 steps-reach-w3l my-md-0 my-4 text-center">
					<img src="images/whychooseus/transparency.svg" alt="transparency">
					<p class="mt-3">Transparent</p>
					<h6>24x7 assistance and live status updates.</h6>
				</div>
				<div class="col-md-3 steps-reach-w3l text-center">
					<img src="images/whychooseus/trainedmechanics.svg" alt="Hassel free car service">
					<p class="mt-3">Hassel-Free</p>
					<h6>Services delivered through bespoke solutions.</h6>
				</div>
				<div class="col-md-3 steps-reach-w3l text-center">
					<img src="images/whychooseus/honestpricing.svg" alt="car service With Care">
					<p class="mt-3">Honest Pricing</p>
					<h6>Best quote in the industry for your car service.</h6>
				</div>
			</div>
		</div>
	</div>


  <!-- faq -->
  
	<div class="bottom-w3pvt pb-lg-5 py-lg-0 py-5">
		<div class="container py-xl-5 py-lg-3">
			<h3 class="title-w3 mb-sm-5 mb-4 text-dark font-weight-bold">Frequently Asked Question</h3>
			

      <div id="accordion" class="faqList">
        <?php $i = 1; foreach($faqArray as $faqA){ ?>
      <div class="card">
          <div class="card-header" id="heading<?php echo $i;?>">
            <h5 class="mb-0">
              <button class="btn btn-link false collapsed" data-toggle="collapse" data-target="#collapse<?php echo $i;?>" aria-expanded="false" aria-controls="collapse2" fdprocessedid="hh9oy2">
                <?php echo $faqA['q'];?> <i class="fa fa-chevron-down"></i>
              </button>
            </h5>
          </div>
          <div id="collapse<?php echo $i;?>" class="collapse" aria-labelledby="heading<?php echo $i;?>" data-parent="#accordion" style="">
            <div class="card-body">
            <?php echo $faqA['a'];?>
            </div>
          </div>
      </div>
<?php $i++;} ?>

    
    </div>



		</div>
	</div>
	<!-- //faq -->


	<?php
$popularSearchArray  = explode(',','car service, car workshop, car service shops, car repair, service station, car repair near me, car service in '.$subZone.', car workshop in '.$subZone.', car service shops in '.$subZone.', car repair in '.$subZone.', service station in '.$subZone.', car service in '.$locality.', car workshop in '.$city.', car service shops in '.$city.', car repair in '.$city.', service station in '.$city.', car service in '.$state.', car workshop in '.$state.', car service shops in '.$state.', car repair in '.$state.', service station in '.$state);
//print_r($popularSearchArray);exit();
?>
	<div class="join-w3l1 py-3">
		<div class="container-fluid pl-5 pr-5 py-xl-5 py-lg-3">
			<h3 class="title-w3 title-w3-3 mb-sm-5 mb-4 text-dark font-weight-bold">  Popular Searches</h3>

<p>
	<?php 
echo  "<span class='badge badge-secondary border p-2 m-1'>".implode('</span> <span class="badge badge-secondary p-2 m-1">', $popularSearchArray)."</span>";
	?>

	

</p>
			
		</div>
	</div>



  <?php include('footerstore.php'); ?>

</body>

</html>
