<?php 
$connection = mysqli_connect("vc-dev-rds-database.cxz46hhszpxe.ap-south-1.rds.amazonaws.com","vc_rds_dev_admin","8KDxi8NY5X4NMWjoF8Zo","vehicle_care");

//$connection = mysqli_connect("localhost","root","VehicleCare","vehicle_care");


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

// $basePath = '/stores/';
// $websiteDomain = 'http://127.0.0.1';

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


$sqlListing = "SELECT gmb_store_listing.* FROM gmb_store_listing WHERE store_id = '$store_id'";

$queryListing = $connection->query($sqlListing);

$storeDetail = array();
while ($rowListing = $queryListing->fetch_assoc()) {
  $storeDetail = $rowListing;
}

if(count($storeDetail)< 1)
{
  print_r('<h1>404</h1>');exit();
}


// $location_id = $storeDetail['location_id'];

// // fetch media data
// $sqlMedia = "SELECT media FROM store_listing_media WHERE location_id = '$location_id'";
// $queryMedia = $connection->query($sqlMedia);
// $mediaArray = array();
// while ($rowMedia = $queryMedia->fetch_assoc()) {
// 	$mediaArray = $rowMedia;
// }

$mediaArray = array();

// fetch Media Data

// fetch review data
// $sqlReview = "SELECT reviews,rating,total_review FROM store_listing_review WHERE location_id = '$location_id'";
// $queryReview = $connection->query($sqlReview);
// $reviewArray = array();
// while ($rowReview = $queryReview->fetch_assoc()) {
// 	$reviewArray = $rowReview;
// }

$reviewArray = array();
// fetch review data

$titleArr = explode('-',$storeDetail['title']);


$workShopName = $titleArr[1];

$storeAddress =  $storeDetail['address_1'].' '.$storeDetail['address_2'].' '.$storeDetail['address_3'].' '.$storeDetail['address_4'];

$city = $storeDetail['city_name'];
$state = $storeDetail['state'];
$subZone = $storeDetail['area_name_display'];
$pincode =  $storeDetail['pincode'];
$storePhoneArray['primaryPhone'] = '9355302514';

$storeTiminingArray = array('Sun'=> $storeDetail['sunday_hours'],'Mon'=>$storeDetail['monday_hours'],'Tue'=>$storeDetail['tuesday_hours'],'Wed'=>$storeDetail['wednesday_hours'],
'Thus'=>$storeDetail['thursday_hours'],'Fri'=>$storeDetail['friday_hours'],'Sat'=>$storeDetail['saturday_hours']);

// nearby workshop , same city
// $sqlNearBy = "SELECT store_id , title , area_name,area_name_display,city_name FROM store_locator_listing WHERE city_name like '$city' limit 5";
// $queryNearBy = $connection->query($sqlNearBy);
// $storeNearBy = array();
// while ($rowNearBy = $queryNearBy->fetch_assoc()) {
// 	$storeNearBy[] = $rowNearBy;
// }
$storeNearBy = array();

// nearby workshop
$storeLatlngArray = explode(',',$storeDetail['latlng']);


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


$faqArray = array
(
    array
        (
            'q' => "Which is the best car workshop in {$subZone}, {$city}?",
            'a' => $storeDetail['title']." is one of the highest-rated car workshops in {$subZone}, {$city}, trusted by over a million car owners nationwide. We provide car servicing, repairs, denting-painting, car wash, wheel alignment, ceramic coating, and insurance claim assistance — all at affordable prices with up to 40% savings."
		),
    array
        (
            'q' => "Do you offer doorstep car service in {$city}?",
            'a' => "Yes! We provide free doorstep pick-up and drop across {$city}, including {$subZone} and nearby areas. Our trained mechanics service your car at our advanced workshop, ensuring quality and convenience."
		),
   array
        (
            'q' => "How can I book my car service or repair?",
            'a' => "Simply visit our website, select your car brand/model/fuel type, choose the required service package — from oil change to accidental repair — and pick a preferred time slot. You can also call our {$subZone} workshop directly to book instantly."
		),
    array
        (
            'q' => "What services are available at VehicleCare {$subZone} workshop?",
            'a' => "Our workshop offers complete car care solutions — periodic service, major repairs, dent & paint work, car wash & detailing, wheel balancing/alignment, ceramic coating, and cashless insurance claim repairs."
		),
    array
        (
            'q' => "How much does car service cost in {$city}?",
            'a' => "Basic car service at our {$subZone} workshop starts at just ₹1,999. We also offer premium packages with additional benefits like advanced cleaning, polishing, and extended warranty."
		),
    array
        (
            'q' => "Do you use genuine spare parts for repairs?",
            'a' => "Absolutely! We only use OEM-approved spare parts and high-quality consumables for all services, ensuring your vehicle runs like new."
		),
    array
        (
            'q' => "How long does a typical car service take?",
            'a' => "Most car services are completed the same day. Denting-painting and major repairs may take longer, but we always keep you updated on the progress."
		),
    array
        (
            'q' => "What warranty do you provide on services?",
			'a' => "We offer a 1-month or 1000 km network warranty on our services across {$city}. This means you can visit any VehicleCare partner workshop in the city if you face any issues."
        )
)

?>


<!DOCTYPE html>
<html lang="en">

<head>
	
	<title>Complete Car Care Workshop in <?php echo $subZone ;?> <?php echo $city ;?> | VehicleCare <?php echo $workShopName;?></title>
	<!-- Meta tag Keywords -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="UTF-8" />

	<meta name="description" content="VehicleCare <?php echo trim($workShopName);?> in <?php echo $subZone ;?> <?php echo $city ;?> offers premium car service with free doorstep pickup, 40-point check, genuine spares & 1-month warranty."/>
	
	<?php if(count($storeLatlngArray)>1){ ?>
	<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "AutoRepair",
      "name": "<?php echo $storeDetail['title'];?>",
      "image": "https://vehiclecare.in/logo.png",
      "@id": "",
      "url": "https://vehiclecare.in<?php echo $_SERVER['REQUEST_URI'];?>",
      "telephone": "+91-<?php echo $storePhoneArray['primaryPhone'];?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo $storeAddress;?>",
        "addressLocality": "<?php echo $city;?>",
        "addressRegion": "<?php echo $state;?>",
        "postalCode": "<?php echo $pincode;?>",
        "addressCountry": "IN"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": <?php echo $storeLatlngArray[0];?>,
        "longitude": <?php echo $storeLatlngArray[1];?>
      },
      "openingHoursSpecification": [{
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday"
        ],
        "opens": "09:00",
        "closes": "18:00"
      }],
      "sameAs": [
        "https://www.facebook.com/vehiclecare.in",
        "https://www.instagram.com/vehiclecare.in",
        "https://www.youtube.com/c/VehicleCare"
      ],
      "priceRange": "₹₹",
      "services": [
        "Car Service",
        "Car Repair",
        "Dent and Paint",
        "Wheel Alignment & Balancing",
        "Car Wash",
        "Ceramic Coating",
        "Cashless Insurance Claim"
      ]
    }
    </script>
<?php } ?>
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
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


<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MBSV56D9');</script>
<!-- End Google Tag Manager -->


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
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MBSV56D9"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<?php include('./include/headerstore1.php'); ?>

<?php include('./include/pagetopstore1.php'); ?>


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
						$storeLink = $basePath.'car-workshop-in-'.$storeN['area_name'].'-'.str_replace(' ','-',strtolower($storeN['city_name'])).'-'.$storeN['store_id'].'';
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

<p>Welcome to VehicleCare – <?php echo $subZone ;?>'s trusted car service center in <?php echo $city ;?> (<?php echo $pincode ;?>). At <?php echo $storeDetail['title'];?>, <?php echo $storeAddress ;?>, we provide premium car service and repair solutions with 
OEM-trained mechanics and state-of-the-art equipment. Our workshop offers everything from engine oil replacement, car cleaning, Teflon & ceramic coating, wheel alignment & balancing to 
denting, painting, and accident repairs.</p>

<p>With affordable pricing, FREE doorstep pick-up & drop, up to 40% savings, and a commitment to genuine spare parts, we make car care convenient, reliable, and cost-effective. 
Whether it's regular maintenance or a complex repair, VehicleCare in <?php echo $subZone ;?>, <?php echo $city ;?> is your one-stop destination for all automotive needs.</p>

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
$popularSearchArray = explode(',', 
    'Car service in '.$subZone.', Car workshop in '.$subZone.', Car repair in '.$subZone.', Car service shop in '.$subZone.', Service station in '.$subZone.', Car service in '.$city.', Car workshop in '.$city.', Car repair in '.$city.', Car service shop in '.$city.', Service station in '.$city.', Car service in '.$state.', Car workshop in '.$state.', Car repair in '.$state.', Car service shop in '.$state.', Service station in '.$state
);//print_r($popularSearchArray);exit();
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
