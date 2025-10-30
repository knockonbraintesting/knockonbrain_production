<?php
include "../custom/jheader.php";
session_start();
$cid = $_SESSION['ID'];
include 'data.php';

$sql = "SELECT distinct(quiz_id) FROM details WHERE cid='$cid' ORDER BY date DESC ";

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport">
    <title>Recruiter Details</title>
    <!--<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>-->
    <!--<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <!--<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">-->

    <!--pagination-->
    <!--<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>-->
    <!--<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>-->
    <!--<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">-->
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css">

    <!--<script>-->
    <!--    $(document).ready(function() {-->
    <!--        $('#table').DataTable({-->
    <!--            "pagingType": "numbers"-->
    <!--        });-->
    <!--    });-->
    <!--</script>-->
    <script>
        $(document).ready(function() {
            $('#table').DataTable({
                paging: true,
                "pagingType": "numbers"
            });
        });

        // function exportData(<?php echo "$attempt_status"; ?>){

        //     var attempt = <?php echo "$attempt_status"; ?>
        //     /* Get the HTML data using Element by Id */
        //     var table = document.getElementById("table");

        //     /* Declaring array variable */
        //     var rows =[];
        //     // for(var i=0, img; (img = imgs[i]) && (i < 12); i++)
        //       //iterate through rows of table
        //     for(var i=0,row; row = table.rows[i];i++){
        //         //rows would be accessed using the "row" variable assigned in the for loop
        //         //Get each cell value/column from the row
        //         column1 = row.cells[0].innerText;
        //         column2 = row.cells[1].innerText;
        //         column3 = row.cells[2].innerText;
        //         column4 = row.cells[3].innerText;
        //         column5 = row.cells[4].innerText;
        //         column6 = row.cells[5].innerText;
        //         column7 = row.cells[6].innerText;

        //         if(attempt == 0)
        //         column8 = "Not Attempted";

        //         else if(attempt == 1)
        //         column8 = "Partially Attempted";

        //         if(attempt == 2)
        //         column8 = "Attempted";

        //     /* add a new records in the array */
        //         rows.push(
        //             [
        //                 column1,
        //                 column2,
        //                 column3,
        //                 column4,
        //                 column5,
        //                 column6,
        //                 column7,
        //                 column8
        //             ]
        //         );

        //         }
        //         csvContent = "data:text/csv;charset=utf-8,";
        //          /* add the column delimiter as comma(,) and each row splitted by new line character (\n) */
        //         rows.forEach(function(rowArray){
        //             row = rowArray.join(",");
        //             csvContent += row + "\r\n";
        //         });

        //         /* create a hidden <a> DOM node and set its download attribute */
        //         var encodedUri = encodeURI(csvContent);
        //         var link = document.createElement("a");
        //         link.setAttribute("href", encodedUri);
        //         link.setAttribute("download", "CanProgress.csv");
        //         document.body.appendChild(link);
        //          /* download the data file named "Stock_Price_Report.csv" */
        //         link.click();
        // }
    </script>

      <script type="text/javascript">
    $(document).ready(function(){
    	$("#ajaxdata").load("allrecord3.php");
    	$("#fetchtest").change(function(){
    		var selected=$(this).val();
     		$("#score_div").load("score-temp.php",{selected_test: selected});
    	});
    	$("#refresh").click(function(){
    // 		$("#ajaxdata").load("allrecord3.php");
             window.location.href = "canprogress.php";
    	});
    
    });
</script>
    <!--// <script>-->
    <!--//     $(document).ready(function () {-->
    <!--//         $('#table').DataTable();-->
    <!--//         $('.dataTables_length').addClass('bs-select');-->
    <!--//     });-->
    <!--// </script>-->

    <style>
        body {
            background: #fff;
            font-size: 15px;
            margin-top: 0;
            /*margin-left:200px;*/
            /*background: #80d4ff;*/
        }

        .tab {
            /*width: 100%;*/
            table-layout: auto;
            margin: 25px 30px;
            margin-right: -20px;
            color: black;
            margin-left: 13%;

        }

        .table-responsive {
            box-shadow: rgb(0 0 0 / 5%) 0px 20px 20px, rgb(0 0 0 / 12%) 0px 4px 6px, rgb(0 0 0 / 7%) 0px 6px 13px, rgb(0 0 0 / 5%) 0px -2px 5px;
            margin-left: 19%;
            margin-right: 40%;
            margin-bottom: 20%;
            width: 78%;
            border-right: 3px solid white;
            /*padding:-50px -80px;*/
        }

        .table-wrapper {
            min-width: 1000px;
            background: #fff;
            padding: 2px 8px;

            border-radius: 3px;
            box-shadow: 1px 1px 1px rgba(0, 0, 0, .05);
        }

        .table-title {
            padding-bottom: 15px;
            color: #fff;
            border-radius: 3px 3px 0 0;
        }

        .table-title h2 {
            margin: 5px 0 0;
            font-size: 18px;
        }

        .table-title .btn {
            color: #566787;
            float: right;
            font-size: 13px;
            background: #fff;
            border: none;
            min-width: 5px;
            border-radius: 2px;
            border: none;
            outline: none !important;
            margin-left: 10px;
        }

        .table-title .btn:hover,
        .table-title .btn:focus {
            color: #566787;
            background: #f2f2f2;
        }

        .table-title .btn i {
            float: left;
            font-size: 15px;
            margin-right: 1px;
        }

        .table-title .btn span {
            float: left;
            margin-top: 2px;
        }

        table.table tr th,
        table.table tr td {
            border-color: #e9e9e9;
            padding: 12px 5px;
            vertical-align: middle;
            width: 1px;
        }

        table.table tr th:first-child {
            width: 1px;
        }

        table.table tr th:last-child {
            width: 1px;
        }

        table.table-striped tbody tr:nth-of-type(odd) {
            background-color: #fcfcfc;
        }

        table.table-striped.table-hover tbody tr:hover {
            background: #f5f5f5;
        }

        table.table th i {
            font-size: 8px;
            margin: 0 2px;
            cursor: pointer;
        }

        .mydiv:hover+.hide {
            display: block;
            color: black;
        }

        table.table td:last-child i {
            opacity: 0.9;
            font-size: 15px;
            margin: 0 2px;
        }

        table.table td a {

            color: #000000;
            display: inline-block;
            text-decoration: none;
        }

        table.table td a:hover {
            color: #2196F3;
        }

        table.table td a.settings {
            color: #2196F3;
        }

        table.table td a.delete {
            color: #F44336;
        }

        table.table td i {
            font-size: 15px;
        }

        table.table .avatar {
            border-radius: 50%;
            vertical-align: middle;
            margin-right: 1px;
        }

        .status {
            font-size: 25px;
            margin: 2px 2px 0 0;
            display: inline-block;
            vertical-align: middle;
            line-height: 10px;
            margin-bottom: 15px;
            margin-top: 10px;
            align-items: right;
        }


        .btn {
            background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
            border-radius: 5px;
             font-weight: normal;
            cursor: pointer;
            background-color: #edf6fa;
            border: 2px solid #1dc4e9;
            /*border-radius: 4px;*/
            color: white;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
                /*transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;*/
            transition: 800ms ease all;
        }
        
        .btn:hover,
  .btn:focus {
    /*background:#fff;*/
 /* color:#135878;
  background: linear-gradient(-135deg, #fff 0%, #1de9b6 100%);*/
  /*border-radius:50%!important;*/
  color: white;
  transition: all 500ms ease;
  }
  
  .btn:hover{
      background:#fff;
      color:#1dc4e9;
    }
    .btn:before,.btn:after{
      content:'';
      position:absolute;
      top:0;
      right:0;
      height:2px;
      width:0;
     background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
      transition:400ms ease all;
    }
    .btn:after{
      right:inherit;
      top:inherit;
      left:0;
      bottom:0;
    }
    .btn:hover:before,.btn:hover:after{
      width:100%;
      transition:800ms ease all;
    }
    

        /*.bull{*/
        /*    margin-bottom: 10px;*/
        /*    margin-top: -10px;*/
        /*}*/
        .text-success {
            color: #10c469;
        }

        .text-info {
            color: #62c9e8;
        }

        .text-warning {
            color: #FFC107;
        }

        .text-danger {
            color: #ff5b5b;
        }

        .hint-text {
            float: left;
            margin-top: 10px;
            font-size: 13px;
        }

        .loader-bg .loader-track {
            display: none;
        }

        .filter-btn {
            /*margin-top: -560px;*/
            margin-left: -30px;
            margin-right: 14px;
            width: 120px;
            height: 25px;
            margin-bottom: 20px;
            background-color: #4b4f4c;
            color: #fff;
            font-size: 12px;
            border: 2px #000;
        }

        .days {
            /*margin-left: 30px;*/
            width: 280px;
            height: 25px;
        }

        .container-xl {
            display: flex;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        #rec h1 {
            font-size: 2rem;
            font-weight: bolder;
            color: #333232;
            text-align: center;
            margin-top: 4px;
            margin-bottom: 10px;
            margin-left: 8%;
        }

        @media (max-width: 600px) {
            #rec h1 {
                margin-top: 10px !important;
                margin-left: 0%;
            }

            .tab td {
                padding: 0px !important;
            }

            /*.table-responsive{*/
            /*    width: 90% !important;*/
            /*margin-left: 20px;*/
            /*    margin-top: 450px;*/
            /*    margin-right: 10px;*/
            /*    margin-left: -240px;*/
            /*}*/
            .table-responsive {
                width: 90% !important;
                margin-left: 20px;
                margin-top: 40px;
                margin-right: 10px;
                margin-left: 20px;
            }

            /*.loc{*/
            /*    position: center;*/
            /*}*/
            /*.dropContainer{*/
            /*    margin-left: -40px;*/
            /*    margin-right: -40px;*/
            /*}*/
            .select {
                padding: 24px 30px 24px 30px;
                /*border: #808080;*/
            }
        }
    </style>
</head>

<style>
    .dropContainer{
  height: 64px;
  margin-left:auto;
  margin-bottom:4px;
  padding-top: 15px;
    margin-top: 10px;
}
 
.grid-container{
    margin-right:0px;
    width:100%;
    display:grid;
    gap: 5px;
    grid-template-columns: 130px auto auto;
    /*grid-template-rows: 40px; */
    
}

.dropContainer > div {
  text-align: center;
  font-size: 20px;
  /*align-items: center;*/
}
.select{
  padding: 14px 25px 14px 20px;
  /*border: #18978F;*/
}
.btn-refresh{
    height:95%;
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
    font-size: 1.3rem;
}
.close1:hover,
.close1:focus {
    background-color: #f2f2f2;
  color: red;
  text-decoration: none;
  cursor: pointer;
}
 /* Modal Content */
     .modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 170px; /* Location of the box */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    }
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
.container-xl{
    margin-left:auto;
     margin-right: 1.4%;
}

    
    
    .hide {
        display: none;
    }

    .myDIV:hover+.hide {
        text-align: center;
        font-size: 13px;
        display: block;
        background-color: #AFEEEE;
        color: #595959;
        margin-top: -45px;
        margin-left: 0px;
        outline-style: solid;
        outline-width: thin;
        box-sizing: content;
        box-shadow: 3px 3px 3px #888888;
        border-radius: 5px;
        width: 70%;
        font-family: Arial, Helvetica, sans-serif;
        font-style: italic;
    }
</style>

<body>

    <!--<button>FILTER<button>-->



    <!--<!DOCTYPE html>-->
    <!--<html>-->
    <!--<body>-->
    <!--<style>-->
    <!--.dropContainer{-->
    <!--  height: 80px;-->
    <!--  display: grid;-->
    <!--  gap: 20px 20px;-->
    <!--/*margin-bottom: 30px;*/-->
    <!--  margin-top: 20px;-->
    <!--  margin-left: 70px;-->
    <!--  margin-right: 5px;-->
    <!--/*border: 1px solid black;*/-->
    <!--/*margin-right: -100px;*/-->
    <!--}-->
    <!--.dropContainer > div {-->
    <!--  text-align: center;-->
    <!--  font-size: 14px;-->
    <!--/*align-items: center;*/-->
    <!--}-->
    <!--.select{-->
    <!--  padding: 14px 20px 14px 20px;-->
    <!--/*border: #808080;*/-->
    <!--}-->



    <!--.score{-->
    <!--    width: 35px;-->
    <!--    height: 20px;-->
    <!--    margin-right: 40px;-->
    <!--}-->

    <!--.opt{-->
    <!--    font-size: 15px;-->
    <!--    background-color: #fff;-->
    <!--    color: #000;-->
    <!--}-->
    <!--/*.colspan{*/-->
    <!--/*    margin-left: -40px;*/-->
    <!--/*}*/-->
    <!--</style>-->

    <!--</body>-->
    <!--</html>-->


     <div class="container-xl" style="font-family: 'Varela Round', sans-serif; color: #566787;font-size: 13px;">
    
<div class="dropContainer">
<form method="post" class="form-horizontal grid-container">

<div class="grid-item">
<select id="fetchtest" name="fetchtest" class="form-control">
    
    <option class="opt" value="" disabled="" selected="" >Filter Test</option>
    <?php 
   // getting coding language
    $sql_coding = "SELECT DISTINCT (lang) FROM code_details WHERE cid='$cid' and lang!=''  ORDER BY date DESC";
    $sql_run1 = mysqli_query($con1,$sql);
    $result_coding = mysqli_query($con1, $sql_coding);
    while($row = mysqli_fetch_assoc($sql_run1))
    {
        $id = $row["quiz_id"];
        $sql_test_name = "SELECT distinct(category) FROM exam_category WHERE id='$id' ";
        $result_test_name = mysqli_query($con1, $sql_test_name);
        $row_test_name = mysqli_fetch_row($result_test_name);
        $test_name = $row_test_name[0];
        if($test_name!=''){
    ?>
           <option value="<?php echo "1$test_name";?>"><?= $test_name; ?></option>
          <?php 
           }
    }
    ?>
    
    
    <?php
     while($row = mysqli_fetch_assoc($result_coding))
    {
        $language = $row["lang"];
        ?>
        <option value="<?php echo "2$language";?>"><?= "$language(Coding)"; ?></option>
          
    <?php 
        }
           ?>

</select>

<!--<label for="fname">First name:</label>-->
<!--<input type="number" class="score" placeholder="">-->
</div>
<div class="grid-item" id="score_div">
						
</div>
        <button type="button" class="btn btn-primary btn-refresh" name="refresh" id="refresh">CLEAR</button>
</form>

</div>
<br><br>
</div>     

     
     
     
     
     
    <!--<div class="container-xl" style="font-family: 'Varela Round', sans-serif; color: #566787;font-size: 13px;">-->

        <!--<div class="dropContainer">-->
        <!--<div>-->
        <!--<select id="days" name="days" style="margin-top: 20px; margin-right: 40px">-->
        <!--style="background-color: #000; color: #fff"-->
        <!--    <option class="opt" value="notest">No. of days</option>-->
        <!--    <option class="opt" value="html">7 Days</option>-->
        <!--    <option class="opt" value="css">15 Days</option>-->
        <!--    <option class="opt" value="js">1 Month</option>-->
        <!--</select>-->
        <!--<input type="number" class="score" placeholder="">-->
        <!--</div>-->

        <!--<div>-->
        <!--<select id="test1" name="test1" >-->
        <!--style="background-color: #343a40; color: #fff"-->
        <!--    <option class="opt" value="notest">Select Test - 1</option>-->
        <!--    <option class="opt" value="html">HTML</option>-->
        <!--    <option class="opt" value="css">CSS</option>-->
        <!--    <option class="opt" value="js">JS</option>-->
        <!--</select>-->
        <!--<label for="fname">First name:</label>-->
        <!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
        <!--</div>-->

        <!--<div>-->
        <!--<select id="test2" name="test2">-->
        <!--style="background-color: #343a40; color: #fff"-->
        <!--    <option class="opt" value="notest">Select Test - 2</option>-->
        <!--    <option class="opt" value="html">HTML</option>-->
        <!--    <option class="opt" value="css">CSS</option>-->
        <!--    <option class="opt" value="js">JS</option>-->
        <!--</select>-->
        <!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
        <!--onclick="background-color: #a0dbde;"-->
        <!--</div>-->


        <!--<div class="filter_btn">-->
        <!--<button class="filter-btn" style="margin-left: 1000px">APPLY FILTER</button>-->
        <!--</div>-->
        <!--<div>-->
        <!--<select id="test3" name="test3" >-->
        <!--style="background-color: #383838; color: #fff"-->
        <!--    <option class="opt" value="notest">Select Test - 3</option>-->
        <!--    <option class="opt" value="html">HTML</option>-->
        <!--    <option class="opt" value="css">CSS</option>-->
        <!--    <option class="opt" value="js">JS</option>-->
        <!--</select>-->
        <!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
        <!--</div>-->

        <!--<div>-->
        <!--<select id="test4" name="test4" >-->
        <!--style="background-color: #383838; color: #fff"-->
        <!--    <option class="opt" value="notest">Select Test - 4</option>-->
        <!--    <option class="opt" value="html">HTML</option>-->
        <!--    <option class="opt" value="css">CSS</option>-->
        <!--    <option class="opt" value="js">JS</option>-->
        <!--</select>-->
        <!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
        <!--</div>-->

        <!--<div>-->
        <!--<select id="test5" name="test5" >-->
        <!--style="background-color: #000; color: #fff"-->
        <!--    <option class="opt" value="notest">Select Test - 5</option>-->
        <!--    <option class="opt" value="html">HTML</option>-->
        <!--    <option class="opt" value="css">CSS</option>-->
        <!--    <option class="opt" value="js">JS</option>-->
        <!--</select>-->
        <!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
        <!--</div>-->

        <!--<div>-->
        <!--<select id="test6" name="test6">-->
        <!--style="background-color: #000; color: #fff"-->
        <!--    <option class="opt" value="notest">Select Test - 6</option>-->
        <!--    <option class="opt" value="html">HTML</option>-->
        <!--    <option class="opt" value="css">CSS</option>-->
        <!--    <option class="opt" value="js">JS</option>-->
        <!--</select>-->
        <!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->





        <!--</div>-->
        <!--<div>-->
        <!--        <button class="filter-btn" style="background-color: #1dd0d9; border: #04a9f5; color: #fff">APPLY FILTER</button>-->
        <!--        <form action="/action_page.php">-->
        <!--</div>-->


        <!--</form>-->
        <!--<script>-->
        <!--// $(document).ready(function(){-->
        <!--// $("input[name='percentage']").on('input', function() {-->
        <!--//     $(this).val(function(i, v) {-->
        <!--//      return v.replace('%','') + '%';  });-->
        <!--//     });-->
        <!--// });-->
        <!--</script>-->
    <!--</div>-->
    <div class="table-responsive">
        <div class="table-wrapper">
            <div id="rec">
                <span style="float: right; color:#1de9b6; cursor: pointer; margin-top:10px; margin-right:10px;" id="myBtn" class="mybtn"><i style="font-size:30px;" class="fa fa-info-circle"></i></span>
            <h1>Invited Candidates Status</h1>
            </div>
            <br>
            <div>
                <span class="loc">
                    <span class="status text-success">&bull; </span> Completed
                    <span class="status text-warning">&nbsp;&nbsp;&bull;</span> Partially - Completed
                    <span class="status text-danger">&nbsp;&nbsp;&bull; </span> Not - Completed
                </span>
                <button class="btn" type="button" onclick="exportData()" style="float: right; border-radius: 4px; margin-bottom: 2px; font-size: 14px; padding-bottom: 5px;">Export Entries</button>
            </div>
            <table class="table table-striped table-hover" id="table">
                <br>

                <thead>
                    <tr>
                        <th style="padding-right: 15px">S/N</th>
                        <th style="padding-right: 0px">E-mail</th>
                        <th style="padding-right: 10px">MCQ Test-1</th>
                        <th style="padding-right: 10px">MCQ Test-2</th>
                        <th style="padding-right: 10px">MCQ Test-3</th>
                        <th style="padding-right: 0px">MCQ Test-4</th>
                        <th style="padding-right: 30px">Coding</th>
                        <!--<th style="padding-right: 20px;">Psychometric</th>-->
                        <th style="padding-left: 5px">Status</th>
                        <!--<th>Action</th>-->
                    </tr>
                </thead>

                <tbody id="ttable">

                    <?php

                    // Selecting all emails of a cid, i.e all candidates who have been sent a test by this cid
                    $sql_email = "Select email from(
                                    (SELECT email, date FROM details where cid=$cid ORDER BY date )
                                    UNION
                                    (SELECT email, date FROM code_details where cid=$cid ORDER BY date )
                                    UNION
                                    (SELECT email, date FROM psycho_details where cid=$cid ORDER BY date )) as tableee45 GROUP BY email ORDER BY date desc";

                    $result_email = mysqli_query($con1, $sql_email);

                    $email_count = 0; //variable for counting number of emails

                    $attempt_status[0] = -1;

                    $can_name_array[0] = "Name";

                    while ($row = mysqli_fetch_assoc($result_email)) {

                        $emails[$email_count] = $row['email']; //putting all emails in an array

                        $sql_can_name = "SELECT can_name from results WHERE cid='$cid' AND email='$emails[$email_count]'"; // selecting candidate name
                        $result_can_name = mysqli_query($con1, $sql_can_name);
                        $row_can_name = mysqli_fetch_row($result_can_name);
                        $can_name_array[$email_count + 1] = $row_can_name[0];

                        $test_sent_count = 0;

                        //selecting quiz id of MCQ tests and status of particular emails, latest 4 mcq tests will be fetched
                        $sql = "SELECT DISTINCT(quiz_id), email FROM details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC LIMIT 4";

                        $result = mysqli_query($con1, $sql);

                        $i = 0;

                        while ($row = mysqli_fetch_assoc($result)) {
                            $mcq_array[$i] = $row['quiz_id']; // putting latest 4 mcq tests in an array
                            $i++;
                        }

                        $test_sent_count = $test_sent_count + count($mcq_array);

                        //traversing the mcq array 
                        for ($j = 0; $j < count($mcq_array); $j++) {
                            $sql_name = "SELECT category from exam_category WHERE id='$mcq_array[$j]'"; // selecting mcq test name
                            $result_name = mysqli_query($con1, $sql_name);

                            $sql_status = "SELECT status from details WHERE cid='$cid' AND email='$emails[$email_count]' AND quiz_id='$mcq_array[$j]' ORDER BY date DESC"; // selecting status
                            $result_status = mysqli_query($con1, $sql_status);

                            $sql_score = "SELECT scoreper from results WHERE cid='$cid' AND email='$emails[$email_count]' AND quiz_id='$mcq_array[$j] ORDER BY result_id'"; // selecting score percentage
                            $result_score = mysqli_query($con1, $sql_score);

                            //fetching mcq test name and putting it in this array
                            $row_name = mysqli_fetch_row($result_name);
                            $name_array[$j] = $row_name[0];

                            //fetching mcq test status and putting it in this array
                            $row_status = mysqli_fetch_row($result_status);
                            $status_array[$j] = $row_status[0];

                            //fetching mcq test score and putting it in this array
                            $row_score = mysqli_fetch_row($result_score);
                            $score_array[$j] = $row_score[0];
                        }

                        //slecting coding language
                        $sql_code = "SELECT lang FROM code_details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC LIMIT 1";
                        $result_code = mysqli_query($con1, $sql_code);
                        $row_code = mysqli_fetch_row($result_code);
                        $code_name = $row_code[0]; // fetching code language name

                        // updating coding test attempted status
                        $sql_code_attempt = "SELECT count(*) FROM code_result WHERE cid='$cid' AND email='$emails[$email_count]' AND lg='$code_name'";
                        $result_code_attempt = mysqli_query($con1, $sql_code_attempt);
                        $row_code_attempt = mysqli_fetch_row($result_code_attempt);
                        $code_attempt = $row_code_attempt[0];

                        if ($code_attempt > 0) {
                            $sql_attempt_status = "SELECT status from code_details WHERE cid='$cid' AND email='$emails[$email_count]' AND lang='$code_name'";
                            $result_attempt_status = mysqli_query($con1, $sql_attempt_status);
                            $row_attempt_status = mysqli_fetch_row($result_attempt_status);
                            $code_attempt_status = $row_attempt_status[0];
                            $sql_update_attempt = "UPDATE code_details SET status='Attempted' WHERE cid='$cid' AND email='$emails[$email_count]' AND lang='$code_name'";
                            $result = mysqli_query($con1, $sql_update_attempt);
                            $code_attempt_status = "Attempted";
                        }

                        if ($code_name != "")
                            $test_sent_count++;

                        //selecting coding test status
                        $sql_code_status = "SELECT status FROM code_details WHERE cid='$cid' AND email='$emails[$email_count]' AND lang='$code_name' ORDER BY date DESC";
                        $result_code_status = mysqli_query($con1, $sql_code_status);
                        $row_code_status = mysqli_fetch_row($result_code_status);
                        $code_status = $row_code_status[0]; //fetching coding test status

                        if ($code_status == "Attempted") {
                            //selecting code test score
                            $sql_code_score = "SELECT res_per FROM code_result WHERE cid='$cid' AND email='$emails[$email_count]' AND lg='$code_name'";
                            $result_code_score = mysqli_query($con1, $sql_code_score);
                            $row_code_score = mysqli_fetch_row($result_code_score);
                            $code_score = $row_code_score[0]; //fetching coding test score
                        }

                        //selecting psychometric test details
                        // $sql_psycho = "SELECT * FROM psycho_details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC LIMIT 1";
                        // $result_psycho = mysqli_query($con1, $sql_psycho);
                        // $num_rows_psycho = mysqli_num_rows($result_psycho);

                        // //if any psychometric test was sent to an email, then find out its status
                        // if($num_rows_psycho == 1)
                        // {
                        //     $sql_psycho_status = "SELECT status FROM psycho_details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC";
                        //     $result_psycho_status = mysqli_query($con1, $sql_psycho_status);
                        //     $row_psycho_status = mysqli_fetch_row($result_psycho_status);
                        //     $psycho_status = $row_psycho_status[0];
                        //     $test_sent_count++;
                        // }

                        $attempted_test_count = 0; //variable for counting number of attempted tests by a candidate

                        $sno = $email_count + 1;
                        echo "<tr><td>$sno</td>";
                        $curr_mail = $emails[$email_count];
                        echo '<td><div class="myDIV"><a href="https://knockonbrain.com/user/individual-progress.php?email=' . $curr_mail . '">' . $emails[$email_count] . '</div><div class="hide">View Candidate Logs</div></a></td>'; //display email

                        // echo "<td> $emails[$email_count] </td>"; //display email

                        for ($k = 0; $k < 4; $k++) // loop to display latest 4 mcq tests
                        {
                            if ($status_array[$k] == "Attempted") //if status is attempted, change font colour of mcq test name to green and display test score
                            {
                                echo "<td style='color:#59c23c';>" . $name_array[$k] . ": " . round($score_array[$k],2) . "% </td>";
                                $attempted_test_count++;
                            } else //if status is not attempted then print test name
                                echo "<td>" . $name_array[$k] . "</td>";
                        }

                        if ($code_status == "Attempted") //if coding test status is attempted, then print coding language name with green colour
                        {
                            echo "<td style='color:#59c23c';>" . $code_name . ": " . round($code_score,2) . "%</td>";

                            $attempted_test_count++;
                        } else
                            echo "<td>" . $code_name . "</td>"; //else display coding language name normally

                        // if($num_rows_psycho == 1 && $psycho_status == "Attempted") //if psychometric test was sent and its attempted, display it with green colour
                        // {
                        //     echo "<td style='color:#59c23c';>Personality Assessment</td>";

                        //     $attempted_test_count++;
                        // }

                        // else if($num_rows_psycho == 1 && $psycho_status == "Not Attempted") //if psychometric test was sent but wasn't attempted, display it normally
                        //     echo "<td>Personality Assessment</td>";
                        // else
                        //     echo "<td></td>"; //if no test was sent, then display empty column

                        if ($attempted_test_count == 0) { // not attempted
                            echo "<td style='color: #fa051d; text-align: center; font-size: 20px;'>●</td></tr>";
                            $attempt_status[$email_count + 1] = 0;
                        } else if ($attempted_test_count > 0 && $attempted_test_count < $test_sent_count) { //partially attempted
                            echo "<td style='color: #F7CA18; text-align: center; font-size: 20px;'>●</td></tr>";
                            $attempt_status[$email_count + 1] = 1;
                        } else if ($attempted_test_count == $test_sent_count) { // completed
                            echo "<td style='color: #10c469; text-align: center; font-size: 20px;'>●</td></tr>";
                            $attempt_status[$email_count + 1] = 2;
                        }

                        $email_count++; //increment email count to run the loop and perform actions for next email
                    }
                    ?>

                </tbody>
            </table>
                        <div id="myModal" class="modal">
        <!-- Modal content -->
        <div class="modal-content">
            <span class="close1">
                &times;
            </span>
           
            <h1 class="h2cl"><center>Instructions</center></h1>
            <div class="image">

            <ol class="list">
                <li>Sorting will not work after filter is applied </li>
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


            <script>
                let attempt3 = <?php echo json_encode($attempt_status); ?>;

                function exportData(attempt) {
                    /* Get the HTML data using Element by Id */
                    var table = document.getElementById("table");

                    /* Declaring array variable */
                    var rows = [];

                    //iterate through rows of table
                    for (var i = 0, row; row = table.rows[i]; i++) {

                        //rows would be accessed using the "row" variable assigned in the for loop
                        //Get each cell value/column from the row

                        column1 = row.cells[0].innerText;
                        // column2 = can_name[j];
                        column2 = row.cells[1].innerText;

                        //test1
                        let col3 = row.cells[2].innerText;
                        let col3arr = col3.split(":");
                        column3 = col3arr[0];
                        if (i == 0)
                            column4 = "Test-1 Score";
                        else
                            column4 = col3arr[1];

                        //test2
                        let col5 = row.cells[3].innerText;
                        let col5arr = col5.split(":");
                        column5 = col5arr[0];
                        if (i == 0)
                            column6 = "Test-2 Score";
                        else
                            column6 = col5arr[1];

                        //test3
                        let col7 = row.cells[4].innerText;
                        let col7arr = col7.split(":");
                        column7 = col7arr[0];
                        if (i == 0)
                            column8 = "Test-3 Score";
                        else
                            column8 = col7arr[1];

                        //test4
                        let col9 = row.cells[5].innerText;
                        let col9arr = col9.split(":");
                        column9 = col9arr[0];
                        if (i == 0)
                            column10 = "Test-4 Score";
                        else
                            column10 = col9arr[1];

                        //test5
                        let col11 = row.cells[6].innerText;
                        let col11arr = col11.split(":");
                        column11 = col11arr[0];
                        if (i == 0)
                            column12 = "Coding Test Score";
                        else
                            column12 = col11arr[1];

                        // column14 = currAttemptStatus;

                        /* add a new records in the array */
                        rows.push(
                            [
                                column1,
                                column2,
                                column3,
                                column4,
                                column5,
                                column6,
                                column7,
                                column8,
                                column9,
                                column10,
                                column11,
                                column12
                                // column13,
                                // column14
                            ]
                        );

                    }
                    csvContent = "data:text/csv;charset=utf-8,";
                    /* add the column delimiter as comma(,) and each row splitted by new line character (\n) */
                    rows.forEach(function(rowArray) {
                        row = rowArray.join(",");
                        csvContent += row + "\r\n";
                    });

                    /* create a hidden <a> DOM node and set its download attribute */
                    var encodedUri = encodeURI(csvContent);
                    var link = document.createElement("a");
                    link.setAttribute("href", encodedUri);
                    link.setAttribute("download", "CanProgress.csv");
                    document.body.appendChild(link);
                    /* download the data file named "Stock_Price_Report.csv" */
                    link.click();
                }
            </script>
        </div>
    </div>
    </div>
</body>

</html>