<?php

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
    
    $sql = "INSERT INTO inquiries (name, email, phonenumber,page_url,message,country,interested,budget,package)
    VALUES ('".$name."', '".$email."', '".$phone."','".$page_urls."','".$message."','".$country."','".$interested."','".$budget."','".$package."')";
    
    if ($conn->query($sql) === TRUE) {
      //echo "New record created successfully";
    } else {
      //echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
}
*/
$data='';

$data='<table style="width:100%;" border="1">';
	// echo "<pre>";
	// print_r($_POST);
	// exit();
foreach($_POST as $key=>$value){
if ($value=='undefined'||$value=='') {

}else{
	 $_key=ucwords(str_replace('_',' ',$key));
    $data.="<tr><td>$_key</td><td>$value</td></tr>";
}
   
}

$data.='</table>';

$headers = "MIME-Version: 1.0" . "\r\n";

$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'From: <info@salientwebsolutions.co.uk>' . "\r\n";

$subject='Salient Web Solutions - Inquiry';

// $headers .= array(

//     'From' => 'yruxwork@gmail.com',

//     //'Reply-To' => 'webmaster@example.com',

//     'X-Mailer' => 'PHP/' . phpversion()

// );


$mailSent=mail("bundle@salientwebsolutions.co.uk",$subject,$data,$headers);

if($mailSent){

    // echo json_encode(['status'=>'1','data'=>'Mail Sent']);
    header("location:../thank-you.php");

} else {

    header("location:../thank-you?status=email");

}

?>

