<?php
ob_start();
function isMobile() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
if(isMobile()){
    echo "<script>location.href='mobilerror.php';</script>";
    //echo 'hello';
}
?>
<!Doctype html>
<html>
    <head>
       <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700,900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="contact-form-16/fonts/icomoon/style.css">


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="contact-form-16/css/bootstrap.min.css">
    
    <!-- Style -->
    <link rel="stylesheet" href="contact-form-16/css/style.css"> 
    <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/61309803d6e7610a49b3408e/1feit3k4h';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
    </head>
    <body>
    <div class="content">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-10">
          

          <div class="row justify-content-center">
            <div class="col-md-6">
              
              <h3 class="heading mb-4">All the best for your test!</h3>
              
              

              <p><img src="contact-form-16/images/undraw-contact.svg" alt="Image" class="img-fluid"></p>


            </div>
            <div class="col-md-6">
              
              <form class="mb-5" method="post" id="contactForm" name="contactForm">
                <!--<div class="row">-->
                <!--  <div class="col-md-12 form-group">-->
                <!--    <input type="text" class="form-control" name="name" id="name" placeholder="Your name">-->
                <!--  </div>-->
                <!--</div>-->
                <div class="row">
                  <div class="col-md-12 form-group">
                    <!--<textarea class="form-control" name="message" id="message" cols="30" rows="7" placeholder="Instructions"></textarea>-->
                    <p>1) It is mandatory to enter email to proceed with the test process.<br>2) Please ensure that you are attempting this test from desktop device.
                    <br>3) It is mandatory to allow the webcam & screen sharing otherwise test will not get submitted.  <br>4) The test link will be valid for 24 hours.<br><b>NOTE:Read all the instructions carefully</b></p>
                  </div>
                </div>  
                <div class="row">
                    <!--"/public_html/ct/Custom_Test/newemail-new.php"-->
                <form action="/public_html/ct/Custom_Test/newemail-new.php" method="post">
                  <div class="col-md-12 form-group">
                    <input type="text" required="" name="name" placeholder="Enter Name" class="form-control" id="name">
                    <br>
                    <input type="email" required="" name="email" placeholder="Enter Email" class="form-control" id="name">
                    <br>
                    <input type="text" maxlength="10" pattern='\d{10}' required="" name="number" placeholder="Enter 10 digit contact number" class="form-control" id="name">
                    <!--<br>-->
                    <!--<input type="text" required="" name="name" placeholder="Enter Degree/Course" class="form-control" id="name">-->
                  </div>
                
                
                <!--<div class="row">-->
                <!--  <div class="col-md-12 form-group">-->
                <!--    <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject">-->
                <!--  </div>-->
                <!--</div>-->
                
                <div class="row">
                  <div class="col-12">
                    <!--<input type="submit" class="btn btn-primary rounded-0 py-2 px-4" value="Proceed" name='btn'>-->
                     <button name='btn' type="submit" class="btn btn-primary rounded-0 py-2 px-4">Proceed</button>
                  <!--<span class="submitting"></span>-->
                  </div>
                </div>
              </form>
              </div>

              <!--<div id="form-message-warning mt-4"></div> -->
              <!--<div id="form-message-success">-->
              <!--  Your message was sent, thank you!-->
              <!--</div>-->
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
    
    

    <!--<script src="contact-form-16/js/jquery-3.3.1.min.js"></script>-->
    <!--<script src="contact-form-16/js/popper.min.js"></script>-->
    <!--<script src="contact-form-16/js/bootstrap.min.js"></script>-->
    <!--<script src="contact-form-16/js/jquery.validate.min.js"></script>-->
    <!--<script src="contact-form-16/js/main.js"></script>-->

        <!--<form method="post" action="">-->
        <!--<input type="text" required="" name="email" placeholder="Enter Email">-->
        <!--<button name='btn'>Submit</button>-->
        <!--</form>-->
    </body>
</html>
<?php
include ('config.php');
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    $email=$_POST['email'];
    $name = $_POST['name'];
    $contact_no = $_POST['number'];
    // echo "<h1>$email</h1><br><h1>$name</h1><br><h1>$contact_no</h1>";
    
    $sql = "INSERT INTO temp(email, name, contact_no) VALUES ('$email', '$name', '$contact_no')";
    $result = mysqli_query($con, $sql);
    // if($result)echo "<h1>HII THERE!!</h1>";
    
    //echo "$email<br>$name<br>$contact_no";
    
    $t=$_GET['tid'];
    // echo $email;
    $qu = array(
    'cid' => $_GET['cid'], 
    'exp' => $_GET['exp'],
    'tid' => $t,
    'm1' => $email,
    'lang'=>$_GET['lang'],
    'type'=>$_GET['type'],
    'f'=>$_GET['f']
    );
$qu = http_build_query($qu);
header("Location: start.php?$qu");
}
ob_end_flush();
?>