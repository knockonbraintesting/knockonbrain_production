
<?php
session_start();
require_once("user/config.php");
 date_default_timezone_set("Asia/Kolkata");
$timestamp = date('Y-m-d H:i:s');
$date1 = new DateTime($timestamp); // Y-m-d
$date1->add(new DateInterval('P30D'));
$rightdate=$date1->format('Y-m-d h:i:s');
$cid=$_SESSION['id'];


 //Register the users
if(isset($_POST['Submit'])){

          $companyname = $_POST['companyname'];
     $address = $_POST['address'];
     
     $mobile = $_POST['mobile'];
        $plan1 = $_POST['plan1'];
           $gst = $_POST['gst'];
            $email = $_POST['email'];
        
     
         $query = "INSERT INTO trial (cid,amount,payment_status,payment_id,date,end_date,plan,companyname,address,mobile,plan1,gst,email)
     VALUES ('0','0','0','0','0','0','0',$companyname','$address','$mobile','$plan1','$gst','$email')";

             if(mysqli_query($db,$query) == true){
                echo '
                        <script type="text/javascript">
                            $(document).ready(function(){
                              swal({
                                position: "top-end",
                                text: "Successfully Entered!",
                                icon:"success",
                                 showConfirmButton:false,
                               showCancelButton: false, 
                               
                            })
                        });

                    </script>';
                    
                
                               
            }else{
                 echo '
                        <script type="text/javascript">
                            $(document).ready(function(){
                              swal({
                                position: "top-end",
                                type: "warning",
                                text: "Registration Failed!",
                                icon:"warning",
                                 showConfirmButton:false,
                               showCancelButton: false, 
                               
                            })
                        });

                    </script>';
            }
                   
              header('location:user/assessment.php');    
           
            
        }
    ?>
    
//<?php
//<!--include_once 'db.php';-->


//<!--if(isset($_POST['Submit']))-->
//<!--{    -->
//<!--     $companyname = $_POST['companyname'];-->
//<!--     $address = $_POST['address'];-->
     
// <!--     $mobile = $_POST['mobile'];-->
// <!--        $plan1 = $_POST['plan1'];-->
// <!--           $gst = $_POST['gst'];-->
// <!--            $email = $_POST['email'];-->
// <!--    /**************************************************************/-->
// <!--    $sql = "INSERT INTO trial (companyname,address,mobile,plan,gst,email) VALUES(:companyname, :address, :mobile, :plan, :gst, :email)";-->
// <!--    $stmt = $pdo->prepare($sql);-->
// <!--    $stmt->execute(['companyname'=>$companyname ,'address'=>$address, 'mobile'=>$mobile, 'plan'=>$plan1, 'gst'=>$gst, 'email'=>$email]);-->
// <!--    /*************************************************************/-->
    
    
    
    
    
    //  $sql = "INSERT INTO trial (companyname,address,mobile,plan,gst,email)
    //  VALUES ('$companyname','$address','$mobile','$plan1','$gst','$email')";
    //  if (mysqli_query($conn, $sql)) {
    //     echo "New record has been added successfully !";
    //  } else {
    //     echo "Error: " . $sql . ":-" . mysqli_error($conn);
    //  }
//<!--     mysqli_close($conn);-->
//<!--}-->
//<!--?>-->