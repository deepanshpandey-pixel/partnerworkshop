<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class FunctionCall
{
    public function validateCouponCode($params)
    {
        $connection = $params['connection'];
        $code = $params['code'];
        $source = $params['source'];
        $misc_data = isset($params['misc_data']) ? json_decode($params['misc_data'], true) : [];
        // $sql= "SELECT * from coupon_code WHERE code = '$code' AND source = '$source' AND status = '1'";
        $sql = "SELECT * from coupon_code WHERE code = '$code' AND status = '1'";
        $sql2 = "SELECT * FROM custom_enrolments WHERE code = '$code' AND status = '1' AND verified = '1'";
        $query = $connection->query($sql);
        $query2 = $connection->query($sql2);
        $new_array = array();
        while ($row = $query->fetch_assoc()) {
            $miscData = json_decode($row['misc_data'], true);
            if ($misc_data == $miscData) {
                $new_array = array('value' => $row['value'], 'code' => $row['code']);
            }
        }
        while ($row = $query2->fetch_assoc()) {
            $new_array = array('value' => '0', 'code' => $row['code']);
        }
        return json_encode($new_array);
    }
    public function getBranchNames($params)
    {
        $connection = $params['connection'];
        $sql = "SELECT * from branch_cities WHERE status = '1' ORDER BY city ASC";
        $query = $connection->query($sql);
        while ($row = $query->fetch_assoc()) {
            $new_array[] = $row;
        }
        return json_encode($new_array);
    }
    public function getCarBrands($params)
    {
        $connection = $params['connection'];
        $sql = "SELECT * from carbrand ORDER BY car_brand ASC";
        $query = $connection->query($sql);
        while ($row = $query->fetch_assoc()) {
            $new_array[] = $row;
        }
        return json_encode($new_array);
    }
    public function getCarMOdelList($params)
    {
        $connection = $params['connection'];
        $car_brand = $params['carBrand'];
        $sql = "SELECT * from carmodel WHERE carbrand_id = '$car_brand' ORDER BY model_name ASC";
        $query = $connection->query($sql);
        while ($row = $query->fetch_assoc()) {
            $new_array[] = $row;
        }
        return json_encode($new_array);
    }
    public function getCarDetails($params)
    {
        $connection = $params['connection'];
        $brandId = $params['brandId'];
        $modelId = $params['modelId'];
        $sql = "SELECT carmodel.*, carbrand.car_brand FROM carmodel LEFT JOIN carbrand ON carbrand.id = carmodel.carbrand_id WHERE carmodel.id = '$modelId'";
        $query = $connection->query($sql);
        $carDetail = array();
        while ($row = $query->fetch_assoc()) {
            $carDetail['brand'] = $row['car_brand'];
            $carDetail['model'] = $row['model_name'];
            $carDetail['type'] = $row['type'];
        }
        return json_encode($carDetail);
    }
    public function getPrices($params)
    {
        $connection = $params['connection'];
        $model_id = $params['id'];
        $new_array = array();
        $sql = "SELECT service_prices.*, service_list.service_name FROM service_prices LEFT JOIN service_list ON service_list.id = service_prices.service_id WHERE service_prices.model_id = '$model_id' AND service_prices.status = '1' ORDER BY service_prices.service_id ASC";
        $query = $connection->query($sql);
        while ($row = $query->fetch_assoc()) {
            $new_array[] = $row;
        }
        return json_encode($new_array);
    }

    public function saveBooking($params)
    {
        $connection = $params['connection'];
        $name = $params['name'];
        $email = $params['email'];
        $mobile = $params['mobile'];
        $carReg = $params['carReg'];
        $carBrand = $params['carBrand'];
        $carModel = $params['carModel'];
        $address = $params['address'];
        $State = $params['State'];
        $City = $params['City'];
        $zipcode = $params['zipcode'];
        $visit = $params['visit'];
        $date = $params['date'];
        $mode = $params['mode'];
        $services = $params['cartParams'];

        $sql = "INSERT INTO bookings (`username`,`email`,`mobile`,`car_reg`,`car_brand`,`car_model`,`address`,`state`,`city`,`pincode`,`visit_type`,`visit_date`,`payment_mode`,`services`) VALUES ('$name','$email','$mobile','$carReg','$carBrand','$carModel','$address','$State','$City','$zipcode','$visit','$date','$mode','$services');";
        $result = $connection->query($sql);
        $last_id = $connection->insert_id;
        $params['mailType'] = 'service';
        $this->sendMail($params);
        return json_encode(array('last_id' => $last_id));
    }
    public function saveSourceBooking($params)
    {
        $connection = $params['connection'];
        $partner_source = $params['partner_source'];
        $name = $params['name'];
        $email = $params['email'];
        $mobile = $params['mobile'];
        $carReg = $params['carReg'];
        $carBrand = $params['carBrand'];
        $carModel = $params['carModel'];
        $address = $params['address'];
        $State = $params['State'];
        $City = $params['City'];
        $zipcode = $params['zipcode'];
        $visit = $params['visit'];
        $date = $params['date'];
        $mode = $params['mode'];
        $services = $params['cartParams'];
        $cartIds = $params['cartIds'];
        $couponCode = $params['couponCode'] || null;

        $connection->query("UPDATE pending_service_booking SET status = '0' WHERE mobile = '$mobile'");
        $sql = "INSERT INTO service_bookings (`username`,`email`,`mobile`,`car_reg`,`brand_id`,`model_id`,`address`,`state`,`city`,`pincode`,`visit_type`,`visit_date`,`payment_mode`,`service_ids`, `source`,`coupon`) VALUES ('$name','$email','$mobile','$carReg','$carBrand','$carModel','$address','$State','$City','$zipcode','$visit','$date','$mode','$cartIds','$partner_source','$couponCode');";
        $result = $connection->query($sql);
        $last_id = $connection->insert_id;
        $params['mailType'] = 'service';
        $this->sendMail($params);
        return json_encode(array('last_id' => $last_id));
    }
    public function newPendingEntry($params)
    {
        $connection = $params['connection'];
        $partner_source = $params['partner_source'];
        $mobile = $params['mobile'];
        $carBrand = $params['carBrand'];
        $carModel = $params['carModel'];
        $sql = "INSERT INTO pending_service_booking (`brand_id`,`model_id`,`mobile`) VALUES ('$carBrand','$carModel','$mobile');";
        $result = $connection->query($sql);
        return json_encode($result);
    }

    public function saveEnrollEnquiry($params)
    {
        $connection = $params['connection'];
        $name = $params['username'];
        $mobile = $params['mobile'];
        $carBrand = $params['carBrand'];
        $carModel = $params['carModel'];
        $carReg = $params['car_reg'];
        $email = $params['email'];
        $target = 'main';
        if (isset($params['target'])) {
            $target = $params['target'];
        }
        $sql = "INSERT INTO custom_enrolments (`name`, `phone`,`email`,`brand_id`,`model_id`,`car_reg`,`source`) VALUES ('$name','$mobile','$email','$carBrand','$carModel','$carReg','$target')";
        $connection->query($sql);
        $last_id = $connection->insert_id;
        return json_encode(array('last_id' => $last_id));
    }

    public function getEnrollCode($params)
    {
        $connection = $params['connection'];
        $mobile = $params['mobile'];
        $carReg = $params['car_reg'];
        $sql = "SELECT code FROM custom_enrolments WHERE phone = '$mobile' AND car_reg = '$carReg' AND verified = '1'";
        $query = $connection->query($sql);
        $new_array = array();
        while ($row = $query->fetch_assoc()) {
            $new_array = $row;
        }
        return json_encode($new_array);
    }

    public function saveServiceQuery($params)
    {
        $connection = $params['connection'];
        // $name = $params['username'];
        $mobile = $params['mobile'];
        $carBrand = $params['carBrand'];
        $carModel = $params['carModel'];
        $city = 'Gurgaon';
        if (isset($params['city'])) {
            $city = $params['city'];
        }
        $target = 'main';
        if (isset($params['target'])) {
            $target = $params['target'];
        }
        $author = $this->getAuthorName($connection);
        if ($author == '')
            $author = '';
        $sql = "INSERT INTO service_bookings (`mobile`,`city`,`brand_id`,`model_id`,`source`) VALUES ('$mobile','$city','$carBrand','$carModel','$target')";
        $result = $connection->query($sql);
        $params['mailType'] = 'enquiry';
        $this->sendMail($params);
        return json_encode($result);
    }

    public function otpVerification($params)
    {
        $connection = $params['connection'];
        $phone = $params['mobile'];
        $sql = "UPDATE service_bookings SET otp_verification = 'verified' WHERE mobile = '$phone'";
        $result = $connection->query($sql);
        return json_encode($result);
    }
    private function getAuthorName($connection)
    {
        $adminArray = array(0 => '19', 1 => '22');
        $author = '';
        $lastId = '0';
        $newId = '0';
        $result_cron = $connection->query("SELECT id, admin_id FROM cron_service_leads ORDER BY ID DESC LIMIT 1");
        while ($row_cron = $result_cron->fetch_assoc()): {
                $lastId = $row_cron['admin_id'];
            }
        endwhile;
        if ($lastId == '') {
            $newId = $adminArray[0];
        } else {
            $index = array_search($lastId, $adminArray);
            if ($index == count($adminArray) - 1) {
                $newId = $adminArray[0];
            } else {
                $newId = $adminArray[$index + 1];
            }
        }
        $result = $connection->query("SELECT username FROM b2c_admin WHERE id='$newId'");
        while ($row = $result->fetch_assoc()): {
                $author = $row['username'];
            }
        endwhile;
        $connection->query("INSERT INTO cron_service_leads (`admin_id`) VALUES ('$newId')");
        return $author;
    }
    public function getFaqsNames($params)
    {
        $connection = $params['connection'];
        $id = json_decode($params['id'], true);
        $table = isset($params['table']) ? $params['table'] : 'faqs';
        $foreignKey = isset($params['key']) ? $params['key'] : 'city_id';
        $sql = "SELECT * from $table WHERE status = '1' AND $foreignKey IN (" . implode(',', $id) . ")";
        $query = $connection->query($sql);
        $new_array = array();
        while ($row = $query->fetch_assoc()) {
            $new_array[] = $row;
        }
        return json_encode($new_array);
    }

    public function primeSignup($params)
    {
        $connection = $params['connection'];
        $otp = $params['otp'];
        $username = $params['username'];
        $email = $params['email'];
        $mobile = $params['mobile'];
        $password = $params['password'];
        $sql = "INSERT INTO vc_prime (`username`,`email`,`mobile`,`password`) VALUES ('$username','$email','$mobile','$password');";
        $result = $connection->query($sql);
        $params['mailType'] = 'primeSignup';
        $this->sendMail($params);
        return json_encode($result);
    }

    public function sendCareerEnquiry($params)
    {
        $connection = $params['connection'];
        $name = $params['applyname'];
        $email = $params['email'];
        $mobile = $params['mobile'];
        $params['mailType'] = 'career';
        $result = $this->sendMail($params);
        return json_encode($result);
    }
    public function sendMail($params)
    {
        return true;
        // =========== params --->>
        $mailType = $params['mailType'];
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        // More headers
        if ($mailType == 'enquiry') {
            $subject = "Enquiry Mail";
            $message = $this->enquiryMail($params);
            $to = "support@vehiclecare.in";
            $headers .= 'From: Vehicle Care Enquiry' . "\r\n";
            $headers .= 'Cc: Amit@vehiclecare.in, Inder@vehiclecare.in' . "\r\n";
        }
        if ($mailType == 'service') {
            $subject = "Service Mail";
            $message = $this->serviceMail($params);
            $to = $params['email'];
            $headers .= 'From: Vehicle Care <support@vehiclecare.in>' . "\r\n";
            $headers .= 'Cc: support@vehiclecare.in, Amit@vehiclecare.in, Inder@vehiclecare.in' . "\r\n";
        }
        if ($mailType == 'primeSignup') {
            $subject = "VC Prime Subscription";
            $message = $this->PrimeOTPMail($params);
            $to = $params['email'];
            $headers .= 'From: Vehicle Care <support@vehiclecare.in>' . "\r\n";
        }
        if ($mailType == 'career') {
            $subject = "New CV Recieved VC";
            $message = "New job enquiry from Name:" . $params['applyname'] . ", Email:" . $params['email'] . ", Phone: " . $params['mobile'] . ".";
            $to = "vehiclecarecustomer@gmail.com";
            $headers .= 'From: Vehicle Care <support@vehiclecare.in>' . "\r\n";
        }
        
    }
    public function serviceMail($params)
    {
        $name = $params['name'];
        $email = $params['email'];
        $mobile = $params['mobile'];
        $carReg = $params['carReg'];
        $carBrand = $params['carBrand'];
        $carModel = $params['carModel'];

        $params['brandId'] = $params['carBrand'];
        $params['modelId'] = $params['carModel'];
        $vehicleData = json_decode($this->getCarDetails($params), true);
        $vehicle = $vehicleData['brand'] . ' ' . $vehicleData['model'];
        $State = $params['State'];
        $City = $params['City'];
        $zipcode = $params['zipcode'];

        $address = $params['address'] . ', ' . $State . ', ' . $City . ', ' . $zipcode;
        $date = $params['date'];
        $services = json_decode($params['cartParams'], true);
        $servicesName = '';
        $price = 0;
        foreach ($services as $value) {
            $servicesName .= $value['service_name'] . ', ';
            $price += (int) $value['price'];
        }
        $htmlContent = '
            <!DOCTYPE html>
            <html lang="en">
                <head>
                    <title>Vehicle Care</title>
                    <meta charset="utf-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
                </head>
                <body>
                    <div class="container-fluid mainDiv" style="background-color: #fafafa;width: 100%;padding: 50px;">
                        <div class="col-lg-8 col-md-8 col-sm-12 secondDiv" style="margin: 0 auto;background: white;padding:32px 32px 48px 32px !important;border-radius: 8px;box-shadow: 0 2px 4px 0 rgba(115, 134, 160, 0.1);background-color: #ffffff;margin-top: 15px;margin-bottom: 15px;">
                            <div class="row">
                                <div class="col-md-7">
                                    <img src="http://web.vehiclecare.in/images/logo.png" style="width: 164px;">  
                                </div>
                                <div class="col-md-5">
                                    <h4 style="line-height: 1;font-size: 15px;font-weight: normal;font-stretch: normal;font-style: normal;line-height: 1.54;letter-spacing: normal;color: #323232;">
                                        <b>Vehicle Care</b>
                                    </h4>
                                </div>
                            </div>
                            <table class="table table-bordered mt-5" style="border:1px solid whitesmoke;">
                                <tbody>
                                <tr>
                                    <td><b>Name</b></td>
                                    <td>' . $name . '</td>
                                </tr>
                                <tr>
                                    <td><b>Email</b></td>
                                    <td>' . $email . '</td>
                                </tr>
                                <tr>
                                    <td><b>Mobile No.</b></td>
                                    <td>' . $mobile . '</td>
                                </tr>
                                <tr>
                                    <td><b>Address</b></td>
                                    <td>' . $address . '</td>
                                </tr>
                                <tr>
                                    <td><b>Vehicle</b></td>
                                    <td>' . $vehicle . '</td>
                                </tr>
                                <tr>
                                    <td><b>Service</b></td>
                                    <td>' . $servicesName . '</td>
                                </tr>
                                <tr>
                                    <td><b>Total Payable Amount</b></td>
                                    <td>&#8377; ' . $price . '</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </body>
            </html>
        ';
        return $htmlContent;
    }
    public function enquiryMail($params)
    {

        $name = 'Customer';
        if (isset($params['username'])) {
            $name = $params['username'];
        }
        ;
        $mobile = $params['mobile'];
        $carBrand = $params['carBrand'];
        $carModel = $params['carModel'];

        $params['brandId'] = $params['carBrand'];
        $params['modelId'] = $params['carModel'];
        $vehicleData = json_decode($this->getCarDetails($params), true);
        $vehicle = $vehicleData['brand'] . ' ' . $vehicleData['model'];
        $htmlContent = '
            <!DOCTYPE html>
            <html lang="en">
                <head>
                    <title>Vehicle Care</title>
                    <meta charset="utf-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
                </head>
                <body>
                    <div class="container-fluid mainDiv" style="background-color: #fafafa;width: 100%;padding: 50px;">
                        <div class="col-lg-8 col-md-8 col-sm-12 secondDiv" style="margin: 0 auto;background: white;padding:32px 32px 48px 32px !important;border-radius: 8px;box-shadow: 0 2px 4px 0 rgba(115, 134, 160, 0.1);background-color: #ffffff;margin-top: 15px;margin-bottom: 15px;">
                            <div class="row">
                                <div class="col-md-7">
                                    <img src="http://web.vehiclecare.in/images/logo.png" style="width: 164px;">  
                                </div>
                                <div class="col-md-5">
                                    <h4 style="line-height: 1;font-size: 15px;font-weight: normal;font-stretch: normal;font-style: normal;line-height: 1.54;letter-spacing: normal;color: #323232;">
                                        <b>Vehicle Care</b>
                                        <p>A new Enquiry Made By ' . $name . ' for Car Service.</p>
                                    </h4>
                                </div>
                            </div>
                            <table class="table table-bordered mt-5" style="border:1px solid whitesmoke;">
                                <tbody>
                                <tr>
                                    <td><b>Name</b></td>
                                    <td>' . $name . '</td>
                                </tr>
                                <tr>
                                    <td><b>Mobile No.</b></td>
                                    <td>' . $mobile . '</td>
                                </tr>
                                <tr>
                                    <td><b>Vehicle</b></td>
                                    <td>' . $vehicle . '</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </body>
            </html>
        ';
        return $htmlContent;
    }
    public function PrimeOTPMail($params)
    {
        $name = $params['username'];
        $otp = $params['otp'];
        $htmlContent = '
            <!DOCTYPE html>
            <html lang="en">
                <head>
                    <title>Vehicle Care</title>
                    <meta charset="utf-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
                </head>
                <body>
                    <div class="container-fluid mainDiv" style="background-color: #fafafa;width: 100%;padding: 50px;">
                        <div class="col-lg-8 col-md-8 col-sm-12 secondDiv" style="margin: 0 auto;background: white;padding:32px 32px 48px 32px !important;border-radius: 8px;box-shadow: 0 2px 4px 0 rgba(115, 134, 160, 0.1);background-color: #ffffff;margin-top: 15px;margin-bottom: 15px;">
                            <div class="row">
                                <div class="col-md-7">
                                    <img src="http://web.vehiclecare.in/images/logo.png" style="width: 164px;">  
                                </div>
                                <div class="col-md-5">
                                    <h4 style="line-height: 1;font-size: 15px;font-weight: normal;font-stretch: normal;font-style: normal;line-height: 1.54;letter-spacing: normal;color: #323232;">
                                        <b>Vehicle Care</b>
                                    </h4>
                                </div>
                                <div class="col-md-10">
                                    <h3>Dear ' + $name + ',</h3>
                                    <div style="text-align: center;"><h5>Thank You for you interest in Vehiclecare Prime Subscription</h5></div>
                                    <p>Your <b>OTP</b>< (One Time Password) for creating new account is <b>' + $otp + '</b>/p>.
                                </div>
                            </div>
                        </div>
                    </div>
                </body>
            </html>
        ';
        return $htmlContent;
    }
}

?>