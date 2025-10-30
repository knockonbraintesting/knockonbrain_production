<?php
  session_start();
    $cid=$_SESSION['ID'];
    require('data.php');
?>


       
    

<!--<table  class="table table-striped table-responsive">-->
<!--<thead>-->
<!--	<tr>-->
		<!--<th style="padding-right: 0px">S.No.</th>-->
  <!--      <th style="padding-right: 0px">Name</th>						-->
  <!--      <th style="padding-right: 0px">Test-1</th>-->
<!--        <th style="padding-right: 15px">S.No.</th>-->
<!--        <th style="padding-right: 0px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E-mail</th>						-->
<!--        <th style="padding-right: 5px">MCQ Test-1</th>-->
<!--        <th style="padding-right: 5px">MCQ Test-2</th>-->
<!--        <th style="padding-right: 5px">MCQ Test-3</th>-->
<!--        <th style="padding-right: 5px">MCQ Test-4</th>-->
<!--        <th style="padding-right: 5px">Coding</th>-->
        
        
        
<!--	</tr>-->
<!--</thead>-->
<!--<tbody>-->
<?php
// $db = new db;

// $result1=$db->getRecordsWhere($_POST['selected_test']);
$score = $_POST['selected_score'];
$test= $_SESSION['testName'];
$pointer=substr($test,0,1);
$test=substr($test,1);
//$cid=2386;

if($pointer==1)
   {
        //getting the mail ids of all candidates who attempted selected test
        $sql_mail="Select DISTINCT Email FROM results WHERE quiz_name= '$test' AND scoreper >'$score' AND cid='$cid' ORDER BY Start_time DESC";
        $result_mail=mysqli_query($con1,$sql_mail);
       // $sno=1;
       $email_count=0;
        while($row=mysqli_fetch_array($result_mail)){
            $mailID= $row[0];
            $attempted_test_count = 0; //variable for counting number of attempted tests by a candidate
            $sno = $email_count + 1;
            echo "<tr><td>$sno</td>";
            echo "<td> $mailID </td>";
             $test_sent_count =1;     
            //printing the selected test's score
            $sql_res="Select quiz_id,scoreper from results where Email='$mailID' AND cid='$cid' AND quiz_name= '$test'  AND scoreper >'$score'";
            $result_res=mysqli_query($con1,$sql_res); 
            $test_sc=mysqli_fetch_array($result_res);
            echo "<td style='color:#59c23c';>" . $test . ": " . round($test_sc[1],2) . "% </td>";
            $attempted_test_count++;
            
            //printing the latest 3 attempted quizes
            $sql_id="Select DISTINCT quiz_id from details where NOT (quiz_id='$test_sc[0]') AND email='$mailID' AND cid='$cid'  ORDER BY date DESC LIMIT 3";
            $result_id=mysqli_query($con1,$sql_id);
            
            $i = 0;
                   
            while($row = mysqli_fetch_assoc($result_id))
            {
                $mcq_array[$i] = $row['quiz_id']; // putting latest 4 mcq tests in an array
                $i++;
            }
             $test_sent_count = $test_sent_count + count($mcq_array);
            for($j = 0; $j < count($mcq_array); $j++)
            {
                $sql_name = "SELECT category from exam_category WHERE id='$mcq_array[$j]'"; // selecting mcq test name
                $result_name = mysqli_query($con1, $sql_name);
                
                $sql_score = "SELECT scoreper from results WHERE cid='$cid' AND email='$mailID' AND quiz_id='$mcq_array[$j]'"; // selecting score percentage
                $result_score = mysqli_query($con1, $sql_score);
                
                $sql_status = "SELECT status from details WHERE cid='$cid' AND email='$mailID' AND quiz_id='$mcq_array[$j]'"; // selecting status
                $result_status = mysqli_query($con1, $sql_status);
                
                //fetching mcq test name and putting it in this array
                $row_name = mysqli_fetch_row($result_name);
                $name_array[$j] = $row_name[0];
                
                //fetching mcq test status and putting it in this array
                $row_status = mysqli_fetch_row($result_status);
                $status_array[$j] = $row_status[0];
                
                
                
                //fetching mcq test score and putting it in this array
                $row_score = mysqli_fetch_row($result_score);
                $score_array[$j] = round($row_score[0],2);
            }
            
            
             //selecting coding language
            $sql_code = "SELECT lang FROM code_details WHERE cid='$cid' AND email='$mailID' ORDER BY date DESC LIMIT 1";
            $result_code = mysqli_query($con1, $sql_code);
            $row_code = mysqli_fetch_row($result_code);
            $code_name = $row_code[0]; // fetching code language name
            if($code_name!='')$test_sent_count++;
            
            //selecting coding test status
            $sql_code_status = "SELECT status FROM code_details WHERE cid='$cid' AND email='$mailID' AND lang='$code_name' ORDER BY date DESC";
            $result_code_status = mysqli_query($con1, $sql_code_status);
            $row_code_status = mysqli_fetch_row($result_code_status);
            $code_status = $row_code_status[0]; //fetching coding test status
            
            if($code_status == "Attempted")
            {
                //selecting code test score
                $sql_code_score = "SELECT res_per FROM code_result WHERE cid='$cid' AND email='$mailID' AND lg='$code_name'";
                $result_code_score = mysqli_query($con1, $sql_code_score);
                $row_code_score = mysqli_fetch_row($result_code_score);
                $code_score = round($row_code_score[0],2); //fetching coding test score
            }
            
            
            for($k = 0; $k < 3; $k++) // loop to display latest 4 mcq tests
            {
            
                if($status_array[$k]=="Attempted")//if status is attempted, change font colour of mcq test name to green and display test score
                {
                    echo "<td >" . $name_array[$k] . ": " . round($score_array[$k],2) . "% </td>";
                    $attempted_test_count++;
                    
                }
                else //if status is not attempted then print test name
                    echo "<td>" . $name_array[$k] . "</td>";
                    
            }
            if($code_status=="Attempted") //if coding test status is attempted, then print coding language name with green colour
            {
                echo "<td >" . $code_name . ": " . round($code_score,2) . "%</td>";
                
                $attempted_test_count++;
            }
            else{
                 echo "<td>" . $code_name . "</td>";
                 //echo "<td> </td>";
            }
            if($attempted_test_count == 0) // not attempted
                echo "<td style='color: #fa051d; text-align: center; font-size: 20px;'>●</td>";
                    
            // else if($attempted_test_count > 0 && $attempted_test_count < $test_sent_count) //partially attempted
            //         echo "<td style='color: #F7CA18; text-align: center; font-size: 20px;'>●</td>";
                    
            else if($attempted_test_count == $test_sent_count) // completed
                echo "<td style='color: #10c469; text-align: center; font-size: 20px;'>●</td>";
            else
                 echo "<td style='color: #F7CA18; text-align: center; font-size: 20px;'>●</td>";
                
                $email_count++; 
            echo "</tr>";
            // $sno=$sno+1;
        }
   }
   
   else
   {
        // $test=C;
        //getting the mail ids of all candidates who attempted selected test
        $sql_mail="Select DISTINCT email FROM code_result WHERE lg= '$test' AND res_per >'$score' AND cid='$cid' ORDER BY start_time DESC";
        $result_mail=mysqli_query($con1,$sql_mail);
       // $sno=1;
       $email_count=0;
        while($row=mysqli_fetch_array($result_mail)){
            $mailID= $row[0];
            $attempted_test_count = 0; //variable for counting number of attempted tests by a candidate
            $sno = $email_count + 1;
            echo "<tr><td>$sno</td>";
            echo "<td> $mailID </td>";
           
           // printing the latest 4 attempted quizes
            $sql_id="Select DISTINCT d.quiz_id from details d, exam_category c where c.id=d.quiz_id and d.email='$mailID' AND d.cid='$cid'  ORDER BY date DESC LIMIT 4";
            $sql_id="Select DISTINCT quiz_id from details where NOT (quiz_id='$test_sc[0]') AND email='$mailID' AND cid='$cid'  ORDER BY date DESC ";
            $result_id=mysqli_query($con1,$sql_id);
            
            $i = 0;
             $test_sent_count =0;            
            while($row = mysqli_fetch_assoc($result_id))
            {
                $mcq_array[$i] = $row['quiz_id']; // putting latest 4 mcq tests in an array
                $i++;
            }
            
            $test_sent_count = $test_sent_count + count($mcq_array);
            $test_sent_count++;
            for($j = 0; $j < count($mcq_array); $j++)
            {
                $sql_name = "SELECT category from exam_category WHERE id='$mcq_array[$j]'"; // selecting mcq test name
                $result_name = mysqli_query($con1, $sql_name);
                
                $sql_score = "SELECT scoreper from results WHERE cid='$cid' AND email='$mailID' AND quiz_id='$mcq_array[$j]'"; // selecting score percentage
                $result_score = mysqli_query($con1, $sql_score);
                
                $sql_status = "SELECT status from details WHERE cid='$cid' AND email='$mailID' AND quiz_id='$mcq_array[$j]'"; // selecting status
                $result_status = mysqli_query($con1, $sql_status);
                
                //fetching mcq test name and putting it in this array
                $row_name = mysqli_fetch_row($result_name);
                $name_array[$j] = $row_name[0];
                
                //fetching status
                $row_status = mysqli_fetch_row($result_status);
                $status_array[$j] = $row_status[0];
                
                
                
                //fetching mcq test score and putting it in this array
                $row_score = mysqli_fetch_row($result_score);
                $score_array[$j] = $row_score[0];
            }
        
            
                //selecting code test score
                $sql_code_score = "SELECT res_per FROM code_result WHERE cid='$cid' AND email='$mailID' AND lg='$test' and res_per>'$score'";
                $result_code_score = mysqli_query($con1, $sql_code_score);
                $row_code_score = mysqli_fetch_row($result_code_score);
                $code_score = $row_code_score[0]; //fetching coding test score
            
            
            for($k = 0; $k < 4; $k++) // loop to display latest 4 mcq tests
            {
                
               if($status_array[$k]=="Attempted")//if status is attempted, change font colour of mcq test name to green and display test score
                {
                    echo "<td >" . $name_array[$k] . ": " . round($score_array[$k],2) . "% </td>";
                    $attempted_test_count++;
                    
                }
                else //if status is not attempted then print test name
                    echo "<td>" . $name_array[$k] . "</td>";
                    
            }

                echo "<td style='color:#59c23c';>" . $test . ": " . round($code_score,2) . "%</td>";
                $attempted_test_count++;
            
            if($attempted_test_count == 0) // not attempted
                echo "<td style='color: #fa051d; text-align: center; font-size: 20px;'>●</td>";
                    
            // else if($attempted_test_count > 0 && $attempted_test_count < $test_sent_count) //partially attempted
            //         echo "<td style='color: #F7CA18; text-align: center; font-size: 20px;'>●</td>";
                    
            else if($attempted_test_count == $test_sent_count) // completed
                echo "<td style='color: #10c469; text-align: center; font-size: 20px;'>●</td>";
            else
                 echo "<td style='color: #F7CA18; text-align: center; font-size: 20px;'>●</td>";
                
                $email_count++; 
            echo "</tr>";
            // $sno=$sno+1;
        }
   }
        ?>
