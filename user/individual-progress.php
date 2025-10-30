<?php
    include "../custom/jheader.php";
    session_start();
    $cid = $_SESSION['ID'];
    include 'data.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    
    <meta charset="utf-8">
    <meta name="viewport">
    <title>Recruiter Details</title>
</head>
<style>
#rec h2{
    font-family: 'Varela Round', sans-serif
        font-size:2rem;
        font-weight:bolder;
        color: #333232;
        text-align:center;
        margin-top:4px;
        margin-bottom: 30px;
        margin-left:14%;
    }
    @media (max-width: 600px){
        #rec h2{
            margin-top: 10px !important;
            margin-left: 0%;
        }
        .mycss
        {
         
          
        }
    </style>
 <div id="rec">
   <b><h2>Candidate  Logs</b></h2>
   <br><br>
   <div style="margin-left: 500px;">
   <?php
        $email = $_GET['email'];
        
        $sql_can_name = "SELECT can_name FROM `results` WHERE cid='$cid' AND Email='$email'"; // selecting candidate's name
        $result_can_name = mysqli_query($con1, $sql_can_name);
        $row_can_name = mysqli_fetch_row($result_can_name);
        $can_name = $row_can_name[0];
        echo "<p style='position:relative; left:-160px; top:72px;margin-top:-70px;'><b>Candidate Name:</b> $can_name</p><br>";
        
        $canID = mysqli_query($con1,"SELECT * FROM `CL_CANS` WHERE Email='$email'");
        $data = mysqli_fetch_array(	$canID);
        $can=$data['canid'];
        echo "<b><p style='position:relative;left:700px;top:17px;'>Candidate ID:</b> ";
		    if ($canid < 9)
                echo "CAN014434000"."$can";
             else if ($cid < 99)
                echo "CAN01443400"."$can";
            else if ($cid < 999)
                echo "CAN0144340"."$can";
            else if ($cid < 9999)
                echo "CAN014434"."$can";
            else
                echo "CAN014434"."$can";
            
    ?>
    </div>
</div>

<body>
   
   

    
    <table class="table table-striped" id="table" style="margin-left:330px;width:75%;">

    <thead >
        <tr>
            <th>S.No.</th>
            <th>Date of Invitation</th>
            <th>Test Name</th>
            <th>Score</th>
            <th>Date of Submission</th>
            <th>Status</th>
            <!--<th>Action</th>-->
        </tr>
    </thead>
   

    <tbody>
    
        <?php
        
            $email = $_GET['email'];
            
            $sql_can_name = "SELECT can_name from results WHERE cid='$cid' AND email='$email'"; // selecting candidate's name
            $result_can_name = mysqli_query($con1, $sql_can_name);
            $row_can_name = mysqli_fetch_row($result_can_name);
            $can_name_array[$j] = $row_can_name[0];
            
            $canID = mysqli_query($con1,"SELECT * FROM `CL_CANS` WHERE Email='$email'");
            $data = mysqli_fetch_array(	$canID);
            $can=$data['canid'];
            //echo $can;
			    if ($canid < 9)
                    echo "CAN014434000"."$can";
                 else if ($cid < 99)
                    echo "CAN01443400"."$can";
                else if ($cid < 999)
                    echo "CAN0144340"."$can";
                else if ($cid < 9999)
                    echo "CAN014434"."$can";
                else
                    echo "CAN014434"."$can";
            
            $sql = "SELECT DISTINCT(quiz_id) FROM details WHERE cid='$cid' AND email='$email' ORDER BY date DESC";
            $result = mysqli_query($con1, $sql);
            $i = 0;
            
            while($row = mysqli_fetch_assoc($result))
            {
                $mcq_array[$i] = $row['quiz_id']; // putting latest 4 mcq tests in an array
                $i++;
            }
            
            //traversing the mcq array 
            for($j = 0; $j < count($mcq_array); $j++)
            {
                $sql_name = "SELECT category from exam_category WHERE id='$mcq_array[$j]'"; // selecting mcq test name
                $result_name = mysqli_query($con1, $sql_name);
                
                $sql_status = "SELECT status from details WHERE cid='$cid' AND email='$email' AND quiz_id='$mcq_array[$j]'"; // selecting status
                $result_status = mysqli_query($con1, $sql_status);
                
                $sql_date = "SELECT SUBSTRING(date,1,16) from details WHERE cid='$cid' AND email='$email' AND quiz_id='$mcq_array[$j]'"; // selecting date
                $result_date = mysqli_query($con1, $sql_date);
                
                $sql_score = "SELECT scoreper from results WHERE cid='$cid' AND email='$email' AND quiz_id='$mcq_array[$j]'"; // selecting score percentage
                $result_score = mysqli_query($con1, $sql_score);
                
                $sql_ai = "SELECT AI_accuracy FROM results WHERE cid='$cid' AND email='$email' AND quiz_id='$mcq_array[$j]'"; // selecting ai accuracy 
                $result_ai = mysqli_query($con1, $sql_ai);
                
                $sql_sub_date = "SELECT SUBSTRING(End_time,1,16) FROM results WHERE cid='$cid' AND email='$email' AND quiz_id='$mcq_array[$j]'"; // selecting submission date(end time)
                $result_sub_date = mysqli_query($con1, $sql_sub_date);
               
                
                //fetching mcq test name and putting it in this array
                $row_name = mysqli_fetch_row($result_name);
                $name_array[$j] = $row_name[0];
                
                //fetching mcq test status and putting it in this array
                $row_status = mysqli_fetch_row($result_status);
                $status_array[$j] = $row_status[0];
                
                $row_date = mysqli_fetch_row($result_date);
                $date_array[$j] = $row_date[0];
                
                //fetching mcq test score and putting it in this array
                $row_score = mysqli_fetch_row($result_score);
                $score_array[$j] = $row_score[0];
                // echo "$score_array[$j]";
                
                $row_ai = mysqli_fetch_row($result_ai);
                $ai_array[$j] = $row_ai[0];
                
                $row_sub_date = mysqli_fetch_row($result_sub_date);
                $sub_date[$j] = $row_sub_date[0];
            }
            
            //slecting coding language
            $sql_code = "SELECT DISTINCT(lang) FROM code_details WHERE cid='$cid' AND email='$email' ORDER BY date DESC";
            $result_code = mysqli_query($con1, $sql_code);
            
            $k = 0;
            
            while($row_code = mysqli_fetch_assoc($result_code))
            {
                $code_lang_array[$k] = $row_code['lang'];
                
                $sql_code_date = "SELECT SUBSTRING(date,1,16) FROM code_details WHERE cid='$cid' AND email='$email' AND lang='$code_lang_array[$k]'";
                $result_code_date = mysqli_query($con1, $sql_code_date);
                $row_code_date = mysqli_fetch_row($result_code_date);
                $code_date[$k] = $row_code_date[0];
                
                // updating coding test attempted status
                $sql_code_attempt = "SELECT count(*) FROM code_result WHERE cid='$cid' AND email='$email' AND lg='$code_lang_array[$k]'";
                $result_code_attempt = mysqli_query($con1, $sql_code_attempt);
                $row_code_attempt = mysqli_fetch_row($result_code_attempt);
                $code_attempt[$k] = $row_code_attempt[0];
                
                if($code_attempt[$k] > 0)
                {
                    $sql_attempt_status = "SELECT status from code_details WHERE cid='$cid' AND email='$email' AND lang='$code_lang_array[$k]'";
                    $result_attempt_status = mysqli_query($con1, $sql_attempt_status);
                    $row_attempt_status = mysqli_fetch_row($result_attempt_status);
                    $code_attempt_status = $row_attempt_status[0];
                    $sql_update_attempt = "UPDATE code_details SET status='Attempted' WHERE cid='$cid' AND email='$email' AND lang='$code_lang_array'";
                    $result = mysqli_query($con1, $sql_update_attempt);
                    $code_attempt_status[$k] = "Attempted";
                }
                else
                    $code_attempt_status[$k] == "Not Attempted";
                    
                //selecting coding test status
                $sql_code_status = "SELECT status FROM code_details WHERE cid='$cid' AND email='$email' AND lang='$code_lang_array[$k]' ORDER BY date DESC";
                $result_code_status = mysqli_query($con1, $sql_code_status);
                $row_code_status = mysqli_fetch_row($result_code_status);
                $code_status[$k] = $row_code_status[0]; //fetching coding test status
                
                if($code_status[$k] == "Attempted")
                {
                    //selecting code test score
                    $sql_code_score = "SELECT res_per FROM code_result WHERE cid='$cid' AND email='$email' AND lg='$code_lang_array[$k]'";
                    $result_code_score = mysqli_query($con1, $sql_code_score);
                    $row_code_score = mysqli_fetch_row($result_code_score);
                    $code_score[$k] = $row_code_score[0]; //fetching coding test score
                }
                
                // selecting ai accuracy
                $sql_code_ai = "SELECT AI_ACCURACY FROM code_result WHERE cid='$cid' AND email='$email' AND lg='$code_lang_array[$k]'";
                $result_code_ai = mysqli_query($con1, $sql_code_ai);
                $row_code_ai = mysqli_fetch_row($result_code_ai);
                $code_ai[$k] = $row_code_ai[0];
                
                // selecting submission date
                $sql_code_sub = "SELECT SUBSTRING(end_time,1,16)FROM code_result WHERE cid='$cid' AND email='$email' AND lg='$code_lang_array[$k]'";
                $result_code_sub = mysqli_query($con1, $sql_code_sub);
                $row_code_sub = mysqli_fetch_row($result_code_sub);
                $code_sub_date[$k] = $row_code_sub[0];
                
                $k++;
            }
            
            $sno = 0;
             
            for($l = 0; $l < count($mcq_array); $l++) // loop to display tests
            {
                $sno++;
                echo "<tr>";
                echo "<td>" . $sno . "</td>";
                echo "<td>" . $date_array[$l] . "</td>";
                if($status_array[$l]=="Attempted")//if status is attempted, change font colour of mcq test name to green and display test score
                {
                    echo "<td style='color:#59c23c';>" . $name_array[$l] . "</td>";
                    echo "<td>" . $score_array[$l] . "%</td>";
                    echo "<td>" . $sub_date[$l] . "</td>";
                    echo "<td>" . $ai_array[$l] . "</td>";              
                }
                else{ //if status is not attempted then print test name
                    echo "<td>" . $name_array[$l] . "</td>";
                    echo "<td>Not Attempted</td>";
                    echo "<td>-</td>";
                    echo "<td>-</td>";
                }
                echo "</tr>";
            }
            
            for($m = 0; $m < count($code_lang_array); $m++) // loop to display tests
            {
                $sno++;
                echo "<tr>";
                echo "<td>" . $sno . "</td>";
                echo "<td>" . $code_date[$m] . "</td>";
                if($code_status[$m]=="Attempted") //if coding test status is attempted, then print coding language name with green colour
                {
                    echo "<td style='color:#59c23c';>" . $code_lang_array[$m] . "</td>";
                    echo "<td>" . $code_score[$m] . "%</td>";
                    echo "<td>" . $code_sub_date[$m] . "%</td>";
                    echo "<td>" . $code_ai[$m] . "</td>";
                }
                else{
                    echo "<td>" . $code_lang_array[$m] . "</td>"; //else display coding language name normally
                    echo "<td>Not Attempted</td>";
                    echo "<td>-</td>";
                    echo "<td>-</td>";
                }
                    
                echo "</tr>";
            }
        
        ?>
    </tbody>
    </table>
</body>
</html>