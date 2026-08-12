<?php
$formtype =$_POST['contactform'];
if($formtype=='1'){
	$subject = "Packages Inquiry : ".$_POST['first_name'];
}
elseif($formtype=='2'){
	$subject = "Get Started Inquiry : ".$_POST['first_name'];
}
elseif($formtype=='3'){
	$subject = "Get Free Consultancy : ".$_POST['first_name'];
}
elseif($formtype=='4'){
	$subject = "Newsletter Inquiry : ".$_POST['first_name'];
}

elseif($formtype=='5'){
	$subject = "Book a call Inquiry : ".$_POST['first_name'];
}
elseif($formtype=='6'){
	$subject = "Get Free Consultancy -- PPC : ".$_POST['first_name'];
}

$data='<table style="width:40%;  border-collapse: collapse;">';
$data.='<thead style="background:#000; padding:10px;"><tr><td colspan="3" style="text-align:center"><a href="https://logodesigntown.com/"><img src="images/logo-main.png" class="img-responsive" alt="Logo Design Town"></a></td></tr></thead>';
foreach($_POST as $key=>$value){
    $_key=ucwords(str_replace('_',' ',$key));
    $data.='<tr style="border: 1px solid black;"><td style=" border-collapse: collapse; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">'.$_key.'<td><td style=" border: 1px solid black; border-collapse: collapse; padding: 15px; text-align: left; font-size:15px">'.$value.'</td></tr>';
}
$data.='</table>';
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$mailSent=mail("info@salientwebsolutions.co.uk.test-google-a.com,arnie@logodesigntown.com.test-google-a.com,sales@logodesigntown.com.test-google-a.com,mohammadsaqib970@gmail.com",$subject,$data,$headers);
if($mailSent){
    echo json_encode(['status'=>'1','data'=>'Mail Sent','mail'=>$mailSent]);
} else {
    echo json_encode(['status'=>'0','data'=>'Some error occured']);
}
?>
