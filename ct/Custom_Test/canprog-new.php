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
<!--<!Doctype html>-->
<!--<html>-->
<!--    <head>-->
<!--       <meta charset="utf-8">-->
<!--    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">-->
<!--    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700,900&display=swap" rel="stylesheet">-->

<!--    <link rel="stylesheet" href="contact-form-16/fonts/icomoon/style.css">-->


    <!-- Bootstrap CSS -->
<!--    <link rel="stylesheet" href="contact-form-16/css/bootstrap.min.css">-->
    
    <!-- Style -->
<!--    <link rel="stylesheet" href="contact-form-16/css/style.css"> -->
    <!--Start of Tawk.to Script-->
<!--<script type="text/javascript">-->
<!--var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();-->
<!--(function(){-->
<!--var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];-->
<!--s1.async=true;-->
<!--s1.src='https://embed.tawk.to/61309803d6e7610a49b3408e/1feit3k4h';-->
<!--s1.charset='UTF-8';-->
<!--s1.setAttribute('crossorigin','*');-->
<!--s0.parentNode.insertBefore(s1,s0);-->
<!--})();-->
<!--</script>-->
<!--End of Tawk.to Script-->
<!--    </head>-->
<!--    <body>-->
<!--    <div class="content">-->
<!--    <div class="container">-->
<!--      <div class="row justify-content-center">-->
<!--        <div class="col-md-10">-->
          

<!--          <div class="row justify-content-center">-->
<!--            <div class="col-md-6">-->
              
<!--              <h3 class="heading mb-4">All the best for your test!</h3>-->
              
<?php
    include ('config.php');
    $sql = "select SNo,email,name,contact_no from temp";
    $result = mysqli_query($con, $sql);
    
    $sql_email = "SELECT email FROM temp";
    $result_email = mysqli_query($con, $sql_email);
    $i = 0;
    
    echo "<table border='1' align='center' height='200px' width='500px'>

    <tr>
    
    <th>SNO</th>
    
    <th>EMAIL</th>
    
    <th>NAME</th>
    
    <th>CONTACT NO.</th>
    
    <th>MCQ TEST 1<th>
    
    </tr>";
    
    while($row_email = mysqli_fetch_assoc($result_email))
    {
        $emails[$i] = $row_email['email'];
        $i++;
    }
    
    $j=0;
    
    while($j < count($emails))
    {
        $sql_mcq = "SELECT quiz_id FROM details WHERE email" ;
        $result_mcq = mysqli_query($con, $sql_mcq);
        
        $k = 0;
    
        while ($row_mcq = mysqli_fetch_assoc($result_mcq)) {
            $mcq_array[$k] = $row_mcq['quiz_id']; // putting latest 4 mcq tests in an array
            $k++;
        }
        
        //traversing the mcq array 
        for ($l = 0; $l < count($mcq_array); $l++) {
            $sql_name = "SELECT category from exam_category WHERE id='$mcq_array[$l]'"; // selecting mcq test name
            $result_name = mysqli_query($con, $sql_name);

            $sql_status = "SELECT status from details WHERE cid='$cid' AND email='$emails[$l]' AND quiz_id='$mcq_array[$l]' ORDER BY date DESC"; // selecting status
            $result_status = mysqli_query($con, $sql_status);

            $sql_score = "SELECT scoreper from results WHERE cid='$cid' AND email='$emails[$l]' AND quiz_id='$mcq_array[$l] ORDER BY result_id'"; // selecting score percentage
            $result_score = mysqli_query($con, $sql_score);

            //fetching mcq test name and putting it in this array
            $row_name = mysqli_fetch_row($result_name);
            $name_array[$l] = $row_name[0];

            //fetching mcq test status and putting it in this array
            $row_status = mysqli_fetch_row($result_status);
            $status_array[$l] = $row_status[0];

            //fetching mcq test score and putting it in this array
            $row_score = mysqli_fetch_row($result_score);
            $score_array[$l] = $row_score[0];
            
            while($row = mysqli_fetch_array($result))
            {
             
            
            echo "<tr>";
            
            echo "<td>" . $row['SNo'] . "</td>";
            
            echo "<td>" . $row['email'] . "</td>";
            
            echo "<td>" . $row['name'] . "</td>";
            
            echo "<td>" . $row['contact_no'] . "</td>";
            
            echo "<td>" . $name_array[$l] . ":" . $score_array[$l] . "</td>";
            
            echo "</tr>";
            
            }
        }
        
        $j++;
        
    }
    
    
    
    //if($result)echo "<h1>HII THERE!!</h1>";
    



   echo "</table>";

    
   
    
   


ob_end_flush();
?>

             


            

 
<!--    </body>-->
<!--</html>-->
