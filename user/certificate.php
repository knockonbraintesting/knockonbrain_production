<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<?php

date_default_timezone_set("Asia/Kolkata");
session_start();
include 'config.php';
// $cid=$_SESSION['ID'];
$email=$_SESSION['user_nicename'];
// echo $cid;
// echo $email;
// $connect = mysqli_connect("localhost", "root", "", "testing1");
//   session_start();
    if(isset($_SESSION['user_nicename'])) {
        
        include 'data.php';
    
        $cid=$_SESSION['ID'];
    $user= mysqli_query($con1, "Select * from users where ID=$cid");
    $user_date = mysqli_fetch_array($user);
    $user_exp = $user_date['exp_date'];
    //$user_exp=$user_date['exp_date'];
     $user_reg=$user_date['user_registered'];
    $current="2022-04-02";
    $user_type=$user_date['type'];
    $timestamp = date('Y-m-d H:i:s');
        //when form is submit 
        //check whether elements are empty or not ,if not empty proceed further
        if(isset($_POST['submit']))
        {
            
             if($user_exp>$timestamp){//check whether trial period valid or not
             
             $tid=$_POST['checkboxName'];
             $lang=$_POST['language'];
             $type=$_POST['psycho'];
             $customExpDate = $_POST['expDate'];         
             $one=0;
             if($lang!="")$one=1;
             if($type!="")$one=$one+1;
          
            $sql_code="SELECT count(lg) as counts FROM `code_result` WHERE cid='$cid' ";
             $sql_p="SELECT count(email) as countss FROM `psycho_details` WHERE cid='$cid' and status='Attempted' ";
            $sql_tocheck="SELECT count( quiz_name) as count FROM `results` WHERE cid='$cid' ";
            $result_tocheck=mysqli_query($con1,$sql_tocheck);
            $result_p=mysqli_query($con1,$sql_p);
            $result_code=mysqli_query($con1,$sql_code);
            $total_count=0;
            //$value_row=mysqli_fetch_assoc($result_tocheck);
            //$valuePresent=$value_row[0];
            if($row = mysqli_fetch_assoc($result_tocheck))
            {
                
                $total_count=$row['count'];
               
            }
              if($row1 = mysqli_fetch_assoc($result_code))
            {
               
                $total_count=$total_count+$row1['counts'];
              
            }
              if($row2 = mysqli_fetch_assoc($result_p))
            {
                
                $total_count=$total_count+$row2['countss'];
               
            }
      /******************************************************************************************/  
             
          if(empty($_POST['address'])){
              echo '<script language="javascript">';
            echo 'alert("Please enter email")';
            echo '</script>';
          }
          
          else if($tid==NULL && $lang=="" && $type==""){
            echo '<script language="javascript">';
            echo 'alert("Please select atleast 1 test")';
            echo '</script>';
          }

          else if(count($tid)>4){
            echo '<script language="javascript">';
            echo 'alert("Please select maximum 4 MCQ tests")';
            echo '</script>';
          } /******************************************************************************************/   
          else if($user_reg<$current and $user_type=='trial')
          {

                //  echo "alert('$scripts')";
                //  echo '</script>';?>
                    <script>
                         window.addEventListener('load',function(){
                      swal({
                            title: "Free account candidate screening quota exhausted!",
                            text:  "Please subscribe premium plan to screen more candidates.",
                           icon: "warning",
                            buttons: "subscribe",
                        //   buttons: true,
                            dangerMode: true,
                          })
                        .then((willDelete) => {
                        if (willDelete) {
                              //console.log('subscribed');
                              window.location.href = "subscription.php";
                            }
                           else {
                                console.log('no');
                          }
                        });   
                });
                
                </script><?php
            }
           
                else if($user_type=='trial' and $total_count+count($tid)+$one>250){
                
                    
                    //  echo "alert('$scripts')";
                    //  echo '</script>'?>
                    <script>
                  //alert message for trial end and subscription button
                         window.addEventListener('load',function(){
                      swal({
                            title: "Invite Limit Exceeded!!",
                            text:  "You have reached the limit to conduct 250 tests in trial period. Please subscribe premium plan to screen more candidates.",
                          icon: "warning",
                            buttons: "subscribe",
                        //   buttons: true,
                            dangerMode: true,
                          })
                        .then((willDelete) => {
                        if (willDelete) {
                              //console.log('subscribed');
                              window.location.href = "subscription.php";
                            }
                          else {
                                console.log('no');
                          }
                        });   
                });
                
                </script><?php
                    
            }  /******************************************************************************************/   
      
          else{
              $address = $_POST['address'];
            //  $cid=$_SESSION['ID'];
            $current_username=$_SESSION['user_nicename'];
            $exp=Date('Y-m-d H:i:s', strtotime("+$customExpDate hours"));
            $email = preg_split("/[\s,]+/", $address);
      
            $to = implode(",", $email);
             foreach($email as $d)
            {
                echo "hiii";
                $sql="INSERT INTO psycho_details(cid,date,email,exp_date) VALUES(:cid,:timestamp,:d,:exp)";
                $stmt=$pdo->prepare($sql);
                $stmt->execute(['cid'=>$cid,'timestamp'=>$timestamp,'d'=>$d,'exp'=>$exp]);
                echo "hiii";
            }
            foreach($email as $d)
            {
              foreach($tid as $t){
              $sql="INSERT INTO details(cid,quiz_id,date,email,exp_date) VALUES(:cid,:t,:timestamp,:d,:exp)";
              $stmt=$pdo->prepare($sql);
              $stmt->execute(['cid'=>$cid,'t'=>$t,'timestamp'=>$timestamp,'d'=>$d,'exp'=>$exp]);
            }
            }
            foreach($email as $d)
            {
                $sql="INSERT INTO code_details(cid,date,email,exp_date, lang) VALUES(:cid,:timestamp,:d,:exp, :lang)";
                $stmt=$pdo->prepare($sql);
                $stmt->execute(['cid'=>$cid,'timestamp'=>$timestamp,'d'=>$d,'exp'=>$exp, 'lang'=>$lang]);
            }
            $data = array('tid'=>$tid,'lang'=>$lang,'type'=>$type,'date'=>$timestamp);
            $build=http_build_query($data);
            header("Location:ainvitation.php?$build");
          }
             }
        else
        { 
            if($user_type=='trial' || $user_type=='add-on1'){
             ?>
              <script>
   //alert message for trial end and subscription button
         window.addEventListener('load',function(){
      swal({
            title: "TRIAL HAS ENDED",
            text: "If you want to continue then subscribe!",
           icon: "warning",
            buttons: "subscribe",
        //   buttons: true,
            dangerMode: true,
          })
        .then((willDelete) => {
        if (willDelete) {
              //console.log('subscribed');
              window.location.href = "subscription.php";
            }
           else {
                console.log('no');
          }
        });   
});

</script>
       <?php
}else{
    ?>
     <script>
   //alert message for trial end and subscription button
         window.addEventListener('load',function(){
      swal({
            title: "SUBSCRIPTION ENDED",
            text: "Renew subscription to keep enjoying the services!",
           icon: "warning",
            buttons: "Renew",
        //   buttons: true,
            dangerMode: true,
          })
        .then((willsubscribe) => {
        if (willsubscribe) {
              //console.log('subscribed');
              window.location.href = "subscription.php";
            }
           else {
                console.log('no');
          }
        });   
});

</script>         
    <?php
}
        }
         }
        
         if(isset($_POST['bitu'])){
             
             if($user_exp>$timestamp){//check whether trial period valid or not
             $tid=$_POST['checkboxName'];
            //  $lang=$_POST['language'];
            //  $type=$_POST['psycho'];
             $customExpDate = $_POST['expDate'];
             
              /*********************************************************************************************************/
              $one=0;
             if($lang!="")$one=1;
             if($type!="")$one=$one+1;
          
            $sql_code="SELECT count(lg) as counts FROM `code_result` WHERE cid='$cid' ";
             $sql_p="SELECT count(email) as countss FROM `psycho_details` WHERE cid='$cid' and status='Attempted' ";
            $sql_tocheck="SELECT count( quiz_name) as count FROM `results` WHERE cid='$cid' ";
            $result_tocheck=mysqli_query($con1,$sql_tocheck);
            $result_p=mysqli_query($con1,$sql_p);
            $result_code=mysqli_query($con1,$sql_code);
            $total_count=0;
            //$value_row=mysqli_fetch_assoc($result_tocheck);
            //$valuePresent=$value_row[0];
            if($row = mysqli_fetch_assoc($result_tocheck))
            {
                
                $total_count=$row['count'];
               
            }
              if($row1 = mysqli_fetch_assoc($result_code))
            {
               
                $total_count=$total_count+$row1['counts'];
              
            }
              if($row2 = mysqli_fetch_assoc($result_p))
            {
                
                $total_count=$total_count+$row2['countss'];
               
            }
             /*********************************************************************************************************/
             
            if($tid==NULL && $lang=="" && $type==""){
            echo '<script language="javascript">';
            echo 'alert("Please select atleast 1 test")';
            echo '</script>';
          }
       
          else if(count($tid)>4 ){
            echo '<script language="javascript">';
            echo 'alert("Please select maximum 4 MCQ tests")';
            echo '</script>';
          }/*************************************************************************************/
          else if($user_reg<$current and $user_type=='trial')
          {
                // echo '<script language="javascript">';
                // $scripts="Free account candidate screening quota exhausted! \\nPlease subscribe premium plan to screen more candidates.";
                //  echo "alert('$scripts')";
                //  echo '</script>';?>
                    <script>
                         window.addEventListener('load',function(){
                      swal({
                            title: "Free account candidate screening quota exhausted!",
                            text:  "Please subscribe premium plan to screen more candidates.",
                           icon: "warning",
                            buttons: "subscribe",
                        //   buttons: true,
                            dangerMode: true,
                          })
                        .then((willDelete) => {
                        if (willDelete) {
                              //console.log('subscribed');
                              window.location.href = "subscription.php";
                            }
                           else {
                                console.log('no');
                          }
                        });   
                });
                
                </script><?php
            }
           
                else if($user_type=='trial' and $total_count+count($tid)+$one>250){
                
                    // echo '<script language="javascript">';
                    // $scripts="Invite Limit Exceeded! \\nYou have reached the limit to conduct 250 tests in trial period. Please subscribe premium plan to screen more candidates.";
                    
                    //  echo "alert('$scripts')";
                    //  echo '</script>'?>
                    <script>
                  //alert message for trial end and subscription button
                         window.addEventListener('load',function(){
                      swal({
                            title: "Invite Limit Exceeded!!",
                            text:  "You have reached the limit to conduct 250 tests in trial period. Please subscribe premium plan to screen more candidates.",
                          icon: "warning",
                            buttons: "subscribe",
                        //   buttons: true,
                            dangerMode: true,
                          })
                        .then((willDelete) => {
                        if (willDelete) {
                              //console.log('subscribed');
                              window.location.href = "subscription.php";
                            }
                          else {
                                console.log('no');
                          }
                        });   
                });
                
                </script><?php
                    
            }  /******************************************************************************************/
          else{
 
             $customExpDate = $_POST['expDate'];
            $address = $_POST['address'];
            //  $cid=$_SESSION['ID'];
            $current_username=$_SESSION['user_nicename'];
            $exp=Date('Y-m-d H:i:s', strtotime("+$customExpDate hours"));
            $email = preg_split("/[\s,]+/", $address);
      
            $to = implode(",", $email);
             foreach($email as $d)
            {
                echo "hiii";
                $sql="INSERT INTO psycho_details(cid,date,email,exp_date) VALUES(:cid,:timestamp,:d,:exp)";
                $stmt=$pdo->prepare($sql);
                $stmt->execute(['cid'=>$cid,'timestamp'=>$timestamp,'d'=>$d,'exp'=>$exp]);
                echo "hiii";
            }
            foreach($email as $d)
            {
              foreach($tid as $t){
              $sql="INSERT INTO details(cid,quiz_id,date,email,exp_date) VALUES(:cid,:t,:timestamp,:d,:exp)";
              $stmt=$pdo->prepare($sql);
              $stmt->execute(['cid'=>$cid,'t'=>$t,'timestamp'=>$timestamp,'d'=>$d,'exp'=>$exp]);
            }
            }
            foreach($email as $d)
            {
                $sql="INSERT INTO code_details(cid,date,email,exp_date, lang) VALUES(:cid,:timestamp,:d,:exp, :lang)";
                $stmt=$pdo->prepare($sql);
                $stmt->execute(['cid'=>$cid,'timestamp'=>$timestamp,'d'=>$d,'exp'=>$exp, 'lang'=>$lang]);
            }
            echo "$exp";
            $data = array('m1'=>'', 'tid'=>$tid,'cid'=>$cid,'exp'=>$exp,'expDate'=>$customExpDate);
            $build=http_build_query($data);
            header("Location:../ct/Custom_Test/certifications_start.php?$build");
          }
             }
        else
        { 
            if($user_type=='trial' || $user_type=='add-on1'){
             ?>
              <script>
   //alert message for trial end and subscription button
         window.addEventListener('load',function(){
      swal({
            title: "TRIAL HAS ENDED",
            text: "If you want to continue then subscribe!",
           icon: "warning",
            buttons: "subscribe",
        //   buttons: true,
            dangerMode: true,
          })
        .then((willDelete) => {
        if (willDelete) {
              //console.log('subscribed');
              window.location.href = "subscription.php";
            }
           else {
                console.log('no');
          }
        });   
});

</script>
       <?php
}else{
    ?>
     <script>
   //alert message for trial end and subscription button
         window.addEventListener('load',function(){
      swal({
            title: "SUBSCRIPTION ENDED",
            text: "Renew subscription to keep enjoying the services!",
           icon: "warning",
            buttons: "Renew",
        //   buttons: true,
            dangerMode: true,
          })
        .then((willsubscribe) => {
        if (willsubscribe) {
              //console.log('subscribed');
              window.location.href = "subscription.php";
            }
           else {
                console.log('no');
          }
        });   
});

</script>         
    <?php
}
        }
         }
    
$tab_query = "SELECT * FROM `tab-menu` WHERE tabid = 4";
$qquery = "SELECT * FROM exam_category WHERE tabid = 4";
         
//$qquery="SELECT * from exam_category ";
$tab_result = mysqli_query($db, $tab_query);
$qqresult=mysqli_query($db, $qquery);
$tab_menu = '';
$tab_content = '';
$i = 0;
// $cid=141;
while($row = mysqli_fetch_array($tab_result))
{
    if($i == 0) {
        $tab_menu .= '<li class="active"><a href="#'.$row["tabid"].'" data-toggle="tab">'.$row["Tab_name"].'</a></li>';
        $tab_content .= '<div id="'.$row["tabid"].'" class="tab-pane fade in active">';
    } else {
        $tab_menu .= '<li><a href="#'.$row["tabid"].'" data-toggle="tab">'.$row["Tab_name"].'</a></li>';
        $tab_content .= '<div id="'.$row["tabid"].'" class="tab-pane fade">';
    }
 if ($row["tabid"] == 4) {
    // Fetch the specific main_category with mid = 30
    $main_query = "SELECT * FROM main_category WHERE mid = 30 or mid = 31 or mid = 32";
    $main_result = mysqli_query($db, $main_query);

    if (!$main_result) {
        die('Invalid query: ' . mysqli_error($db));
    }

    if (mysqli_num_rows($main_result) == 0) {
        echo "No main category found with mid = 30.";
    } else {
        while ($main_row = mysqli_fetch_array($main_result)) {
            $mid = $main_row['mid'];
            $tab_content .= '
            <div>
                <label style="color:#337ab7; white-space: pre; margin-right: 55%;">'.$main_row["mname"].'</label> 
            </div>';
            
            // Fetch exams under the main_category with mid = 30
            $product_query = "SELECT * FROM exam_category WHERE main_category='".$mid."' AND (cid IS NULL) ORDER BY category";
            $product_result = mysqli_query($db, $product_query);
    
            if (!$product_result) {
                die('Invalid query: ' . mysqli_error($db));
            }
    
            if (mysqli_num_rows($product_result) == 0) {
                echo "No exams found for main category with mid = 30.";
            } else {
                $tab_content .= '<div style="display: block;">'; // Use block display for vertical layout
                while ($sub_row = mysqli_fetch_array($product_result)) {
                    $tab_content .= '
                    <div style="margin: 10px 0;">
                        <label style="font-size: 1em;" for="checkbox_'.$sub_row["id"].'">
                            <input type="radio" id="checkbox_'.$sub_row["id"].'" name="checkboxName[]" value="'.$sub_row["id"].'"> '.$sub_row["category"].'
                        </label>
                    </div>';
                }
                $tab_content .= '</div>'; // End block display container
            }
        }
    }
    
}

   // else {
    //     print('in else loop');
    // }

    $tab_content .= '<div style="clear:both"></div></div>';
    $i++;
}


// include "../client12/jheader.php";
?>
<script type="text/javascript">
    function validateCheckboxSelection() {
        // Get all checkboxes with name 'checkboxName[]'
        var checkboxes = document.querySelectorAll('input[name="checkboxName[]"]');
        var isChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);

        if (!isChecked) {
            alert('Please select at least one test.');
            return false; // Prevent form submission
        } else {
            return true; // Allow form submission
        }
    }

    function onStartTestButtonClick() {
        if (validateCheckboxSelection()) {
            window.location.href = testLink;
        }
    }
</script>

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
<!DOCTYPE HTML> 
<html>
<head>
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M2DF9WK');</script>
<!-- End Google Tag Manager -->
    <title>Schedule Test</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Free Datta Able Admin Template come up with latest Bootstrap 4 framework with basic components, form elements and lots of pre-made layout options" />
    <meta name="keywords" content="admin templates, bootstrap admin templates, bootstrap 4, dashboard, dashboard templets, sass admin templets, html admin templates, responsive, bootstrap admin templates free download,premium bootstrap admin templates, datta able, datta able bootstrap admin template, free admin theme, free dashboard template"/>
    <meta name="author" content="CodedThemes"/>

    <!-- Favicon icon -->
    <!--<link rel="icon" href="../datta-lite/assets/images/favicon.ico" type="image/x-icon">-->
    <link rel=" icon" type="image/png" href="../images/favicon-logo1.png"/>
    <!-- fontawesome icon -->
    <link rel="stylesheet" href="../datta-lite/assets/fonts/fontawesome/css/fontawesome-all.min.css">
    <!-- animation css -->
    <link rel="stylesheet" href="../datta-lite/assets/plugins/animation/css/animate.min.css">
    <!-- vendor css -->
    <link rel="stylesheet" href="../datta-lite/assets/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet">


  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />-->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <!--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>-->
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
        
    
    <link rel="shortcut icon" href="assets/images/favicon.ico" />
    <link rel=" icon" type="image/jpg" href="../images/fevicon.jpg"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css">
    
<script src="https://kit.fontawesome.com/80d99e7a2a.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">



<style>

html{
    font-size: revert;
}
 body {
     font-family: "Open Sans", sans-serif !important;
    background-color:white;
    color:black;
    /*background-color: #f1f1f1;*/
    background-position: center;
    background-size: cover;
    background-image: linear-gradient( rgba(230, 234, 240,0.2), rgba(245, 247, 250,0.1) ),url(bg.webp);
    overflow-x:hidden;
    overflow-y:auto;
    
    }
    @media screen and (max-width: 768px){
            .main{
              margin-top:12rem;
               width:revert;
               height: 190px;
            }
            
            .tab-content{
                 height:370px;
            }
            body{
                overflow-y:auto;
            }
        }
    .bitu { 
        background: none!important; 
        border: none; 
        padding: 0!important; /*optional*/ 
        font-family: arial, sans-serif; /*input has OS specific font-family*/ 
        color: #069; 
        /*text-decoration: underline; */
        cursor: pointer; 
        margin-top:10px;
        position:relative;
        
    }
    .fixed-button {
     position: fixed; 
     bottom: -50px; 
     right: 30px; 
     opacity: 0; 
     z-index: 9; 
     -webkit-transition: all 0.5s ease; 
     transition: all 0.5s ease; 
     -webkit-animation: pulse 2s infinite; 
     animation: pulse 2s infinite; 
     border-radius: 0.25rem; 
        display: none;
    }
     /* The Modal (background) */
    .modal {
    position:absolute;
    max-height:90vh;
    overflow-y:auto;
    width:90%;
    margin:auto;
    }
    
    /* Modal Content */
    .modal-content {
        line-height: 1.5rem;
        background-color: white;
        margin: auto;
        padding:10px ;
        border: 1px solid #888;
        width: 45%;
        border-radius: 5px;
        box-shadow: 0px 11px 35px 2px #2B3856;
    }
    .h2cl{
      font-size: 20px;
      margin-top:10px;
    }
    
    .time1{
        background-color: #fff;
        /*border: 2px solid #1de9b6;*/
        border:2px solid #67B2E0;
        border-radius: 7px;
        /*border-radius: 4px solid ;*/
        color: #04366e;
    }

    .close1{
        display: -webkit-box;
        display: -webkit-flex;
        display: -moz-box;
        display: -ms-flexbox;
        display: flex;
        justify-content: center;
        align-items: center;
        position: absolute;
        width: 2rem;
        height: 2rem;
        border: 1px solid #e7e7e7;
        border-radius: 50%;
        background: #fff;
        top: -13px;
        left: 100%;
        -webkit-transform: translateX(-50%);
        -moz-transform: translateX(-50%);
        -ms-transform: translateX(-50%);
        transform: translateX(-50%);
        background-color: black;
        color: white;
        font-size: 1.5rem;
    }
    .close1:hover,
    .close1:focus {
        background-color: #f2f2f2;
      color: red;
      text-decoration: none;
      cursor: pointer;
    }
    
    /*schedule test*/
    .card{
        box-shadow: -2px 8px 20px #2b3856;
        border-radius:5px !important;
    }
    .contact100-form-symbol {
        display: -webkit-box;
        display: -webkit-flex;
        display: -moz-box;
        display: -ms-flexbox;
        display: flex;
        justify-content: center;
        align-items: center;
        position: absolute;
        width: 5rem;
        height: 5rem;
        border: 1px solid #e7e7e7;
        border-radius: 50%;
        background: #fff;
        top: -50px;
        left: 50%;
        
        -webkit-transform: translateX(-50%);
        -moz-transform: translateX(-50%);
        -ms-transform: translateX(-50%);
        transform: translateX(-50%);
    }
    .contact100-form-symbol img {
        max-width: 49px;
    }
    .info
    {
        float: right;
        background-color:#103F6E;
        color: white;
        width: 350px;
        padding: 20px 0px 200px 0px;
    }
    .info h4
    {
        text-align: center;
        font-size: 20px;
        margin-bottom: 33px;
    }
    .info .icon
    {
        margin-bottom: 15px;
        padding-left: 35px;
    }
    .info .icon i
    {
        font-size: 25px;
        margin-right: 15px;
    }
    .rtest
    {
        float: right;
        font-size: 15px;
    }

    .grid-item {
      padding:0 50px;
      font-weight: 800;
    }
  
  
    
    #address
    {  
        border: 1px solid #e7e7e7;
        border-radius:0px!important;
        padding: 10px 10px;
      
        margin-top:10px;
        width: 100%;    
        font-size:12px;
        height:142px;
        font-weight:normal;
        font-style: oblique;
        resize: none;
        overflow:auto;
    }
    
    #address:focus
    {
        box-shadow: 0 5px 25px #035753;
        outline: none;
        height:142px;
    }
    label{
        margin-bottom:revert;
    }
     a {
     text-decoration: none;
    }
a:hover {
  color:black;
  text-decoration: none;
  cursor: pointer;
}
.test{
    color:black;
}
.test:hover,
.test:focus{
    color:white;
    transition: all 500ms ease;
}
 .createtest1 {
   
     background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
 
    border-radius: 5px;
    /*border-radius:0px!important;*/
   
    height: 50px;
    font-weight: bold;
    cursor: pointer;
    background-color: #edf6fa;
    border: 2px solid #1dc4e9;
    /*border-radius: 4px;*/
    appearance: none;
    padding: 8px 38px 10px 18px;
    -webkit-appearance: none;
    -moz-appearance: none;
    transition:800ms ease all;
    /*transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;*/
  }

 .createtest {
     background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
    
    border-radius: 5px;
    /*border-radius:0px!important;*/
    /*margin-left:216px;*/
    height: 50px;

    font-weight: bold;
    cursor: pointer;
    background-color: #edf6fa;
    border: 2px solid #1dc4e9;
    /*border-radius: 4px;*/
    color: black;
    appearance: none;
    padding: 8px 38px 10px 18px;
    -webkit-appearance: none;
    -moz-appearance: none;
    transition:800ms ease all;
    /*transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;*/
  }

 
  .createtest:hover,
  .createtest:focus {
 
    
  color: white;
  transition: all 500ms ease;
  }

    
    .jbtn{
      background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
      color:#fff;
      border:none;
      position:relative;
      height:45px;
      margin-bottom: -20px;
      margin-top: -20px;
      font-size:1.1em;
      padding:0.1em 1em;
      cursor:pointer;
      transition:800ms ease all;
      outline:none;
    }
    .jbtn:hover{
      background:#fff;
      color:#1dc4e9;
    }
    .jbtn:before,.jbtn:after{
      content:'';
      position:absolute;
      top:0;
      right:0;
      height:2px;
      width:0;
     background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
      transition:400ms ease all;
    }
    .jbtn:after{
      right:inherit;
      top:inherit;
      left:0;
      bottom:0;
    }
    .jbtn:hover:before,.jbtn:hover:after{
      width:100%;
      transition:800ms ease all;
    }
    
    
    
 @media screen and (max-width: 792px){   
.modal-content {
    margin-top: 20px;
    width: 90%;
  }
 
 }
  @media screen and (max-width: 995px){  
    .card{
      margin-top: 45px;
    }
    .grid-item {
        padding: 0 10px;
        font-weight: 800;
    }
    
  }
  

 .pcoded-navbar {
  display: block;
  z-index: 1029;
  position: fixed;
  -webkit-transition: all 0.3s ease-in-out;
  transition: all 0.3s ease-in-out;
  -webkit-box-shadow: 1px 0 20px 0 #3f4d67;
          box-shadow: 1px 0 20px 0 #3f4d67;
  width: 264px;
  height: 100vh;
  top: 0;
  background: #3f4d67;
  color: #a9b7d0;
}

.pcoded-navbar ul {
  padding-left: 0;
  list-style: none;
  margin-bottom: 0;
}

.pcoded-navbar.mob-open ~ .pcoded-header:before,
.pcoded-navbar.mob-open ~ .pcoded-main-container:before, .pcoded-navbar.navbar-collapsed:hover ~ .pcoded-header:before,
.pcoded-navbar.navbar-collapsed:hover ~ .pcoded-main-container:before {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0) !important ;
  z-index: 1;
}
 .pcoded-navbar .pcoded-inner-navbar li.active > a, .pcoded-navbar .pcoded-inner-navbar li:focus > a, .pcoded-navbar .pcoded-inner-navbar li:hover > a {
    color: #1dc4e9;
}

.nav>li>a:focus, .nav>li>a:hover {
    text-decoration: none;
     background-color: revert; 
}

.tab-content{
    margin-bottom: 15px;
    overflow-y:auto;
    height:250px;
    width: 100%;
}
.trophy-icon {
    color: yellow;
    margin-right: 5px; 
}
.pcoded-micon {
    margin-right: 0; /* Remove right margin */
    padding-right: 0; /* Remove right padding */
}
.fas.fa-trophy {
    margin-right: 5px; /* Adjust spacing between the icon and text */
}
.certification-link {
    margin-left: 10px; /* Adjust this value to move it further or closer */
}


</style>
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M2DF9WK"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<!-- [ Pre-loader ] start -->
<div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
   <!-- [ navigation menu ] start -->
    <nav class="pcoded-navbar">
        <div class="navbar-wrapper">
            <div class="navbar-brand header-logo">
                <a href="https://knockonbrain.com/" class="b-brand">
                    <div class="b-bg">
                       <!--<img style="width:66px; height:55px; color: white;" src="../Knockonbrain logo.png" alt="" class="feather b-brand">-->
                       <i class="feather icon-command"></i>
                       <!--<img src="../Knockonbrain logo.png" alt="" class="feather b-brand">-->
                    </div>
                    <span class="b-title">Knock On Brain</span>
                </a>
                <a class="mobile-menu" id="mobile-collapse" href="javascript:"><span></span></a>
            </div>
            <div class="navbar-content scroll-div">
                <ul class="nav pcoded-inner-navbar">
        
                 
            


<li class="nav-item pcoded-menu-caption">
                        <label>Certifications</label>
                    </li>


                     <li data-username="dashboard Default Ecommerce CRM Analytics Crypto Project" class="nav-item">
                     <a href="https://knockonbrain.com/user/certificate.php" class="nav-link certification-link" style="margin-left: 1px;">
    <span class="pcoded-mtext" style="font-size: 1em;">
        <i class="fas fa-trophy" style="color: yellow; margin-right: 8px; font-size: 1.5em;"></i> Certifications
    </span>
</a>                     </li>
<li data-username="Charts Morris" class="nav-item">
    <a href="../user/certificationresult.php" class="nav-link">
        <span class="pcoded-micon">
            <i class="fas fa-medal"></i>
        </span>
        <span class="pcoded-mtext">Certification Results</span>
    </a>
</li>

                   
                    
                 
                     <li class="nav-item pcoded-menu-caption">
                        <label>Report</label>
                    </li>
                  
                    <li data-username="Charts Morris" class="nav-item"><a href="../user/canreport_certifications.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">View Report</span></a></li>
                    <!--<li data-username="Charts Morris" class="nav-item"><a href="../user/details.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">Invitation Status</span></a></li>-->
                    
                    
                    <!--<li data-username="form elements advance componant validation masking wizard picker select" class="nav-item">-->
                    <!--    <a href="../CLient/newtest.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Generate MCQ Test Link</span></span></a>-->
                    <!--</li>-->
                    <li class="nav-item pcoded-menu-caption">
                        <label>Personalization</label>
                    </li>
                    <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/profile_certifications.php" class="nav-link "><span class="pcoded-micon"><i class="fa fa-user"></i></span><span class="pcoded-mtext">Profile</span></a></li>
<!--                    <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/subscription.php" class="nav-link "><span class="pcoded-micon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bell-fill" viewBox="0 0 16 16">-->
<!--  <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zm.995-14.901a1 1 0 1 0-1.99 0A5.002 5.002 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901z"/>-->
<!--</svg></span><span class="pcoded-mtext">Subscription</span></a></li>-->
<!-- <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/subscription.php" class="nav-link "><span class="pcoded-micon"><i class='fas fa-dollar-sign'></i></span><span class="pcoded-mtext">Plan & Pricing</span></a></li>  -->
                    <li class="nav-item pcoded-menu-caption">
                        <label>Exit</label>
                    </li>
                    <li data-username="Charts Morris" class="nav-item">
                        <a href="https://knockonbrain.com/user/logout.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-log-out"></i></span><span class="pcoded-mtext">Log Out</span></a></li>
                    <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/instructions.php" class="nav-link "><span class="pcoded-micon"><i class="fas fa-info-circle"></i></span><span class="pcoded-mtext">Help ?</span></a></li>
            </div>
        </div>
    </nav>
    <!-- [ navigation menu ] end -->

    <!-- [ Header ] 
     -->
    <header class="navbar pcoded-header navbar-expand-lg navbar-light">
        <div class="m-header">
            <a class="mobile-menu" id="mobile-collapse1" href="javascript:"><span></span></a>
            <a href="https://knockonbrain.com/" class="b-brand">
                   <div class="b-bg">
                       <!--<img style="width:66px; height:45px; color: white;" src="../Knockonbrain logo.png" alt="" class="feather b-brand">-->
                       <i class="feather icon-command"></i>
                       
                   </div>
                   <span class="b-title">Knock On Brain</span>
               </a>
        </div>
        <a class="mobile-menu" id="mobile-header" href="javascript:">
            <i class="feather icon-more-horizontal"></i>
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav mr-auto">
                <li><a href="javascript:" class="full-screen" onclick="javascript:toggleFullScreen()"><i class="feather icon-maximize fa-2x"></i></a></li>
                
            </ul>
        </div>
       
    </header>

    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->

                    <!-- [ breadcrumb ] end -->
                    <div class="main-body" style="margin-top: -30px;margin-bottom: -30px">
                        <div class="page-wrapper">
                            <!-- [ Main Content ] start -->
                            <div class="row justify-content-center">
                                <!--[ daily sales section ] start-->
                                <div class="col-md-10 col-xl-8 ">
                                    <div class="card daily-sales">
                                
                                <!--schedule test box-->
                                <span class="contact100-form-symbol">
                                    <img src="flaticon.png" alt="SYMBOL-MAIL">
                                </span>
                                <div class="card-block" style="margin-bottom: -15px;margin-top: -17px;">             
                                    <span style="float: right; color:#1de9b6; cursor: pointer; margin-top:10px; margin-right:40px;" id="myBtn" class="mybtn"><i style="font-size:23px;" class="fa fa-info-circle"></i></span>
                                        <div class="head">
                                            <h3 style="text-align: center;
                                                margin:10px 5px 5px 10px;
                                                font-weight: 600;
                                                margin-top: 15px;
                                                letter-spacing: 5px;
                                                margin-bottom: -20px;
                                                padding-left: 60px;
                                                font-size: 20px;
                                                line-height: 1.2;
                                                ">CERTIFICATION TEST</h3>
                                        </div>
                                         <hr>
                                        
                                        <form name="f1" id="f1" method="POST" action="">
                                            
                                            <!--<div style="margin-left: 50px; margin-bottom: 5px;margin-top: 5px; display: flex;">-->
                                            <!--    <label for="validity" style="font-size: 14px;color: #2e2d2d;margin-top: -10px";>Set invitation expiry:</label>&nbsp;&nbsp;-->
                                            <!--    <select class="time1" name="expDate" id="validity" style="margin-top: -10px;margin-bottom: 8px">-->
                                            <!--        <option value="4">4 hours</option>-->
                                            <!--        <option value="8">8 hours</option>-->
                                            <!--        <option value="12">12 hours</option>-->
                                            <!--        <option value="24">24 hours</option>-->
                                            <!--        <option value="48" selected>48 hours</option>-->
                                            <!--    </select>-->
                                            <!--</div>-->
                                               
                                                <div class="flex-container" style="margin-top: -10px">
                                                <div class="grid-item">
                                                    <ul class="nav nav-tabs">
                                                       <?php
                                                       echo $tab_menu; 
                                                       ?>
                                                    </ul>
                                                  <div class="tab-content" style="padding:0px 20px;">
                                                   </br>
                                                   <?php
                                                   echo $tab_content;
                                                   ?>
                                                  </div>
                                                   
                                                </div>
                                                
                                            </div>
                                               
                                               
                                            <br>
                                            <div class="flex-container" style="margin-top: -20px">
                                            <div class="flex-container" style="margin-top: -20px">
                                            <div class="flex-container" style="margin-top: -20px">
                                            <div class="flex-container" style="margin-top: -20px">
                                            <div class="flex-container" style="margin-top: -20px">
                                            <div class="flex-container" style="margin-top: -20px">
                                            <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet">

                                            <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet">

                                            <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&display=swap" rel="stylesheet">


                                            <div class="flex-container" style="margin-top: -20px">
                                            <div class="flex-container" style="margin-top: -20px">
                                            <div class="flex-container" style="margin-top: -20px">
                                            <div class="flex-container" style="margin-top: -20px">
                                            <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;700&display=swap" rel="stylesheet">

                                            <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;700&display=swap" rel="stylesheet">

<div class="flex-container" style="margin-top: -20px">
    <div class="grid-item">
        <label style="font-family: 'Rubik', sans-serif;">
            <i class="fa fa-info-circle icon"></i>&nbsp;&nbsp;&nbsp;Instructions
        </label>
    </div>
    <div class="grid-item">
    <div class="points-container">
            <div class="point">        ★The exam is completely free with unlimited attempts.
            </div>
            <div class="point">★ Our exam matches the format and content of the real Certification Exams.
            </div>
            <div class="point">★ The test is auto-proctored to ensure a fair and secure test environment.

            </div>
            <div class="point">★ Use of external materials or assistance is prohibited.
            </div>
            <div class="point">★ Gain a competitive edge with our unique, comprehensive testing service.
            </div>
            <div class="point">★ Prove your skills with 80% or more and get your free certificate! [<a href="certificatee.PNG">See Sample</a>].
            </div>
        </div>


        
    </div>
</div>
<style>
    
    .point {
       
        color: #333; /* Dark gray color */
        font-style: italic; /* Italic style */
        margin-bottom: 10px; /* Space between rows */
    }
</style>












                                            
                                            <br>

                                            <br>
                                          <?php 

$ques = array();
$ques[0] = $_SESSION['qid1'];
$ques[1] = $_SESSION['qid2'];
$m1=$_SESSION['email'];
$tid=[1298];
                                      
$exp = $_SESSION['exp'] ?? '2039-08-07 12:16:16'; // Example expiration time
$lang = $_SESSION['lang'] ; // Example language
$type = $_SESSION['type'] ; // Example type
 
                                          $data = array(
                                                'm1' => '',
                                                'tid' => $tid,
                                                'cid' => $cid,
                                                'exp' => $exp,
                                                'lang' => $lang,
                                                'type' => $type
                                            );

// Generate URL
$testlink = "https://knockonbrain.com/ct/Custom_Test/start.php?" . http_build_query($data);?>

<script type="text/javascript">
    // Define JavaScript variable with PHP generated URL
    var testLink = "<?php echo $testlink; ?>";
</script>
                                          
                                            <center>
                                                <div class="jbtn" style="width: 120px;">
                                                    <center>
                                                    <button type="submit" class="bitu" name="bitu" onclick="onStartTestButtonClick()">
    <b>Start Test</b>&nbsp;<i class="fa fa-arrow-right"></i>
</button>

                                                    </center>
                                                </div>
                                            </center>
                                        </form>
                                    </div>  
                                <!--schedule test box ends-->
                                
                                
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!--Instructions--->
<!-- The Modal -->
    <div id="myModal" class="modal">
        <!-- Modal content -->
        <div class="modal-content">
            <span class="close1">
                &times;
            </span>
           
            <h2 class="h2cl"><center>Instructions</center></h2>
            <div class="image">

            <ol class="list">
                <li class="licl">You can select maximum upto 5 tests.</li>
                <li class="licl">Invitation will remain valid till the time selected through drop-down, by default it's 48 hours.</li>
                <li class="licl">Each test has 20 question with time limit of 30 minutes.</li>
                <li class="licl">Ask candidates to check promotions/spam folder as well for the test link in case of email invites.</li>
                <b><li class="licl">No monitoring required, as our tool is AI/ML integrated to detect either the candidate has cheated or not & also records the test video which can be viewed in results.</li></b>
            </ol>
            </div>
        </div>
    </div>
<!--End of Instructions-->
    
<script>
// Get the modal
var modal = document.getElementById("myModal");

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close1")[0];

// When the user clicks the button, open the modal
btn.onclick = function() {
  modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>
<script src="../datta-lite/assets/js/vendor-all.min.js"></script>
	<script src="../datta-lite/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="../datta-lite/assets/js/pcoded.min.js"></script>

</body>
 <?php
}

else{
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel=" icon" type="image/jpg" href="../images/favicon-logo1.jpg" />
    <title>Login First</title>
    <style>
    
        body{
            background-color:white;
            color:black;
            background-size: cover;
            background-image: linear-gradient( rgba(230, 234, 240,0.2), rgba(245, 247, 250,0.1) ),url(bg.webp);
            overflow:hidden;
        }
        .main {
            border-radius: 5px;
            background-color: #FFFFFF;
            width:45%;
            height: 210px;
            margin: auto;
            margin-top:7em;
            box-shadow: -2px 8px 20px #2b3856;
        }
    
        .logn {
          padding-top: 30px;
          padding-bottom: 5px;
          color: black;
          font-family: 'Ubuntu', sans-serif;
          font-weight: 500;
          font-size: 35px;
        }

        .jbtn {
     background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
    
    /* border-radius: 5px; */

    height: 50px;
    font-size: 100%;
    font-weight: bold;
    cursor: pointer;
    background-color: #edf6fa;
    /* border: 2px solid #1dc4e9; */
    /*border-radius: 4px;*/
    color: black;
    appearance: none;
    padding: 8px 38px 10px 18px;
    -webkit-appearance: none;
    -moz-appearance: none;
    transition:800ms ease all;

  }


  .jbtn:hover,
  .jbtn:focus {

  color: white;
  transition: all 500ms ease;
  }
       
        
         @media screen and (max-width: 800px){
            .tab-content{
                 height:770px;
            }
            #address{
                height: 240px;
            }
            #address:focus{
                height: 240px;
            }
         }
        
        @media screen and (max-width: 500px)
        {
            
            .fontclock{
                font-size: 10px;
                float: left;
            }
        }
        
  </style>
    <body>
        <div class="main">
            <p class="logn" align="center">Please Login First</p>
            <center><button class="jbtn" align="center" onclick="window.location.href = 'https://knockonbrain.com/register.php';"><b>LOG IN</b>&nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i></button></center>
        </div>
    </body> 
<?php
    }
?>
</html>