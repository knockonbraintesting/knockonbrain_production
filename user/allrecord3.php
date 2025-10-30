<?php
   // include "../custom/jheader.php";
    session_start();
    $cid = $_SESSION['ID'];
    include 'data.php';
    
    $sql = "SELECT * FROM details WHERE cid='$cid' ORDER BY date DESC LIMIT 4";
?>
 <style>
        body {
            background: #fff;
            font-size: 15px;
            margin-top: 0;
            /*margin-left:200px;*/
            /*background: #80d4ff;*/
        }

        .tab{
           /*width: 100%;*/
           table-layout: auto;
           margin: 25px 30px;
           margin-right: -20px;
           color:black;
           margin-left:13%;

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
        box-shadow: 1px 1px 1px rgba(0,0,0,.05);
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
    .table-title .btn:hover, .table-title .btn:focus {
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
    table.table tr th, table.table tr td {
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
    table.table-striped .aja tbody tr:nth-of-type(odd) {
        background-color: #fcfcfc;
    }
    table.table-striped.table-hover .aja tbody tr:hover {
        background: #f5f5f5;
    }
    table.table th i {
        font-size: 8px;
        margin: 0 2px;
        cursor: pointer;
    }	
    table.table td:last-child i {
        opacity: 0.9;
        font-size: 15px;
        margin: 0 2px;
    }
    table.table td a {
        font-weight: bold;
        color: #566787;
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
    }
    .btn{
        background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
         background-color: #edf6fa;
    border: 2px solid #1dc4e9;
    color: black;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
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
    
    .filter-btn{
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
    
    .days{
        /*margin-left: 30px;*/
        width: 280px;
        height: 25px;
    }
    
    .container-xl{
        display: flex;
    }
    
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
      -webkit-appearance: none; 
      margin: 0; 
    }
    
    #rec h1{
        font-size:2rem;
        font-weight:bolder;
        color: #333232;
        text-align:center;
        margin-top:4px;
        margin-bottom: 30px;
        margin-left:14%;
    }
    
    @media (max-width: 600px){
        #rec h1{
            margin-top: 10px !important;
            margin-left: 0%;
        }
        .tab td{
            padding: 0px !important;
        }
        /*.table-responsive{*/
        /*    width: 90% !important;*/
            /*margin-left: 20px;*/
        /*    margin-top: 450px;*/
        /*    margin-right: 10px;*/
        /*    margin-left: -240px;*/
        /*}*/
        .table-responsive{
            width: 90% !important;
            margin-left: 20px;
            margin-top: 40px;
            margin-right: 10px;
            margin-left: 20px;
        }
        /*.dropContainer{*/
        /*    margin-left: -40px;*/
        /*    margin-right: -40px;*/
        /*}*/
        .select{
      padding: 30px 30px 24px 30px;
      /*border: #808080;*/
    }
    }

</style>   
<thead >
                    <tr>
                        <th style="padding-right: 15px">S.No.</th>
                        <th style="padding-right: 0px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E-mail</th>						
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