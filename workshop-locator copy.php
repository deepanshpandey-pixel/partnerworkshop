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

$sql = "SELECT * from store_locator_listing  WHERE 1";
$query = $connection->query($sql);
$allStoreDetail = array();
while ($row = $query->fetch_assoc()) {
    $allStoreDetail[$row['city_name']][] = $row;
}

//print_r($allStoreDetail);exit();

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>All Partner Workshops - VehicleCare</title>
	<!-- Meta tag Keywords -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<meta charset="UTF-8" />

	<meta name="description" content="Book Car Service at Nearest Service Center from VehicleCare for Scheduled Maintenance, Tyres, Batteries, Denting, Painting, Washing or Insurance Claims."/>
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


<div class="container" style="margin-top:4.5rem;">
<h1 class="text-center mb-4">Our Workshop Partners</h1>
<?php foreach($allStoreDetail as $city_name=>$allSt) { ?>
<h5><?php echo $city_name;?></h5>
<div class="row mx-auto">

<?php foreach($allSt as $allSt1){ 

$storeAddressArray  =  (array)json_decode(str_replace("'",'"',$allSt1['storefront_address']),true);

$storeAddress =   implode(' ',$storeAddressArray['addressLines']);
$locality = $storeAddressArray['locality'];
$city = $allSt1['city_name'];
$state = $storeAddressArray['administrativeArea'];
$subZone = $allSt1['area_name_display'];
$storePhoneArray  =  (array)json_decode(str_replace("'",'"',$allSt1['phone_numbers']),true);
$storeLatlngArray = (array)json_decode(fixJSON($allSt1['latlng']),true);

// temporary
$storePhoneArray['primaryPhone'] = '9355302514';
// $storeAddress = 'test';
// $storeAddressArray = array(
//     'postalCode' => 'test',
//     'latitude' => 'test'
// );
// $storeLatlngArray = array(
//     'latitude' => 'test',
//     'longitude' => 'test',
// );
// $storePhoneArray = array(
//     'primaryPhone' => 'test',
//     'longitude' => 'test',
// );

// $subZone = 'test';
// $city = 'test';
// $state = 'test';

        ?>

<div class="card border col-md-4 col-12" >
                 <a href="<?php echo '/stores/car-workshop-in-'.$allSt1['area_name'].'-'.str_replace(' ','-',strtolower($allSt1['city_name'])).'-'.$allSt1['store_id'].'';?>">
                  <h6 class="card-header heading  border-bottom border-secondary" id="speakableIntro" title="<?php echo $allSt1['title'];?>"> <?php echo $allSt1['title'];?> </h6>
</a>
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
                      <a href="http://www.google.com/maps/place/<?php echo $storeLatlngArray['latitude'].','.$storeLatlngArray['longitude'];?>" class="btn btn-primary p-2 px-4 mx-1">Map <i class="fa fa-map-marker"></i></a>
                      </div>
                      <div class="info-text">
                      <a href="<?php echo '/stores/car-workshop-in-'.$allSt1['area_name'].'-'.str_replace(' ','-',strtolower($allSt1['city_name'])).'-'.$allSt1['store_id'].'';?>" class="btn btn-danger p-2 px-4 mx-1 w-100 my-2">Book Now</a> 
                      
                      </div>
                    </li>

                    </ul>
                  </div>
                </div>

<?php } ?>
</div>
<?php } ?>
    </div>

    <?php include('footerstore.php'); ?>
</body>
</html>

    
