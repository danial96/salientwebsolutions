<?php

header('Access-Control-Allow-Origin: https://salientwebsolutions.co.uk');
header('Access-Control-Allow-Methods: POST');
header("Access-Control-Allow-Headers: X-Requested-With");

// Verify reCAPTCHA
if(!(isset($_POST['g-recaptcha-response']))){
    header("location:".$_POST['locationURL']."?recaptcha=required");
    exit;
}
elseif(isset($_POST['g-recaptcha-response'])){
    $captcha = $_POST['g-recaptcha-response'];
    $secretKey = "6LepcC8mAAAAAAXx61ECozlqxI-lUUA3fdCiIeLI"; // Replace with your secret key
    $response=file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secretKey."&response=".$captcha);
    $responseKeys = json_decode($response,true);
    if(intval($responseKeys["success"]) !== 1) {
        // reCAPTCHA verification failed
        header("location:".$_POST['locationURL']."?recaptcha=required");
        exit;
    }
}

/*
if($_POST){
    
    $servername = "localhost";
    $username = "wwwtheor_leads";
    $password = "8h28;QQ48O34";
    $dbname = "wwwtheor_leads";
    
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }
    
    if(isset($_POST['name'])){
        $name = $_POST['name'];
    }else{
        $name = "";
    }
    if(isset($_POST['email'])){
        $email = $_POST['email'];
    }else{
        $email = "";
    }
    if(isset($_POST['phone'])){
        $phone = $_POST['phone'];
    }else{
        $phone = "";
    }
    if(isset($_POST['message'])){
        $message = $_POST['message'];
    }else{
        $message = "";
    }
    
    if(isset($_POST['country'])){
        $country = $_POST['country'];
    }else{
        $country = "";
    }
    
    if(isset($_POST['page_url'])){
        $page_urls = $_POST['page_url'];
    }else{
        $page_urls = "";
    }
    
    if(isset($_POST['interested_in'])){
        $interested = $_POST['interested_in'];
    }else{
        $interested = "";
    }
    
    if(isset($_POST['budget'])){
        $budget = $_POST['budget'];
    }else{
        $budget = "";
    }
    
    if(isset($_POST['package'])){
        $package = $_POST['package'];
    }else{
        $package = "";
    }
    
    if(isset($_POST['package_price'])){
        $package_price = $_POST['package_price'];
    }else{
        $package_price = "";
    }
    
    if(isset($_POST['business_description'])){
        $business_description = $_POST['business_description'];
    }else{
        $business_description = "";
    }
    
    if(isset($_POST['design_peception'])){
        $design_peception = $_POST['design_peception'];
    }else{
        $design_peception = "";
    }
    
    if(isset($_POST['additional_comments'])){
        $additional_comments = $_POST['additional_comments'];
    }else{
        $additional_comments = "";
    }
    
    $sql = "INSERT INTO inquiries (name, email, phonenumber, page_url, message, country, interested, budget, package, package_price, business_description, design_peception, additional_comments)
    VALUES ('".$name."', '".$email."', '".$phone."','".$page_urls."','".$message."','".$country."','".$interested."','".$budget."','".$package."','".$package_price."','".$business_description."','".$design_peception."','".$additional_comments."')";
    
    if ($conn->query($sql) === TRUE) {
      //echo "New record created successfully";
    } else {
      //echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
}
*/


function ip_info($ip = NULL, $purpose = "location", $deep_detect = TRUE) {
    $output = NULL;
    if (filter_var($ip, FILTER_VALIDATE_IP) === FALSE) {
        $ip = $_SERVER["REMOTE_ADDR"];
        if ($deep_detect) {
            if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP))
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP))
                $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
    }
    $purpose    = str_replace(array("name", "\n", "\t", " ", "-", "_"), NULL, strtolower(trim($purpose)));
    $support    = array("country", "countrycode", "state", "region", "city", "location", "address");
    $continents = array(
        "AF" => "Africa",
        "AN" => "Antarctica",
        "AS" => "Asia",
        "EU" => "Europe",
        "OC" => "Australia (Oceania)",
        "NA" => "North America",
        "SA" => "South America"
    );
    if (filter_var($ip, FILTER_VALIDATE_IP) && in_array($purpose, $support)) {
        $ipdat = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=" . $ip));
        if (@strlen(trim($ipdat->geoplugin_countryCode)) == 2) {
            switch ($purpose) {
                case "location":
                    $output = array(
                        "city"           => @$ipdat->geoplugin_city,
                        "state"          => @$ipdat->geoplugin_regionName,
                        "country"        => @$ipdat->geoplugin_countryName,
                        "country_code"   => @$ipdat->geoplugin_countryCode,
                        "continent"      => @$continents[strtoupper($ipdat->geoplugin_continentCode)],
                        "continent_code" => @$ipdat->geoplugin_continentCode
                    );
                    break;
                case "address":
                    $address = array($ipdat->geoplugin_countryName);
                    if (@strlen($ipdat->geoplugin_regionName) >= 1)
                        $address[] = $ipdat->geoplugin_regionName;
                    if (@strlen($ipdat->geoplugin_city) >= 1)
                        $address[] = $ipdat->geoplugin_city;
                    $output = implode(", ", array_reverse($address));
                    break;
                case "city":
                    $output = @$ipdat->geoplugin_city;
                    break;
                case "state":
                    $output = @$ipdat->geoplugin_regionName;
                    break;
                case "region":
                    $output = @$ipdat->geoplugin_regionName;
                    break;
                case "country":
                    $output = @$ipdat->geoplugin_countryName;
                    break;
                case "countrycode":
                    $output = @$ipdat->geoplugin_countryCode;
                    break;
            }
        }
    }
    return $output;
}

// ============================================================
// SPAM PROTECTION - Multiple layers
// ============================================================

// 1. HONEYPOT CHECK - Bots fill hidden fields, humans don't
if (!empty($_POST['website_url'])) {
    exit; // Silent exit - bot detected
}

// 2. EMAIL DOMAIN BLACKLIST
$email_input = strtolower(isset($_POST['email']) ? $_POST['email'] : '');
$blocked_domains = [
    '.site', '.xyz', '.top', '.click', '.loan', '.win', '.bid',
    '.gq', '.cf', '.tk', '.ml', '.ga', 'bystriy', 'andy.site',
    'tempmail', 'guerrillamail', 'mailinator', 'throwam', 'yopmail',
    'trashmail', 'sharklasers', 'guerrillamailblock'
];
foreach ($blocked_domains as $domain) {
    if (strpos($email_input, $domain) !== false) {
        header("location:" . $_POST['locationURL'] . "?status=error");
        exit;
    }
}

// 3. NAME VALIDATION - Block bot-style names (numbers, underscores, random chars)
$name_input = isset($_POST['name']) ? $_POST['name'] : '';
if (preg_match('/[0-9_]{2,}/', $name_input) || strlen($name_input) > 60) {
    header("location:" . $_POST['locationURL'] . "?status=error");
    exit;
}

// 4. SPAM KEYWORD DETECTION in message
$message_input = strtolower(isset($_POST['message']) ? $_POST['message'] : '');
$spam_keywords = [
    'casino', 'lalabet', 'betway', 'bet365', 'poker', 'slots', 'gambling',
    'free spins', 'bonus', 'crypto', 'bitcoin', 'forex', 'trading signal',
    'viagra', 'cialis', 'pharmacy', 'pill', 'weight loss', 'loan offer',
    'click here', 'buy now', 'make money', 'work from home', 'earn $'
];
foreach ($spam_keywords as $keyword) {
    if (strpos($message_input, $keyword) !== false) {
        header("location:" . $_POST['locationURL'] . "?status=error");
        exit;
    }
}

// ============================================================
// END SPAM PROTECTION
// ============================================================

$data='';

$data='<table style="width:100%;" border="1">';
	// echo "<pre>";
	// print_r($_POST);
	// exit();
foreach($_POST as $key=>$value){
if ($value=='undefined'||$value=='' || $key == "ServicesSelect") {

}else{
	 $_key=ucwords(str_replace('_',' ',$key));
    $data.="<tr><td>$_key</td><td>$value</td></tr>";
}
    if(isset($_POST['ServicesSelect'])){
        $bodyy = implode(", ", $_POST['ServicesSelect']);
        $data.="<tr><td>Services</td><td>$bodyy</td></tr>";
    }
   
}
$country_code = ip_info("Visitor", "Country Code");
$country_name = ip_info("Visitor", "Country");

$data.="<tr><td>Country Name</td><td>$country_name</td></tr>";
$data.="<tr><td>Country Code</td><td>$country_code</td></tr>";

$data.='</table>';

$headers = "MIME-Version: 1.0" . "\r\n";

$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'From: <info@salientwebsolutions.co.uk>' . "\r\n";

$subject='Salient Web Solution - Inquiry';

// $headers .= array(

//     'From' => 'yruxwork@gmail.com',

//     //'Reply-To' => 'webmaster@example.com',

//     'X-Mailer' => 'PHP/' . phpversion()

// );


  //$mailSent=mail("m.i.c.r.e.a.t.i.v.e.w.o.r.d.s@gmail.com",$subject,$data,$headers);
  $mailSent=mail("info@salientwebsolutions.co.uk",$subject,$data,$headers);
//   $mailSent=mail("garyanderson2828@gmail.com",$subject,$data,$headers);
//   $mailSent=mail("adnan.raza@thesoftcube.com",$subject,$data,$headers);

if($mailSent){

    // echo json_encode(['status'=>'1','data'=>'Mail Sent']);
    header("location:../thank-you.php");

} else {

    header("location:../thank-you.php?status=email");

}

?>

