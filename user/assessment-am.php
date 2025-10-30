<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<?php

date_default_timezone_set("Asia/Kolkata");
session_start();
include 'config.php';
// $cid=$_SESSION['ID'];
$email = $_SESSION['user_nicename'];
// echo $cid;
// echo $email;
$con = mysqli_connect("localhost", "root", "", "testing1");
//   session_start();
if (isset($_SESSION['user_nicename'])) {

    include 'data.php';
    
    $cid = $_SESSION['ID'];
    $user = mysqli_query($con1, "Select * from users where ID=$cid");
    $user_date = mysqli_fetch_array($user);
    $user_exp = $user_date['exp_date'];
   // $user_exp = $user_date['exp_date'];
    $user_reg=$user_date['user_registered'];
    $current="2022-04-02";
    $user_type = $user_date['type'];
    $timestamp = date('Y-m-d H:i:s');
    //when form is submit 
    //check whether elements are empty or not ,if not empty proceed further
    if (isset($_POST['submit'])) {

        if ($user_exp > $timestamp) { //check whether trial period valid or not

            $tid = $_POST['checkboxName'];
            $lang = $_POST['language'];
            $type = $_POST['psycho'];
            $customExpDate = $_POST['expDate'];

            if (empty($_POST['address'])) {
                echo '<script language="javascript">';
                echo 'alert("Please enter email")';
                echo '</script>';
            } else if ($tid == NULL && $lang == "" && $type == "") {
                echo '<script language="javascript">';
                echo 'alert("Please select atleast 1 test")';
                echo '</script>';
            }
            //   else if((count($tid)==0 && $type=="")||(count($tid)==0 && $lang=="")){
            //     //   echo '<script language="javascript">';
            //     // echo 'alert("Please select atleast 1 test")';
            //     // echo '</script>';
            //   }
            else if (count($tid) > 4) {
                echo '<script language="javascript">';
                echo 'alert("Please select maximum 4 MCQ tests")';
                echo '</script>';
            } else {
                $address = $_POST['address'];
                //$cid=$_SESSION['ID'];
                $current_username = $_SESSION['user_nicename'];
                $exp = Date('Y-m-d H:i:s', strtotime("+$customExpDate hours"));
                $email = preg_split("/[\s,]+/", $address);

                $to = implode(",", $email);
                
                foreach($email as $e){
                    
                   
                    
                    
                    $sql = "INSERT INTO test(cid, email, date, exp_date, mcq_1, mcq_2, mcq_3, mcq_4, lang, psycho) VALUES(:cid, :e, :timestamp, :exp, :tid1, :tid2, :tid3, :tid4, :lang, :type)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(['cid'=>$cid, 'e'=>$e, 'timestamp'=>$timestamp, 'exp'=>$exp, 'tid1'=>$tid[0], 'tid2'=>$tid[1], 'tid3'=>$tid[2], 'tid4'=>$tid[3], 'lang'=>$lang, 'type'=>$type]);
                }
                
                $data = array('tid'=>$tid,'lang'=>$lang,'type'=>$type,'date'=>$timestamp);
                $build=http_build_query($data);
                header("Location:ainvitation-am.php?$build");
                
                // $sql_id = "SELECT invitation_id FROM test WHERE cid='$cid' ORDER BY date DESC LIMIT 1";
                // $result_id = mysqli_query($con1, $sql_id);
                // $row_code = mysqli_fetch_row($result_id);
                // $invitation_id = $row[0];
                // $xyz = $invitation_id;
                // // $data = $invitation_id;
                // // $build=http_build_query($data);
                // header("Location:ainvitation-am-new.php?invitation_id=".$xyz);
                // // echo "invitation id - $xyz";
            }
        } else {
            if ($user_type == 'trial' || $user_type == 'add-on1') {
?>
                <script>
                    //alert message for trial end and subscription button
                    window.addEventListener('load', function() {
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
                                } else {
                                    console.log('no');
                                }
                            });
                    });
                </script>
            <?php
            } else {
            ?>
                <script>
                    //alert message for trial end and subscription button
                    window.addEventListener('load', function() {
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
                                } else {
                                    console.log('no');
                                }
                            });
                    });
                </script>
            <?php
            }
        }
    }

    if (isset($_POST['bitu'])) {
        
          if($user_exp>$timestamp){//check whether trial period valid or not
             $tid=$_POST['checkboxName'];
             $lang=$_POST['language'];
             $type=$_POST['psycho'];
             $customExpDate = $_POST['expDate'];
             
              
             
            if($tid==NULL && $lang=="" && $type==""){
            echo '<script language="javascript">';
            echo 'alert("Please select atleast 1 test")';
            echo '</script>';
          }
       
          else if(count($tid)>4 ){
            echo '<script language="javascript">';
            echo 'alert("Please select maximum 4 MCQ tests")';
            echo '</script>';
          }
          else{
            //  $data = array('tid'=>$tid,'lang'=>$lang,'type'=>$type);
            // $build=http_build_query($data);
             
            // header("Location:copyurla.php?$build"); 
            $address = $_POST['address'];
            //  $cid=$_SESSION['ID'];
            $current_username=$_SESSION['user_nicename'];
            $exp=Date('Y-m-d H:i:s', strtotime("+$customExpDate hours"));
            
            
            
             //  INSERTING ROW IN TEST TABLE
                 $sql_i = "INSERT INTO test(cid, email, date, exp_date, mcq_1, mcq_2, mcq_3, mcq_4, lang, psycho) VALUES(:cid, :e, :timestamp, :exp, :tid1, :tid2, :tid3, :tid4, :lang, :type)";
                $stmt = $pdo->prepare($sql_i);
                $stmt->execute(['cid'=>$cid, 'e'=>'null', 'timestamp'=>$timestamp, 'exp'=>$exp, 'tid1'=>$tid[0], 'tid2'=>$tid[1], 'tid3'=>$tid[2], 'tid4'=>$tid[3], 'lang'=>$lang, 'type'=>$type]);
                
               $query="Select invitation_id from `test` where cid='$cid' order by date DESC limit 1";
          
                    $stmt = $pdo->prepare($query);
                    $stmt->execute();
                    $arr = $stmt->fetch();
               
                   $invitation_id=$arr['invitation_id'];
            
              //  header("Location:copyurla-tk.php?$build");
            $data = array('exp'=>$exp,'expDate'=>$customExpDate,'invitation_id'=>$invitation_id,'tid'=>$tid,'lang'=>$lang,'type'=>$type);
            $build=http_build_query($data);
            header("Location:copyurla-tk.php?$build");            

        // if ($user_exp > $timestamp) { //check whether trial period valid or not
        //     $tid = $_POST['checkboxName'];
        //     $lang = $_POST['language'];
        //     $type = $_POST['psycho'];
        //     $customExpDate = $_POST['expDate'];

        //     if ($tid == NULL && $lang == "" && $type == "") {
        //         echo '<script language="javascript">';
        //         echo 'alert("Please select atleast 1 test")';
        //         echo '</script>';
        //     }
        //     //   else if((count($tid)==0 && $type=='')||(count($tid)==0 && $lang=='')){
        //     //     //   echo '<script language="javascript">';
        //     //     // echo 'alert("Please select atleast 1 test")';
        //     //     // echo '</script>';
        //     //   } 
        //     else if (count($tid) > 4) {
        //         echo '<script language="javascript">';
        //         echo 'alert("Please select at max 4 MCQ tests")';
        //         echo '</script>';
        //     } else {
                
        //      $address = $_POST['address'];
        //     $current_username=$_SESSION['user_nicename'];
        //     $exp=Date('Y-m-d H:i:s', strtotime("+$customExpDate hours"));
            
                
        //           //  INSERTING ROW IN TEST TABLE
        //          $sql_i = "INSERT INTO test(cid, email, date, exp_date, mcq_1, mcq_2, mcq_3, mcq_4, lang, psycho) VALUES(:cid, :e, :timestamp, :exp, :tid1, :tid2, :tid3, :tid4, :lang, :type)";
        //         $stmt = $pdo->prepare($sql_i);
        //         $stmt->execute(['cid'=>$cid, 'e'=>NULL, 'timestamp'=>$timestamp, 'exp'=>$exp, 'tid1'=>$tid[0], 'tid2'=>$tid[1], 'tid3'=>$tid[2], 'tid4'=>$tid[3], 'lang'=>$lang, 'type'=>$type]);
        //         // $sql = "INSERT INTO test(cid, email, date, exp_date, mcq_1, mcq_2, mcq_3, mcq_4, lang, psycho) VALUES(:cid, :e, :timestamp, :exp, :tid1, :tid2, :tid3, :tid4, :lang, :type)";
        //         //     $stmt = $pdo->prepare($sql);
        //         //     $stmt->execute(['cid'=>$cid, 'e'=>NULL, 'timestamp'=>$timestamp, 'exp'=>$exp, 'tid1'=>$tid[0], 'tid2'=>$tid[1], 'tid3'=>$tid[2], 'tid4'=>$tid[3], 'lang'=>$lang, 'type'=>$type]);
                
        //           $query="Select invitation_id from `test` where cid='$cid' order by date DESC limit 1";
          
        //             $stmt = $pdo->prepare($query);
        //             $stmt->execute();
        //             $arr = $stmt->fetch();
               
        //           $invitation_id=$arr['invitation_id'];
                
        //         $data = array('exp'=>$exp,'expDate'=>$customExpDate,'invitation_id'=>$invitation_id,'tid'=>$tid,'lang'=>$lang,'type'=>$type);
        //         $build=http_build_query($data);
        //         header("Location:copyurla-tk.php?$build");
            }
        } 
        else {
            if ($user_type == 'trial' || $user_type == 'add-on1') {
            ?>
                <script>
                    //alert message for trial end and subscription button
                    window.addEventListener('load', function() {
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
                                } else {
                                    console.log('no');
                                }
                            });
                    });
                </script>
            <?php
            } else {
            ?>
                <script>
                    //alert message for trial end and subscription button
                    window.addEventListener('load', function() {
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
                                } else {
                                    console.log('no');
                                }
                            });
                    });
                </script>
    <?php
            }
        }
    }

    $tab_query = "SELECT * FROM `tab-menu` ORDER BY tabid";
    $qquery = "SELECT * from exam_category ";
    $tab_result = mysqli_query($db, $tab_query);
    $qqresult = mysqli_query($db, $qquery);
    $tab_menu = '';
    $tab_content = '';
    $i = 0;
    // $cid=141;
    while ($row = mysqli_fetch_array($tab_result)) {
        if ($i == 0) {
            $tab_menu .= '
  <li class="active"><a href="#' . $row["tabid"] . '" data-toggle="tab">' . $row["Tab_name"] . '</a></li>
  ';

            $tab_content .= '
   <div id="' . $row["tabid"] . '" class="tab-pane fade in active">
  ';
        } else {
            $tab_menu .= '
   <li><a href="#' . $row["tabid"] . '" data-toggle="tab">' . $row["Tab_name"] . '</a></li>
  ';
            $tab_content .= '
   <div id="' . $row["tabid"] . '" class="tab-pane fade">
  ';
        }
        if ($row["tabid"] == 0) {
            $main = "SELECT * from main_category";
            $main_query = mysqli_query($db, $main);

            while ($main_row = mysqli_fetch_array($main_query)) {
                $mid = $main_row['mid'];
                $tab_content .= '
 <div>
    <label style="color:#337ab7; white-space: pre; margin-right: 55%;">
     ' . $main_row["mname"] . '</label> 
  </div>';
                $product_query = "SELECT * FROM exam_category WHERE main_category='" . $mid . "' and ( cid is NULL) ORDER BY category";
                $product_result = mysqli_query($db, $product_query);
                while ($sub_row = mysqli_fetch_array($product_result)) {
                    /*$tab_content .= '
  <div class="col-md-4" style="margin-bottom:5px;">
    <label>
     <input type="checkbox"  name="checkboxName[]" value='.$sub_row["id"].'> '.$sub_row["category"].'</label>
  </div>
  ';*/
                    if ($sub_row["company"] != NULL) {
                        $tab_content .= '
  
    <label class="col-md-5" style="margin-right:10px; margin-bottom: 5px;">
      <input type="checkbox"  name="checkboxName[]" value=' . $sub_row["id"] . '> ' . $sub_row["category"] . '-<span style="color:#1836af">' . $sub_row["company"] . '</span>
    </label>';
                    } else {
                        $tab_content .= '
  
   <label class="col-md-4" style="margin-left:-5px; padding-left:10px; margin-bottom: 5px;">
      <input type="checkbox"  name="checkboxName[]" value=' . $sub_row["id"] . '> ' . $sub_row["category"] . '
    </label>';
                    }
                }
            }
        } else if ($row["tabid"] == 1) {
            $tab_content .= '
   <div class="col-md-11" style="margin-bottom:15px;">
      <div class="col-md-4" style="margin-bottom:5px;"><label><input type="radio" name="language" value="C"> &nbspC </label></div>
      <div class="col-md-4" style="margin-bottom:5px;"> <label><input type="radio" name="language" value="Cpp" > &nbspC++ </label></div>
      <div class="col-md-4" style="margin-bottom:5px;"> <label><input type="radio" name="language" value="CSharp"> &nbspC# </label></div>
      <div class="col-md-4" style="margin-bottom:5px;"> <label><input type="radio" name="language" value="Java"> &nbspJava </label></div>
      <div class="col-md-4" style="margin-bottom:5px;"> <label><input type="radio" name="language" value="JavaScript"> &nbspJavaScript </label></div>
      <div class="col-md-4" style="margin-bottom:5px;"> <label><input type="radio" name="language" value="PHP"> &nbspPHP </label></div>
      <div class="col-md-4" style="margin-bottom:5px;"> <label><input type="radio" name="language" value="Python"> &nbspPython </label></div>
      <div class="col-md-4" style="margin-bottom:5px;"> <label><input type="radio" name="language" value="Ruby"> &nbspRuby </label></div>
  </div>
  ';
        } else if ($row["tabid"] == 2) {
            $tab_content .= '
  <div class="col-md-11" style="margin-bottom:15px;">
      <label><input type="radio" name="psycho" value="MBTI"> Personality Assessment&nbsp</label>
      
  </div>
  ';
        } else {
            $main = "SELECT * from main_category";
            $main_query = mysqli_query($db, $main);
            $count = 0;

            while ($main_row = mysqli_fetch_array($main_query)) {
                $product_query = "SELECT * FROM exam_category WHERE cid='" . $cid . "' ORDER BY category ";
                $product_result = mysqli_query($db, $product_query);
                $count = $count + 1;
            }

            if (mysqli_num_rows($product_result) == 0) {

                $tab_content .= '
  
      <div class="col-md-11" style="margin-bottom:15px; margin-top:90px; margin-left:190px;">
      <button style="font-size:15px";"font-style:Sans-serif"; class="createtest1"><a class="test" href="https://knockonbrain.com/custom/createtest.php" alt="sample Link"> Create Custom Test</a></button>
    
        ';
            } else {
                while ($sub_row = mysqli_fetch_array($product_result)) {
                    $tab_content .= '
       <label class="col-md-5" style="margin-right:10px; margin-bottom:5px;margin-top:20px; ">
  
    
      <input type="checkbox"  name="checkboxName[]" value=' . $sub_row["id"] . '> ' . $sub_row["category"] . '
    </label>
    
    ';
                }
                $tab_content .= '
 <div class="col-md-6" style="padding-bottom:20px; margin-top:90px; margin-left:180px;">
    
    <button style="font-size:15px" class="createtest"><a class="test" href="https://knockonbrain.com/custom/createtest.php" alt="sample Link"> Create More Tests</a></button>
 
 ';
            }
        }

        $tab_content .= '<div style="clear:both"></div></div>';
        $i++;
    }
    // include "../client12/jheader.php";
    ?>
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/61309803d6e7610a49b3408e/1feit3k4h';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!DOCTYPE HTML>
    <html>

    <head>
        <!-- Google Tag Manager -->
        <script>
            (function(w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    'gtm.start': new Date().getTime(),
                    event: 'gtm.js'
                });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-M2DF9WK');
        </script>
        <!-- End Google Tag Manager -->
        <title>Schedule Test</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="description" content="Free Datta Able Admin Template come up with latest Bootstrap 4 framework with basic components, form elements and lots of pre-made layout options" />
        <meta name="keywords" content="admin templates, bootstrap admin templates, bootstrap 4, dashboard, dashboard templets, sass admin templets, html admin templates, responsive, bootstrap admin templates free download,premium bootstrap admin templates, datta able, datta able bootstrap admin template, free admin theme, free dashboard template" />
        <meta name="author" content="CodedThemes" />

        <!-- Favicon icon -->
        <!--<link rel="icon" href="../datta-lite/assets/images/favicon.ico" type="image/x-icon">-->
        <link rel=" icon" type="image/png" href="../images/favicon-logo1.png" />
        <!-- fontawesome icon -->
        <link rel="stylesheet" href="../datta-lite/assets/fonts/fontawesome/css/fontawesome-all.min.css">
        <!-- animation css -->
        <link rel="stylesheet" href="../datta-lite/assets/plugins/animation/css/animate.min.css">
        <!-- vendor css -->
        <link rel="stylesheet" href="../datta-lite/assets/css/style.css">

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
        <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />-->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <!--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>


        <link rel="shortcut icon" href="assets/images/favicon.ico" />
        <link rel=" icon" type="image/jpg" href="../images/fevicon.jpg" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css">

        <script src="https://kit.fontawesome.com/80d99e7a2a.js" crossorigin="anonymous"></script>


        <style>
            /*.fixed-button {*/
            /*	position: fixed;*/
            /*	bottom: -50px;*/
            /*	right: 30px;*/
            /*	opacity: 0;*/
            /*	z-index: 9;*/
            /*	-webkit-transition: all 0.5s ease;*/
            /*	transition: all 0.5s ease;*/
            /*	-webkit-animation: pulse 2s infinite;*/
            /*	animation: pulse 2s infinite;*/
            /*	border-radius: 0.25rem;*/
            /*	display:none;*/
            /*}*/
            html {
                font-size: revert;
            }

            body {
                font-family: "Open Sans", sans-serif !important;
                background-color: white;
                color: black;
                /*background-color: #f1f1f1;*/
                background-position: center;
                background-size: cover;
                background-image: linear-gradient(rgba(230, 234, 240, 0.2), rgba(245, 247, 250, 0.1)), url(bg.webp);
                overflow-x: hidden;
                overflow-y: hidden;

            }

            @media screen and (max-width: 768px) {
                .main {
                    margin-top: 12rem;
                    width: revert;
                    height: 190px;
                }

                .tab-content {
                    height: 370px;
                }

                body {
                    overflow-y: auto;
                }
            }

            .bitu {
                background: none !important;
                border: none;
                padding: 0 !important;
                /*optional*/
                font-family: arial, sans-serif;
                /*input has OS specific font-family*/
                color: #069;
                /*text-decoration: underline; */
                cursor: pointer;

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
                display: none;
                /* Hidden by default */
                position: fixed;
                /* Stay in place */
                z-index: 1;
                /* Sit on top */
                padding-top: 170px;
                /* Location of the box */
                left: 0;
                top: 0;
                width: 100%;
                /* Full width */
                height: 100%;
                /* Full height */
                background-color: rgb(0, 0, 0);
                /* Fallback color */
                background-color: rgba(0, 0, 0, 0.4);
                /* Black w/ opacity */
            }

            /* Modal Content */
            .modal-content {
                line-height: 1.5rem;
                background-color: white;
                margin: auto;
                padding: 10px;
                border: 1px solid #888;
                width: 45%;
                border-radius: 5px;
                box-shadow: 0px 11px 35px 2px #2B3856;
            }

            .h2cl {
                font-size: 20px;
                margin-top: 10px;
            }

            .time1 {
                background-color: #fff;
                /*border: 2px solid #1de9b6;*/
                border: 2px solid #67B2E0;
                border-radius: 7px;
                /*border-radius: 4px solid ;*/
                color: #04366e;
            }

            .close1 {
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
            .card {
                box-shadow: -2px 8px 20px #2b3856;
                border-radius: 5px !important;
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

            .info {
                float: right;
                background-color: #103F6E;
                color: white;
                width: 350px;
                padding: 20px 0px 200px 0px;
            }

            .info h4 {
                text-align: center;
                font-size: 20px;
                margin-bottom: 33px;
            }

            .info .icon {
                margin-bottom: 15px;
                padding-left: 35px;
            }

            .info .icon i {
                font-size: 25px;
                margin-right: 15px;
            }

            .rtest {
                float: right;
                font-size: 15px;
            }

            .grid-item {
                padding: 0 50px;
                font-weight: 800;
            }

            /*.text*/
            /*{  */
            /*    color: grey;*/
            /*    border:none;*/
            /*    border-bottom: 1px solid #555;*/
            /*    padding: 10px 10px;*/
            /*margin: 5px 10px 15px 0px;*/
            /*margin-left:185px;*/
            /*    margin-top:0px;*/
            /*    width: 100%;    */
            /*    font-size:13px;*/
            /*height:100px;*/
            /*    font-weight:100px;*/

            /*}*/

            #address {
                border: 1px solid #e7e7e7;
                border-radius: 0px !important;
                padding: 10px 10px;
                /* border:none;
        border-bottom: 1px solid #555;
        padding: 10px 10px;
        margin: 5px 10px 15px 0px;
        margin-left:185px;*/
                margin-top: 10px;
                width: 100%;
                font-size: 12px;
                height: 142px;
                font-weight: normal;
                font-style: oblique;
                resize: none;
                overflow: auto;
            }

            #address:focus {
                box-shadow: 0 5px 25px #035753;
                outline: none;
                height: 142px;
            }

            label {
                margin-bottom: revert;
            }

            a {
                text-decoration: none;
            }

            a:hover {
                color: black;
                text-decoration: none;
                cursor: pointer;
            }

            .test {
                color: black;
            }

            .test:hover,
            .test:focus {
                color: white;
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
                transition: 800ms ease all;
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
                transition: 800ms ease all;
                /*transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;*/
            }


            .createtest:hover,
            .createtest:focus {
                /*background:#fff;*/
                /* color:#135878;
  background: linear-gradient(-135deg, #fff 0%, #1de9b6 100%);*/
                /*border-radius:50%!important;*/
                color: white;
                transition: all 500ms ease;
            }

            /* .jbtn {
     background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
    border-radius: 5px;*/
            /*border-radius:0px!important;*/
            /*margin-left:216px;*/
            /*height: 50px;
    font-size: 100%;
    font-weight: bold;
    cursor: pointer;
    background-color: #edf6fa;
    border: 2px solid #1dc4e9;*/
            /*border-radius: 4px;*/
            /*color: black;
    appearance: none;
    padding: 8px 38px 10px 18px;
    -webkit-appearance: none;
    -moz-appearance: none;
    transition:800ms ease all;*/
            /*transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;*/
            /* }*/


            /* .jbtn:hover,
  .jbtn:focus {
    /*background:#fff;*/
            /* color:#135878;
  background: linear-gradient(-135deg, #fff 0%, #1de9b6 100%);*/
            /*border-radius:50%!important;*/
            /*color: white;
  transition: all 500ms ease;
  }*/


            .jbtn {
                background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
                color: #fff;
                border: none;
                position: relative;
                height: 45px;
                margin-bottom: -20px;
                margin-top: -20px;
                font-size: 1em;
                padding: 0.1em 1em;
                cursor: pointer;
                transition: 800ms ease all;
                outline: none;
            }

            .jbtn:hover {
                background: #fff;
                color: #1dc4e9;
            }

            .jbtn:before,
            .jbtn:after {
                content: '';
                position: absolute;
                top: 0;
                right: 0;
                height: 2px;
                width: 0;
                background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
                transition: 400ms ease all;
            }

            .jbtn:after {
                right: inherit;
                top: inherit;
                left: 0;
                bottom: 0;
            }

            .jbtn:hover:before,
            .jbtn:hover:after {
                width: 100%;
                transition: 800ms ease all;
            }



            @media screen and (max-width: 792px) {
                .modal-content {
                    margin-top: 20px;
                    width: 90%;
                }

            }

            @media screen and (max-width: 995px) {
                .card {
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

            .pcoded-navbar.mob-open~.pcoded-header:before,
            .pcoded-navbar.mob-open~.pcoded-main-container:before,
            .pcoded-navbar.navbar-collapsed:hover~.pcoded-header:before,
            .pcoded-navbar.navbar-collapsed:hover~.pcoded-main-container:before {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0) !important;
                z-index: 1;
            }

            .pcoded-navbar .pcoded-inner-navbar li.active>a,
            .pcoded-navbar .pcoded-inner-navbar li:focus>a,
            .pcoded-navbar .pcoded-inner-navbar li:hover>a {
                color: #1dc4e9;
            }

            .nav>li>a:focus,
            .nav>li>a:hover {
                text-decoration: none;
                background-color: revert;
            }

            .tab-content {
                margin-bottom: 15px;
                overflow-y: auto;
                height: 250px;
                width: 100%;
            }
        </style>
    </head>

    <body>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M2DF9WK" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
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
                            <label>Schedule Test</label>
                        </li>
                        <!--<li data-username="dashboard Default Ecommerce CRM Analytics Crypto Project" class="nav-item">-->
                        <!--    <a href="https://knockonbrain.com/user/mcq.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-list"></i></span><span class="pcoded-mtext">MCQs Test</span></a>-->
                        <!-- </li>-->
                        <!-- <li data-username="dashboard Default Ecommerce CRM Analytics Crypto Project" class="nav-item">-->
                        <!--    <a href="https://knockonbrain.com/user/coding.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-edit"></i></span><span class="pcoded-mtext">Coding Test</span></a>-->
                        <!-- </li>-->

                        <!-- <li data-username="dashboard Default Ecommerce CRM Analytics Crypto Project" class="nav-item">-->
                        <!--    <a href="https://knockonbrain.com/user/intelmetric.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-edit"></i></span><span class="pcoded-mtext">Psychometric Test</span></a>-->
                        <!-- </li>-->
                        <li data-username="dashboard Default Ecommerce CRM Analytics Crypto Project" class="nav-item">
                            <a href="https://knockonbrain.com/user/assessment.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-edit"></i></span><span class="pcoded-mtext">Assessment</span></a>
                        </li>
                        <li data-username="dashboard Default Ecommerce CRM Analytics Crypto Project" class="nav-item">
                            <a href="https://knockonbrain.com/user/canprogress.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-edit"></i></span><span class="pcoded-mtext">Candidate Progress</span></a>
                        </li>

                        <li class="nav-item pcoded-menu-caption">
                            <label>Customize</label>
                        </li>
                        <li data-username="form elements advance componant validation masking wizard picker select" class="nav-item">
                            <a href="../custom/createtest.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Custom Test</span></span></a>
                        </li>

                        <li class="nav-item pcoded-menu-caption">
                            <label>Results</label>
                        </li>

                        <li data-username="Charts Morris" class="nav-item"><a href="../user/mcqresult.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">View MCQ Results</span></a></li>
                        <li data-username="Charts Morris" class="nav-item"><a href="../user/codingresult.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">View Coding Results</span></a></li>
                        <li data-username="Charts Morris" class="nav-item"><a href="../user/imresult.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">View Psychometric Results</span></a></li>
                        <li class="nav-item pcoded-menu-caption">
                            <label>Report</label>
                        </li>

                        <li data-username="Charts Morris" class="nav-item"><a href="../user/canreport.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">View Report</span></a></li>
                        <!--<li data-username="Charts Morris" class="nav-item"><a href="../user/details.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">Invitation Status</span></a></li>-->


                        <!--<li data-username="form elements advance componant validation masking wizard picker select" class="nav-item">-->
                        <!--    <a href="../CLient/newtest.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Generate MCQ Test Link</span></span></a>-->
                        <!--</li>-->
                        <li class="nav-item pcoded-menu-caption">
                            <label>Personalization</label>
                        </li>
                        <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/profile.php" class="nav-link "><span class="pcoded-micon"><i class="fa fa-user"></i></span><span class="pcoded-mtext">Profile</span></a></li>
                        <!--                    <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/subscription.php" class="nav-link "><span class="pcoded-micon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bell-fill" viewBox="0 0 16 16">-->
                        <!--  <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zm.995-14.901a1 1 0 1 0-1.99 0A5.002 5.002 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901z"/>-->
                        <!--</svg></span><span class="pcoded-mtext">Subscription</span></a></li>-->
                        <!-- <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/subscription.php" class="nav-link "><span class="pcoded-micon"><i class='fas fa-dollar-sign'></i></span><span class="pcoded-mtext">Plan & Pricing</span></a></li> -->
                        <li class="nav-item pcoded-menu-caption">
                            <label>Exit</label>
                        </li>
                        <li data-username="Charts Morris" class="nav-item">
                            <a href="https://knockonbrain.com/user/logout.php" class="nav-link "><span class="pcoded-micon"><i class="feather icon-log-out"></i></span><span class="pcoded-mtext">Log Out</span></a>
                        </li>
                        <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/instructions.php" class="nav-link "><span class="pcoded-micon"><i class="fas fa-info-circle"></i></span><span class="pcoded-mtext">Help ?</span></a></li>
                </div>
            </div>
        </nav>
        <!-- [ navigation menu ] end -->

        <!-- [ Header ] start -->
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
        <!--<script>-->
        <!--myFunction(){-->
        <!--    document.getElementByClassName("tab-content").style.height = 1000px;-->
        <!--}-->
        <!--</script>-->

        <!-- [ Header ] end -->

        <!-- [ Main Content ] start -->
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
                                                ">SCHEDULE TEST</h3>
                                                </div>
                                                <hr>

                                                <form name="f1" id="f1" method="POST" action="">

                                                    <div style="margin-left: 50px; margin-bottom: 5px;margin-top: 5px; display: flex;">
                                                        <label for="validity" style="font-size: 14px;color: #2e2d2d;margin-top: -10px" ;>Set invitation expiry:</label>&nbsp;&nbsp;
                                                        <select class="time1" name="expDate" id="validity" style="margin-top: -10px;margin-bottom: 8px">
                                                            <option value="4">4 hours</option>
                                                            <option value="8">8 hours</option>
                                                            <option value="12">12 hours</option>
                                                            <option value="24">24 hours</option>
                                                            <option value="48" selected>48 hours</option>
                                                        </select>
                                                    </div>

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
                                                        <div class="grid-item">
                                                            <label>
                                                                <i class="fa fa-envelope icon"></i>&nbsp;&nbsp;&nbsp;Applicant E-mail ID
                                                            </label>
                                                            <label class="fontclock" style="float:right;">

                                                                <i class="far fa-edit fa-xl" style="margin-top:7px;font-size: 12px;font-weight: normal;"></i>&nbsp;&nbsp;20 questions &nbsp;<i class="fa fa-clock-o fa-xl" style="margin-top:7px;font-size: 12px;font-weight: normal;"></i>&nbsp;&nbsp;30 mins&nbsp;&nbsp;
                                                            </label>
                                                        </div>
                                                        <div class="grid-item"><textarea type="text" class="text txtarea1" id='address' name='address' placeholder='You can invite upto 40 applicants at a time &#10 example:  &#10 anil@gmail.com, vashist@yahoo.com, neelam@knockonbrain.com &#10 Or &#10 anil@gmail.com  &#10 vashist@yahoo.com  &#10 neelam@knockonbrain.com'></textarea>
                                                        </div>

                                                    </div>

                                                    <br>
                                                    <center>


                                                        <div class="grid-item">
                                                            <p>Generate Public Link <button class="bitu" name="bitu" type="submit">Click Here!</button></p>
                                                        </div>
                                                    </center>
                                                    <br>

                                                    <center>
                                                        <div class="btnn">
                                                            <center>
                                                                <button type="submit" class="jbtn" name="submit" id="submit"><b>Send Invite</b>&nbsp;<i class="fa fa-arrow-right"></i></button>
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

                <h2 class="h2cl">
                    <center>Instructions</center>
                </h2>
                <div class="image">

                    <ol class="list">
                        <li class="licl">You can select maximum upto 5 tests.</li>
                        <li class="licl">Invitation will remain valid till the time selected through drop-down, by default it's 48 hours.</li>
                        <li class="licl">Each test has 20 question with time limit of 30 minutes.</li>
                        <li class="licl">Ask candidates to check promotions/spam folder as well for the test link in case of email invites.</li>
                        <b>
                            <li class="licl">No monitoring required, as our tool is AI/ML integrated to detect either the candidate has cheated or not & also records the test video which can be viewed in results.</li>
                        </b>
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
} else {
?>

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel=" icon" type="image/jpg" href="../images/favicon-logo1.jpg" />
        <title>Login First</title>
        <style>
            body {
                background-color: white;
                color: black;
                background-size: cover;
                background-image: linear-gradient(rgba(230, 234, 240, 0.2), rgba(245, 247, 250, 0.1)), url(bg.webp);
                overflow: hidden;
            }

            .main {
                border-radius: 5px;
                background-color: #FFFFFF;
                width: 45%;
                height: 210px;
                margin: auto;
                margin-top: 7em;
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

            /*.jbtn{
          background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
          color:#fff;
          border:none;
          position:relative;
          height:45px;
          font-size:1.4em;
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
        }*/
            .jbtn {
                background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);

                border-radius: 5px;
                /*border-radius:0px!important;*/
                /*margin-left:216px;*/
                height: 50px;
                font-size: 100%;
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
                transition: 800ms ease all;
                /*transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;*/
            }




            .jbtn:hover,
            .jbtn:focus {
                /*background:#fff;*/
                /* color:#135878;
  background: linear-gradient(-135deg, #fff 0%, #1de9b6 100%);*/
                /*border-radius:50%!important;*/
                color: white;
                transition: all 500ms ease;
            }


            @media screen and (max-width: 800px) {
                .tab-content {
                    height: 770px;
                }

                #address {
                    height: 240px;
                }

                #address:focus {
                    height: 240px;
                }
            }

            @media screen and (max-width: 500px) {

                .fontclock {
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