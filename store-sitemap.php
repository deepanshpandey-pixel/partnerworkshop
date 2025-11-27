<?php 
//$connection = mysqli_connect("localhost","babuji","HouseNeedPassword@1234","vehicle_care");

$connection = mysqli_connect("localhost","root","","vehicle_care");

$primaryDomain = 'https://vehiclecare.in';

$sqlListing = "SELECT area_name,city_name,store_id FROM store_locator_listing WHERE 1";

$queryListing = $connection->query($sqlListing);
$storeDetail = array();
while ($rowListing = $queryListing->fetch_assoc()) {
  $storeDetail[] = $rowListing;
}

// prepare sitemap 1
$sitemap1Array = array();

foreach($storeDetail as $dU)
{
    $sitemap1Array[] = $primaryDomain.'/stores/car-workshop-in-'.$dU['area_name'].'-'.str_replace(' ','-',strtolower($dU['city_name'])).'-'.$dU['store_id'].'';
}



$html ='';
// print_r($sitemap1Array);exit();
header('Content-type: application/xml; charset=utf-8'); 
$html .= '<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
$html .="\n";
foreach ($sitemap1Array as $url) {
   
    $html .=  "  <url>\n" .
                     "    <loc>" . $url ."</loc>\n" .
                     "    <lastmod>2023-09-28T12:16:39+01:00</lastmod>\n" .
                     "    <priority>0.8</priority>\n" .
                     "  </url>\n";
      
    
}

$html .= '</urlset>';

print_r($html);exit();

 ?>