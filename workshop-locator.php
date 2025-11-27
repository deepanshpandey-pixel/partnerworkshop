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

$sql = "SELECT * from gmb_store_listing  WHERE area_name !='' order by city_name";
$query = $connection->query($sql);
$allStoreDetail = array();
while ($row = $query->fetch_assoc()) {
    $allStoreDetail[$row['city_name']][] = $row;
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>Our Partner Workshops - VehicleCare</title>
	<!-- Meta tag Keywords -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<meta charset="UTF-8" />

	<meta name="description" content="Book a Car Service at the Nearest Service Center from VehicleCare for Scheduled car repairs, Denting and painting, or Washing."/>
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

	<!-- Google tag (gtag.js) -->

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

<?php include('headerstore.php'); ?>


<div class="container" style="margin-top:4.5rem;">
<h1 class="text-center mb-4">Our Workshop Partners</h1>
<?php foreach($allStoreDetail as $city_name=>$allSt) { ?>
<h2 class="my-2"><?php echo $city_name;?></h2>
<div class="row mx-auto">

<?php foreach($allSt as $allSt1){ 

$storeAddress =  $allSt1['address_1'].' '.$allSt1['address_2'].' '.$allSt1['address_3'].' '.$allSt1['address_4'];

$city = $allSt1['city_name'];
$state = $allSt1['state'];
$subZone = $allSt1['area_name_display'];
$pincode =  $allSt1['pincode'];

$storeLatlngArray = explode(',',$allSt1['latlng']);

// temporary
$storePhoneArray['primaryPhone'] = '9355302514';


        ?>

<div class="card border col-md-4 col-12 p-0 m-0" >
                 <a href="<?php echo '/stores/car-workshop-in-'.$allSt1['area_name'].'-'.str_replace(' ','-',strtolower($allSt1['city_name'])).'-'.$allSt1['store_id'].'';?>">
                  <h6 class="card-header heading  border-bottom border-secondary" id="speakableIntro" title="<?php echo $allSt1['title'];?>"> <?php echo $allSt1['title'];?> </h6>
</a>
                  <div class="card-body" >
                    <ul class="list-unstyled info-group">
                      
                      <li class="my-1">
                      
                        <div class="d-flex">
                        <div class="mr-2"><img src="images/icon/car-repair.png" style="width:25px;"></div> 
                        <div><span><?php echo $storeAddress;?>
                         <br/><?php echo $city;?>, <?php echo $pincode;?></span>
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
                      <a href="http://www.google.com/maps/place/<?php echo $storeLatlngArray[0].','.$storeLatlngArray[1];?>" class="btn btn-primary p-2 px-4 mx-1">Map <i class="fa fa-map-marker"></i></a>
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
<hr/>
<?php } ?>
    </div>

    <?php include('footerstore.php'); ?>
</body>
</html>

    
