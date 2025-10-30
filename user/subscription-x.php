<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php
     session_start();
    

    include 'config.php';
     

    $cid=$_SESSION['ID'];
    
    

    include 'nav.php';
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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

<!DOCTYPE html>
<html>
<head>
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M2DF9WK');</script>
<!-- End Google Tag Manager -->


    
	<title>Pricing Table</title>
	<!--<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>-->
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Choose the plan thats right for you. You are seconds away from using Knock On Brain to streamline your hiring process. Grab the discount offers now!">
	<title> Most affordable candidate screening tool - KNOCK ON BRAIN</title>
	<style>
	    html {
            scroll-behavior: smooth;
        }
@import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap');

*{
  margin: 0;
  padding: 0;
  /*box-sizing: border-box;*/
  /*outline: none;*/
  font-family: 'Open Sans', sans-serif;
}

.pricing_table .pt_item:hover{
  /*margin-top:-15px; */
  /*margin-bottom:20px;*/
  background: linear-gradient(to right, rgba(203, 186, 212),rgba(145, 40, 201));
  color: black;
  font-size: 15px;
  font-weight: 500;
  /*#9128c9;*/
  opacity: 0.95;
  cursor: pointer;
  letter-spacing: 0;
/*-webkit-box-shadow: 0px 5px 40px -10px rgba(0,0,0,0.57);*/
/*-moz-box-shadow: 0px 5px 40px -10px rgba(0,0,0,0.57);*/
/*box-shadow: 5px 40px -10px rgba(0,0,0,0.57);*/
transition: all 0.6s ease 0s;
transform: scale(1.09);
z-index:1;
}

body{
  background: linear-gradient(to right, rgba(25,4,42,100), rgba(59,11,88,100), rgba(35,5,59,100));
  background-size: cover;
  color: #ffffff;
  font-size: 14px;
}

.wrapper{
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.pricing_table{
    margin-left: 300px;
    margin-right: -10px;
    margin-top: 5%;
  display: flex;
  /*list-style-type: circle;*/
  box-shadow: 0 0 3px rgba(0,0,0,0.1);
  /*border-spacing: 40px;*/
}

.cards{
  display: flex;
  margin-left: 150px;
  margin-top: 7%;
  margin-bottom: 40px;
  cursor: pointer;
}
.box1{
    background: #4b98eb;
    /*box-sizing: border-box;*/
  border: 1px solid #1d2575;
  border-radius: 20px;
  box-shadow: 0 0 3px rgba(0,0,0,0.1);
  width: 300px;
  height: 200px;
}
.box1:hover{
    transform: scale(1.12);
    transition: all 0.6s ease 0s;
    background: #3f6ee8;
    /*margin-top: -15px;*/
}
.box3:hover{
    transform: scale(1.12);
    transition: all 0.6s ease 0s;
    background: #3f6ee8;
    /*margin-top: -15px;*/
}
.box2:hover{
    transform: scale(1.12);
    transition: all 0.6s ease 0s;
    background: #d132b4;
}
.cards .footer{
    font-size: 15px;
    font-weight: 550;
    color: #27272b;
    padding: 10px;
    border-radius: 20px;
    text-align: center;
}
.box1 .footer{
    margin-top: 65px;
    background: #88c0fc;
 }
.box2{
    margin-left: 5px;
     background: #e053c6;
    /*box-sizing: border-box;*/
  border: 1px solid #372f8f;
  border-radius: 20px;
  box-shadow: 0 0 3px rgba(0,0,0,0.1);
  width: 305px;
  height: 200px;
}
.box2 .footer{
    margin-top: 69px;
    background: #fc90ca;
}
.box3{
    margin-left: 5px;
     background: #4b98eb;
    /*box-sizing: border-box;*/
  border: 1px solid #372f8f;
  border-radius: 20px;
  box-shadow: 0 0 3px rgba(0,0,0,0.1);
  width: 300px;
  height: 200px;
}
.box3 .footer{
    margin-top: 68px;
    background: #88c0fc;
    padding: 10px;
}

.pricing_table .pt_item{
  width: 280px;
  background: 	#8249c4;
  border: 1px solid #2c054f;
  border-radius:2em;
  padding: 30px 30px 20px 30px;
  text-align: center;
  position: relative;
  margin: 3px;
  
  /*margin-top:-120px;*/
  /*opacity: 0.8;*/
}

.pricing_table .pt_item:first-child{
    margin-right: 1px;
  /*border-top-left-radius: 0px;*/
  /*border-bottom-left-radius: 3px;*/
}

.pricing_table .pt_item:last-child{
    margin-left: 1px;
  /*border: 2px;*/
  /*border-top-right-radius: 3px;*/
  /*border-bottom-right-radius: 3px;*/
}

.pricing_table .pt_item .title p{
  font-size: 18px; 
  font-weight: 700;
}

.pricing_table .pt_item .price{
  margin: 15px 0;
}

.pricing_table .pt_item .price p{
  color: 	#ffffff;
  position: relative;
}

.pricing_table .pt_item .price p .money{
  font-size: 30px;
  font-weight: 700;
  display: inline-block;
}


.pricing_table .pt_item  ul li{
  padding: 4px;
  font-size: 18px; 
  /*border-bottom: 2px solid #f4f4f9;*/
}

.pricing_table .pt_item  ul li a:hover{
    color: white;
    transition: 0.6s ease;
}

.pricing_table .pt_item  ul li:last-child{
  border: 1px;
}

.pricing_table .pt_item  ul li p span{
  font-weight: 700;
}

.pricing_table .pt_item button{
  margin-top: 15px;
  margin-bottom: 20px;
  border: 1px solid #220175;
  background: white;
  color: #a6078d;
  padding: 12px 17px;
  font-weight: 700;
  border-radius: 30px;
  cursor: pointer;
}
.pricing_table .pt_item button:hover{
    background: #a1e1ed;
    color: black;
    transition: 0.5s ease;
    transform: scale(1.2);
}

.pricing_table .pt_item.active .icon{
  position: absolute;
  top: -35px;
  right: -35px;
  /*border: 35px solid;*/
  border-color: transparent transparent transparent #1d8d42;
  transform: rotate(-45deg)
}

.pricing_table .pt_item.active .icon .i{
  color: #fff;
  position: absolute;
  bottom: -5px;
  right: 15px;
}

.pricing_table .pt_item.active .price p{
  color: 	#ffffff;
}

.pricing_table .pt_item.active{
  transform: scale(1.05);
  z-index: 1;
  border-right: 0;
  box-shadow: 2px 0 5px 2px rgba(0,0,0,0.05), -2px 0 5px 2px rgba(0,0,0,0.05);
  border-radius: 3px;
}
.prices{
    margin-right: -140px;
    margin-top: 60px;
}
.prices h2{
    font-size: 45px;
    font-weight: bolder;
    /*font-family: Canva Student;*/
    font-family: 'Montserrat', sans-serif;
    letter-spacing: 1.5px;
    color: #fa46d9;
    text-transform: uppercase;
}

@media (max-width: 600px){
    
   .wrapper {
       display: flex;
       flex-direction: column;
       margin-top: 185%;
       /*width: fit-content;*/
        margin-left: -84%;
    }
    .pricing_table{
        display: flex;
       flex-direction: column;
       margin-top: 70px;
       justify-content: center;
       /*margin-right: 5px;*/
    }
    .prices{
        width: fit-content;
        margin-left: 150px;
        margin-top: 180px;
    }
    .cards{
        display: flex;
        flex-direction: column;
        margin-top: -35px;
        margin-left: 30px;
    }
    
    .cards p{
        margin-bottom: 40px;
        margin-right: 50px;
    }
    
    .box1, .box2, .box3{
        margin-bottom: 10px;
        margin-left: 5px;
    }
    .box1{
        margin-left: 5px;
    }
    
    .heading{order:1;}
    .box1{order:2;}
    .box2{order:3;}
    .box3{order:4;}
    
    .values1{
    margin-top: 110px;
    }
    
    td{
    display: flex;
    flex-direction: column;
    justify-content: space-evenly;
    align-items: center;
    margin-bottom: 20px;
    }
}

.values1{
    margin-bottom: 20px;
}

table{
    /*width: 70%;*/
    background: #8249c4;
    border-radius: 5px;
    margin-top: 50px;
    border-spacing: 20px;
}
table p{
    text-align: center;
    margin-top: 12px;
    font-weight: 550;
    font-size: 16px;
    color: #a60029;
}
td{
    background: #f1e8ff;
    /*opacity: 0.9;*/
    text-align: center;
    border-radius: 5px;
    box-shadow: #320180 4px 5px;
    border-collapse: collapse;
    width: 230px;
    height: 130px;
}
td:hover{
    background: #ffa3dd;
    transition: 0.6s ease;
    transform: scale(1.05);
}

.values{
    margin-top: 11%;
}

.section-header h2 {
   font-size: 40px;
    font-weight: bolder;
    font-family: Canva Student;
    letter-spacing: 1.5px;
    color: #fa46d9;
    margin-bottom: 10px;
}
.section-header p {
    margin: 10px 0 0 0;
    padding: 0;
    font-size: 38px;
    line-height: 42px;
    font-weight: 700;
    color: #012970;
}
.row {
    --bs-gutter-x: 1.5rem;
    --bs-gutter-y: 0;
    display: flex;
    flex-wrap: wrap;
    margin-top: calc(var(--bs-gutter-y) * -1);
    margin-right: calc(var(--bs-gutter-x)/ -2);
    margin-left: calc(var(--bs-gutter-x)/ -2);
}

.values .box:hover img {
    transform: scale(1);
}
.values .box img {
    padding: 30px 50px;
    transition: 0.5s;
    max-width: 100%;
    height: auto;
    vertical-align: middle;
}
.values .box h3 {
    font-size: 24px;
    color: #012970;
    font-weight: 700;
    margin-bottom: 18px;
}
.col-lg-4 {
    flex: 0 0 auto;
    width: 33.3333333333%;
}
p {
    margin-top: 0;
    margin-bottom: 1rem;
}

.price_btn{	
	overflow: hidden;	
	position: relative;
	/*z-index: 99;*/
	margin: 15px auto;
	/*text-align: left;*/
	font-size: 18px;
	font-weight: 700;
	/*letter-spacing: 2px;*/
	color: #200e82 !important;
	text-decoration: none;		
	/*text-transform: uppercase;*/
	/*width: 200%;*/
	border: 1px solid #2f2573 !important;
	background: #ffb8e5 !important;
	padding: 15px 30px !important;	    
    /*border-radius: 15px;	    */
    cursor: pointer;
}
.price_btn:before,
.price_btn:after{
	content: '';
	position: absolute; top: 0; left: 0;
	width: 0;
	height: 50%;
	background: #fff;
	
	/*background: rgba(125,138,164,1) !important;*/
	-webkit-transition: width .3s ease-in;
	-o-transition: width .3s ease-in;
	transition: width .3s ease-in;
}
.price_btn:after{
	top: auto;
	bottom: 0;
	-webkit-transition: width .4s ease-in;
	-o-transition: width .4s ease-in;
	transition: width .4s ease-in;
}
.price_btn:hover:before,
.price_btn:hover:after{
	width: 100%;
}

.price_btn > span{
	position: relative;
	z-index: 1;
	margin-left: -15px;
}

.price_btn svg{
	font-size: 18px;
	position: absolute; top: 50%; left: 100%;
	z-index: 99;
	width: 20px;		
	opacity: 0;
	color: #4b9deb !important;
	-webkit-transition: left .55s linear, opacity .55s linear;
	-o-transition: left .55s linear, opacity .55s linear;
	transition: left .55s linear, opacity .55s linear;
	-webkit-transform: translateY(-50%);
	    -ms-transform: translateY(-50%);
	        transform: translateY(-50%);
}
.price_btn:hover svg{
	left: 87%;
	opacity: 1;
	color: #4b9deb !important;
}

.price_btn:hover{
	overflow: visible;
	background: #fff;
	/*border-radius: 15px !important;*/
	/*border-color: rgba(125,138,164,1) !important;	*/
  
}
.price_btn:active,
.price_btn:focus{	
	background: rgba(125,138,164,1) !important;
	border-color: rgba(125,138,164,1) !important;
}
.ribbon {
  width: 125px;
  height: 150px;
  overflow: hidden;
  position: absolute;
}
.ribbon::before,
.ribbon::after {
  position: absolute;
  /*z-index: -1;*/
  content: '';
  display: block;
  border: 5px solid #2980b9;
}
.ribbon span {
  position: absolute;
  display: block;
  width: 225px;
  padding: 15px 0 15px 20px;
  background-color: #3498db;
  box-shadow: 0 5px 5px rgba(0,0,0,.1);
  color: #fff;
  font: 700 18px/1 'Lato', sans-serif;
  /*text-shadow: 0 1px 1px rgba(0,0,0,.2);*/
/*   text-transform: uppercase; */
  text-align: center;
}

/* top left*/
.ribbon-top-left {
  top: -10px;
  left: -10px;
}
.ribbon-top-left::before,
.ribbon-top-left::after {
  border-top-color: transparent;
  border-left-color: transparent;
}
.ribbon-top-left::before {
  top: 0;
  right: 0;
}
.ribbon-top-left::after {
  bottom: 25px;
  /*left: 2px;*/
}
.ribbon-top-left span {
  right: -25px;
  top: 30px;
  transform: rotate(-45deg);
}

#clockdiv{
    font-family: sans-serif;
    color: #fff;
    /*display: inline-block;*/
    font-weight: 100;
    font-size: 35px;
    margin-top: 45px;
    margin-bottom: -40px;
}
#clockdiv > div{
    padding: 5px;
    border-radius: 3px;
    height: 50px;
    width: 60px;
    background: #8249c4;
    margin-top: -35px;
    margin-bottom: 50px;
    display: inline-block;
    text-align: center;
}
/*#clockdiv div > span{*/
/*    padding: 15px;*/
/*    height: 10px;*/
/*    width: 50px;*/
/*    margin-right: 10px;*/
/*    margin-bottom: 10px;*/
/*    border-radius: 10px;*/
/*    background: #3c72c9;*/
    /**/
/*    display: inline-block;*/
/*}*/

#demo1{
    text-align: left;
    margin-left: 40px;
    margin-top: 20px;
    margin-bottom: -20px;
    color: #fff;
    font-size: 1.5rem;
}
smalltext{
	display: flex;
    padding-top: 55px;
    font-size: 15px;
    font-weight: bold;
    margin-top: 40px;
}
	</style>
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M2DF9WK"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="wrapper">
    <!--<div id="subcribe" class="prices">-->
<!--        <div class= "timer"  data-aos="fade-up">     -->
<!--<p class="ribbon" style="margin-top: 130px">-->
<!--    <span class="textnew101"><strong class="boldnew101" >Subscription Prices are getting revised soon</strong></span>-->
<!--              </p>-->

<!--<div id="clockdiv" class="clockdiv">-->
<!--    <h3 style="margin-top: 70px; color: #fa46d9">Offer Expiring in</h3><br>-->
<!--  <div>-->
<!--    <span class="days1" id="day1"></span>-->
    <!--<hr style="margin-top: 1px; margin-bottom: 1px">-->
    <!--<div class="smalltext" style="text-align: center">Day</div>-->
<!--  </div>-->
  <!--style="background-color: #f5e042" -->
<!--  <div >-->
<!--    <span class="hours1" id="hour1"></span>-->
    <!--<hr style="margin-top: 1px; margin-bottom: 1px">-->
    <!--<div class="smalltext" style="text-align: center">&nbsp;Hr&nbsp;</div>-->
<!--  </div>-->
<!--  <div>-->
<!--    <span class="minutes1" id="minute1"></span>-->
    <!--<hr style="margin-top: 1px; margin-bottom: 1px">-->
    <!--<div class="smalltext" style="text-align: center">Min</div>-->
<!--  </div>-->
<!--  <div>-->
<!--    <span class="seconds1" id="second1"></span>-->
    <!--<hr style="margin-top: 1px; margin-bottom: 1px">-->
    <!--<div class="smalltext" style="text-align: center">Sec</div>-->
<!--  </div>-->
<!--</div>-->
<!--  <div class="smalltext">&nbsp;&nbsp;&nbsp;Days&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Hours&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Minutes&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Seconds</div>-->
<!--</div>-->
  
<!--<p id="demo1"></p>-->
<!--<script>-->
  
<!--var deadline = new Date("October 31, 2022 00:00:00").getTime();-->
  
<!--var x = setInterval(function() {-->
  
<!--var now = new Date().getTime();-->
<!--var t = deadline - now;-->
<!--var days1 = Math.floor(t / (1000 * 60 * 60 * 24));-->
<!--var hours1 = Math.floor((t%(1000 * 60 * 60 * 24))/(1000 * 60 * 60));-->
<!--var minutes1 = Math.floor((t % (1000 * 60 * 60)) / (1000 * 60));-->
<!--var seconds1 = Math.floor((t % (1000 * 60)) / 1000);-->
<!--document.getElementById("day1").innerHTML =days1 ;-->
<!--document.getElementById("hour1").innerHTML =hours1;-->
<!--document.getElementById("minute1").innerHTML = minutes1; -->
<!--document.getElementById("second1").innerHTML =seconds1; -->
<!--if (t < 0) {-->
<!--   	    clearInterval(x);-->
<!--    	document.getElementById("demo1").innerHTML = "OFFER EXPIRED";-->
<!--        document.getElementById("day1").innerHTML ='0';-->
<!--        document.getElementById("hour1").innerHTML ='0';-->
<!--        document.getElementById("minute1").innerHTML ='0' ; -->
<!--        document.getElementById("second1").innerHTML = '0'; }-->
<!--}, 1000);-->
<!--</script>    -->
        
       <div> 
       <h2 style="margin-left: 20px;font-size: 35px;margin-bottom: 230px;
    letter-spacing: 1.5px;
    color: #fa46d9;
    text-transform: uppercase;">Plan and Pricing </h2>
    </div>
        <div style="margin-left: -30px">
        <!--<h2 style="margin-top: 70px; margin-bottom: 30px"> Plan and Pricing</h2><br>-->
        <h4 style="font-size: 25px;margin-left: -330px;margin-right: -30px;margin-bottom: 30px;color: white; font-family:'Times New Roman' , Times, serif;font-weight: normal;">For quotation write us on contactus@knockonbrain.com.<br>We offer the best in class features at best price.<br><br></h4>
        <!--<h2 style="margin-top: 70px; margin-bottom: 30px"> Pricing and <br> Packages</h2><br>-->
        <!--<p style="font-size: 22px; font-weight: 300; color: white; font-family:'Times New Roman', Times, serif; ">Every package is powered<br>-->
        <!--    with all the features of KOB,<br>-->
        <!--    price variations are based on <br>duration!</p><br>-->	
        <a class="btn btn-warning price_btn" style="color: black; margin-left: -320px; margin-top: 50px;" href="../schedule.php">
			<span style="margin-top: 30px;">Request a Demo</span> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--! Font Awesome Pro 6.1.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. --><path d="M438.6 278.6l-160 160C272.4 444.9 264.2 448 256 448s-16.38-3.125-22.62-9.375c-12.5-12.5-12.5-32.75 0-45.25L338.8 288H32C14.33 288 .0016 273.7 .0016 256S14.33 224 32 224h306.8l-105.4-105.4c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0l160 160C451.1 245.9 451.1 266.1 438.6 278.6z"/></svg>
		</a>
		</div>
			
		<div>
		  <img style="float: right; margin-left: 220px"; src="https://www.imocha.io/Content-New/images/front-page-image/pricing-image.png" alt="">

		</div>
    </div>
    
<!--  <div class="pricing_table">-->
<!--    <div class="pt_item pt_1">-->
<!--       <div class="title">-->
<!--         <p>THREE MONTHS</p>-->
<!--       </div>-->
<!--      <div class="price">-->
<!--        <p>-->
<!--          <span class="money" style="text-decoration: line-through solid #db323e 5px;">&nbsp; ₹ 11,500 &nbsp;</span> <br>-->
<!--         </p>-->
<!--         <p>-->
<!--          <span class="money" style="text-shadow: 4px 3px 4px #383838;">₹ 7,500</span>-->
<!--        </p>-->
<!--        <p style="color:yellow;">+18% GST</p>-->
<!--      </div>-->
<!--      <ul>-->
<!--       <li><div class="features">-->
<!--           <br><p>Schedule Upto 3,000 Tests</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>AI Based Proctoring</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Watch Test Video Anytime Till 2 Weeks</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Users: 1 + 1 Accounts</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Additional: 100 more tests for ₹ 250 </p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>24X7 Chat Support Available</p>-->
<!--        </div></li>-->
<!--         <li><div class="features">-->
          <!--<p><a href="#feat" style="text-decoration: revert">All Features</a></p>-->
<!--        </div></li>-->
<!--      </ul>-->
<!--        <button name="btn" id="btn" onclick="pay()">BUY SUBSCRIPTION</button>-->
     <!--<p style="font-size: 18px; color: #ffff12;"><b> 09 BOUGHT THIS </b></p>-->
<!--    </div>-->
<!--        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>-->
<!--<script>-->
<!--    function pay(){-->
<!--    var options = {-->
<!--    "key": "rzp_live_sr9hBezVXK2AwL",-->
<!--    "amount": 8850 * 100, -->
<!--    "currency": "INR",-->
<!--    "name": "KNOCKONBRAIN",-->
<!--    "description": "Test Transaction",-->
<!--    "image": "logok.png",-->
    <!--// "order_id": "order_Ef80WJDPBmAeNt", //Pass the `id` obtained in the previous step-->
    <!--// "account_id": "acc_Ef7ArAsdU5t0XL",-->
<!--    "handler": function (response){-->
        <!--// alert(response.razorpay_payment_id);-->
        <!--// alert(response.razorpay_order_id);-->
        <!--// alert(response.razorpay_signature)-->
        <!--// console.log(response);-->
<!--        jQuery.ajax({-->
<!--            type:'post',-->
<!--            url:'payment_process.php',-->
<!--            data:"payment_id=" + response.razorpay_payment_id,-->
<!--            success:function(result){-->
 
<!--                window.location.href="mcq.php";-->
<!--            }-->
<!--        });-->
<!--    }-->
<!--};-->
<!--var rzp1 = new Razorpay(options);-->
<!-- rzp1.open();-->
    <!--//  e.preventDefault();-->
    <!--// document.getElementById('rzp-button').onclick = function(e){}-->
        
<!--    }-->
<!--</script>-->

<!--    <div class="pt_item pt_2 ">-->
<!--        <div class="ribbon ribbon-top-left"><span>Most Popular</span></div>-->
<!--       <div class="title">-->
<!--         <p>HALF YEARLY</p>-->
<!--       </div>-->
<!--      <div class="price">-->
<!--          <p>-->
<!--              <span class="money" style="text-decoration: line-through solid #db323e 5px;">&nbsp; ₹ 16,000 &nbsp;</span> <br>-->
<!--          </p>-->
<!--        <p>-->
          <!--<span class="rupee">&#8377;</span>-->
<!--          <span class="money" style="text-shadow: 4px 3px 4px #383838;"> ₹ 10,500 </span>-->
          <!--//<span class="month">6 months</span>-->
<!--        </p>-->
<!--        <p style="color:yellow;">+18% GST</p>-->
<!--      </div>-->
<!--      <ul>-->
<!--         <li><div class="features">-->
<!--           <br><p>Schedule Upto 8,000 Tests</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>AI Based Proctoring</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Watch Test Video Anytime Till 4 weeks</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Users: 1 + 3 Accounts</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Additional: 100 more tests for ₹ 250 </p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>24X7 Chat & Email Support</p>-->
<!--        </div></li>-->
<!--         <li><div class="features">-->
          <!--<p><a href="#feat" style="text-decoration: revert">All Features</a></p>-->
<!--        </div></li>-->
<!--      </ul>-->
<!--       <button id="btn1" onclick="pay1()">BUY SUBSCRIPTION</button>-->
       <!--<p style="font-size: 18px; color: #ffff12;"><b> 27 BOUGHT THIS </b></p>-->
<!--    </div>-->
<!--<script src="https://checkout.razorpay.com/v1/checkout.js"></script>-->
<!--<script>-->
<!--    function pay1(){-->
<!--    var options = {-->
<!--    "key": "rzp_live_sr9hBezVXK2AwL",-->
<!--    "amount": 12390 * 100, -->
<!--    "currency": "INR",-->
<!--    "name": "KNOCKONBRAIN",-->
<!--    "description": "Test Transaction",-->
<!--    "image": "logok.png",-->
    <!--// "order_id": "order_Ef80WJDPBmAeNt", //Pass the `id` obtained in the previous step-->
    <!--// "account_id": "acc_Ef7ArAsdU5t0XL",-->
<!--    "handler": function (response){-->
<!--        jQuery.ajax({-->
<!--            type:'post',-->
<!--            url:'payment_process1.php',-->
<!--            data:"payment_id=" + response.razorpay_payment_id,-->
<!--            success:function(result){-->
<!--                window.location.href="mcq.php";-->
<!--            }-->
<!--        });-->
<!--    }-->
<!--};-->
<!--var rzp1 = new Razorpay(options);-->
<!-- rzp1.open();-->
    <!--//  e.preventDefault();-->
    <!--// document.getElementById('rzp-button').onclick = function(e){}-->
        
<!--    }-->
<!--</script>-->
    
<!--    <div class="pt_item pt_4">-->
<!--        <div class="ribbon ribbon-top-left"><span>Best Value</span></div>-->
<!--       <div class="title">-->
<!--         <p>YEARLY</p>-->
<!--       </div>-->
<!--      <div class="price">-->
<!--          <p>-->
<!--              <span class="money" style="text-decoration: line-through solid #db323e 5px;">&nbsp; ₹ 22,500 &nbsp;</span> <br>-->
<!--          </p>-->
<!--        <p>-->
          <!--<span class="rupee">&#8377;</span>-->
<!--          <span class="money" style="text-shadow: 4px 3px 4px #383838;">₹ 15,000</span>-->
          <!--<span class="month">/Annum</span>-->
<!--        </p>-->
<!--        <p style="color:yellow;">+18% GST</p>-->
<!--      </div>-->
<!--      <ul>-->
<!--        <li><div class="features">-->
<!--           <br><p>Schedule Upto 20,000 Tests</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>AI Based Proctoring</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Watch Test Video Anytime Till 6 Weeks</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Users: 1 + 5 Accounts</p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Additional: 100 more tests for ₹ 250 </p>-->
<!--        </div></li>-->
<!--        <li><div class="features">-->
<!--          <p>Dedicated Account Manager</p>-->
<!--        </div></li>-->
<!--         <li><div class="features">-->
          <!--<p><a href="#feat" style="text-decoration: revert">All Features</a></p>-->
<!--        </div></li>-->
<!--      </ul>-->
       <!--<a href="gateway.php"><button type=button>SUBSCRIBE</button></a>-->
<!--       <button id="btn2" onclick="pay2()">BUY SUBSCRIPTION</button>-->
       <!--<p style="font-size: 18px; color: #ffff24;"><b> 75 BOUGHT THIS </b></p>-->
<!--       <script src="https://checkout.razorpay.com/v1/checkout.js"></script>-->
       <!--#fff41a-->
<!--<script>-->
<!--    function pay2(){-->
<!--    var options = {-->
<!--    "key": "rzp_live_sr9hBezVXK2AwL",-->
<!--    "amount": 17700 * 100, -->
<!--    "currency": "INR",-->
<!--    "name": "KNOCKONBRAIN",-->
<!--    "description": "Test Transaction",-->
<!--    "image": "logok.png",-->
    <!--// "order_id": "order_Ef80WJDPBmAeNt", //Pass the `id` obtained in the previous step-->
    <!--// "account_id": "acc_Ef7ArAsdU5t0XL",-->
<!--    "handler": function (response){-->
       
<!--        jQuery.ajax({-->
<!--            type:'post',-->
<!--            url:'payment_process2.php',-->
<!--            data:"payment_id=" + response.razorpay_payment_id,-->
<!--            success:function(result){-->
<!--                window.location.href="mcq.php";-->
<!--            }-->
<!--        });-->
<!--    }-->
<!--};-->
<!--var rzp1 = new Razorpay(options);-->
<!-- rzp1.open();-->
      
<!--    }-->
<!--</script>-->
    
<!--    </div>-->
  <!--</div>-->
</div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <title>Clientele</title> -->
</head>
<body>

    <div class="container">
    <h2 class= "res" style="font-size: 45px;
 font-weight: bolder;margin-bottom: 20px; font-family: 'Montserrat', sans-serif;color: #fa46d9; text-align: center; margin-top: 7%;">REGISTERED WITH US</h2>
    <div class="slider">     
    <div class="slide-track">
    <div class="slide"><img src="/user/images/1.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/2.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/3.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/4.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/5.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/6.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/7.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/8.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/9.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/10.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/11.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/12.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/13.png" height="100px" width="250px"></div>
    </div>
    </div>
</div>
</body>
<style>
    body{
    align-items: center;
    justify-content: center;
    }

    @keyframes scroll {
        0%{
            transform: translateX(0);
        }
        100%{
            transform: translateX(calc(-250px*7));
        }
    }

    .slider{
        height: 100px;
        margin: auto;
        margin-left: 60px;
        margin-right: 60px;
        overflow: hidden;
        position: relative;
        width: auto;
    }

    .slider  .slide-track{
        animation: scroll 25s linear infinite;
        display: flex;
        animation-direction: alternate;
        width: calc(250px * 14);
    }

    .slider  .slide{
        height: 100px;
        width: 250px; 
        margin-left: 10px;
        margin-right: 10px;
    }

@media (max-width: 600px) and (orientation: portrait){
.container{
    display: flex;
    flex-direction: column;
    margin-top: 1000px;
    margin-left: -20px;
    margin-right: auto;
     /*margin-bottom: 0px; */
}

#addons{
    display: flex;
    flex-direction: column;
    margin-top: 60px;
    margin-left: 40px;
    margin-right: 0px;
     /*margin-bottom: 0px; */
}

.slide{
    margin-left: 1px;
    margin-right: 1px;
}

.res{
    margin bottom: 20px;
    margin-left: 20px;
    margin-right: 20px;
    margin-top: 40px;
}
}

/*.slider{*/
/*        margin-left: 60px;*/
/*        margin-right: 60px;*/
/*        overflow: hidden;*/
/*        position: relative;*/
/*        width: auto;*/
/*    }*/

@-ms-viewport{
  width: device-width;
}

@media (min-width: 200px){
.container{
    display: flex;
    flex-direction: column;
    /* margin-top: 1000px; */
    margin-left: auto;
    margin-bottom: 40px;
}

}
</style>
</html>

<!--<div id="addons" class="cards">-->
    
<!--    <div class="box1" onclick="pay3()">-->
<!--        <div style="display: flex;">-->
<!--            <div style="width: 50px; margin: 50px 0 0 30px; opacity: 0.8;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><!--! Font Awesome Pro 6.1.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. -->
<!--<path d="M128 192C110.3 192 96 177.7 96 160C96 142.3 110.3 128 128 128C145.7 128 160 142.3 160 160C160 177.7 145.7 192 128 192zM200 160C200 146.7 210.7 136 224 136H448C461.3 136 472 146.7 472 160C472 173.3 461.3 184 448 184H224C210.7 184 200 173.3 200 160zM200 256C200 242.7 210.7 232 224 232H448C461.3 232 472 242.7 472 256C472 269.3 461.3 280 448 280H224C210.7 280 200 269.3 200 256zM200 352C200 338.7 210.7 328 224 328H448C461.3 328 472 338.7 472 352C472 365.3 461.3 376 448 376H224C210.7 376 200 365.3 200 352zM128 224C145.7 224 160 238.3 160 256C160 273.7 145.7 288 128 288C110.3 288 96 273.7 96 256C96 238.3 110.3 224 128 224zM128 384C110.3 384 96 369.7 96 352C96 334.3 110.3 320 128 320C145.7 320 160 334.3 160 352C160 369.7 145.7 384 128 384zM0 96C0 60.65 28.65 32 64 32H512C547.3 32 576 60.65 576 96V416C576 451.3 547.3 480 512 480H64C28.65 480 0 451.3 0 416V96zM48 96V416C48 424.8 55.16 432 64 432H512C520.8 432 528 424.8 528 416V96C528 87.16 520.8 80 512 80H64C55.16 80 48 87.16 48 96z"/></svg></div>-->-->
<!--        <p style="margin: 45px 0 0 80px; color: white; font-size: 40px; font-weight: 600">₹ 1250</p>-->
<!--        </div>-->
<!--        <div class="footer" >-->
<!--            500 Tests Addon-->
<!--        </div>-->
<!--    </div>-->
<!--           <script src="https://checkout.razorpay.com/v1/checkout.js"></script>-->
<!--<script>-->
<!--    function pay3(){-->
<!--    var options = {-->
<!--    "key": "rzp_live_sr9hBezVXK2AwL",-->
<!--    "amount": 1250 * 100, -->
<!--    "currency": "INR",-->
<!--    "name": "KNOCKONBRAIN",-->
<!--    "description": "Test Transaction",-->
<!--    "image": "logok.png",-->
    <!--// "order_id": "order_Ef80WJDPBmAeNt", //Pass the `id` obtained in the previous step-->
    <!--// "account_id": "acc_Ef7ArAsdU5t0XL",-->
<!--    "handler": function (response){-->
       
<!--        jQuery.ajax({-->
<!--            type:'post',-->
<!--            url:'payment_process3.php',-->
<!--            data:"payment_id=" + response.razorpay_payment_id,-->
<!--            success:function(result){-->
<!--                window.location.href="mcq.php";-->
<!--            }-->
<!--        });-->
<!--    }-->
<!--};-->
<!--var rzp1 = new Razorpay(options);-->
<!-- rzp1.open();-->
      
<!--    }-->
<!--</script>-->
    
    
<!--    <div class="box2" onclick="pay4()">-->
<!--        <div style="display: flex;">-->
<!--            <div style="width: 30px; margin: 50px 0 0 30px; opacity: 0.8;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--! Font Awesome Pro 6.1.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. -->
<!--<path d="M0 24C0 10.75 10.75 0 24 0H360C373.3 0 384 10.75 384 24C384 37.25 373.3 48 360 48H352V66.98C352 107.3 335.1 145.1 307.5 174.5L225.9 256L307.5 337.5C335.1 366 352 404.7 352 445V464H360C373.3 464 384 474.7 384 488C384 501.3 373.3 512 360 512H24C10.75 512 0 501.3 0 488C0 474.7 10.75 464 24 464H32V445C32 404.7 48.01 366 76.52 337.5L158.1 256L76.52 174.5C48.01 145.1 32 107.3 32 66.98V48H24C10.75 48 0 37.25 0 24V24zM99.78 384H284.2C281 379.6 277.4 375.4 273.5 371.5L192 289.9L110.5 371.5C106.6 375.4 102.1 379.6 99.78 384H99.78zM284.2 128C296.1 110.4 304 89.03 304 66.98V48H80V66.98C80 89.03 87 110.4 99.78 128H284.2z"/></svg></div>-->-->
<!--        <p style="margin: 45px 0 0 90px;color: white; font-size: 40px; font-weight: 600">₹ 2000</p>-->
<!--        </div>-->
<!--        <div class="footer">-->
<!--            Extend Video Storage Time: 3 Months-->
<!--        </div>-->
<!--    </div>-->
<!--<script>-->
<!--    function pay4(){-->
<!--    var options = {-->
<!--    "key": "rzp_live_sr9hBezVXK2AwL",-->
<!--    "amount": 2000 * 100, -->
<!--    "currency": "INR",-->
<!--    "name": "KNOCKONBRAIN",-->
<!--    "description": "Test Transaction",-->
<!--    "image": "logok.png",-->
    <!--// "order_id": "order_Ef80WJDPBmAeNt", //Pass the `id` obtained in the previous step-->
    <!--// "account_id": "acc_Ef7ArAsdU5t0XL",-->
<!--    "handler": function (response){-->
       
<!--        jQuery.ajax({-->
<!--            type:'post',-->
<!--            url:'payment_process4.php',-->
<!--            data:"payment_id=" + response.razorpay_payment_id,-->
<!--            success:function(result){-->
<!--                window.location.href="mcq.php";-->
<!--            }-->
<!--        });-->
<!--    }-->
<!--};-->
<!--var rzp1 = new Razorpay(options);-->
<!-- rzp1.open();-->
      
<!--    }-->
<!--</script>-->
    
    
<!--    <div class="box3" onclick="pay5()">-->
<!--        <div style="display: flex;">-->
<!--            <div style="width: 40px; margin: 50px 0 0 30px; opacity: 0.8;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--! Font Awesome Pro 6.1.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. -->
<!--<path d="M464 288h-416C21.5 288 0 309.5 0 336v96C0 458.5 21.5 480 48 480h416c26.5 0 48-21.5 48-48v-96C512 309.5 490.5 288 464 288zM320 416c-17.62 0-32-14.38-32-32s14.38-32 32-32s32 14.38 32 32S337.6 416 320 416zM416 416c-17.62 0-32-14.38-32-32s14.38-32 32-32s32 14.38 32 32S433.6 416 416 416zM464 32h-416C21.5 32 0 53.5 0 80v192.4C13.41 262.3 29.92 256 48 256h416c18.08 0 34.59 6.254 48 16.41V80C512 53.5 490.5 32 464 32z"/></svg></div></p>-->
<!--        <p style="margin: 45px 0 0 45px;color: white; font-size: 40px; font-weight: 600">₹ 2500</p>-->
<!--        </div>-->
<!--        <div class="footer">-->
<!--            Test Addon + Storage Extension-->
<!--        </div>-->
<!--    </div>-->
<!--    <script>-->
<!--    function pay5(){-->
<!--    var options = {-->
<!--    "key": "rzp_live_sr9hBezVXK2AwL",-->
<!--    "amount": 2500 * 100, -->
<!--    "currency": "INR",-->
<!--    "name": "KNOCKONBRAIN",-->
<!--    "description": "Test Transaction",-->
<!--    "image": "logok.png",-->
    <!--// "order_id": "order_Ef80WJDPBmAeNt", //Pass the `id` obtained in the previous step-->
    <!--// "account_id": "acc_Ef7ArAsdU5t0XL",-->
<!--    "handler": function (response){-->
       
<!--        jQuery.ajax({-->
<!--            type:'post',-->
<!--            url:'payment_process5.php',-->
<!--            data:"payment_id=" + response.razorpay_payment_id,-->
<!--            success:function(result){-->
<!--                window.location.href="mcq.php";-->
<!--            }-->
<!--        });-->
<!--    }-->
<!--};-->
<!--var rzp1 = new Razorpay(options);-->
<!-- rzp1.open();-->
      
<!--    }-->
<!--    </script>-->
<!--    <div class="addons">-->
<!--    <h2 class="heading" style="font-size: 45px; font-weight: bolder; letter-spacing: 1.5px; color: #fa46d9; text-transform: uppercase;-->
<!--    margin-left: 50px; margin-top: 30px;"> Addons </h2>-->
<!--    <p style="font-size: 22px; font-weight: 300;color: white; font-family:'Times New Roman', Times, serif; float:right; margin-top: 5px;">Addon validity will be as<br> same as the validity of<br> your base plan.</p>-->
<!--    </div>-->
<!--</div>-->

<div class="values1" id="feat">
    <h2 style="font-size: 45px; font-weight: bolder;font-family: 'Montserrat', sans-serif;color: #fa46d9;text-transform: uppercase; 
    text-align: center; margin-top: 10%;">Features</h2>
    <p style="font-size: 24px; color: white; font-family:'Times New Roman', Times, serif; text-align: center; margin-top: 16px; margin-bottom: -10px">Features that simplify Recruiting!!!</p>
    
    <center><table>
        <tr>
            <td><img src="./images/lib.png" style="width: 28%; align-items: center"><p>Ready to Use Test Library</p></td>
            <td><img src="./images/invite.png" style="width: 55%; align-items: center"><p style="margin-top: 17px;">No Limits on Test Invitation</p></td>
            <td><img src="./images/AIML.png" style="width: 27%; align-items: center"><p>AI/ML Based Auto Proctoring</p></td>
            <td><img src="./images/recording.png" style="width: 28%; align-items: center"><p>Digitally Recorded Test Video</p></td>
        </tr>
        <tr>
            <td><img src="./images/testing.png" style="width: 32%; align-items: center"><p style="font-size: 15px;">Unlimited Custom Assessment</p></td>
            <td><img src="./images/customize.png" style="width: 28%; align-items: center"><p>Customize Your Own Test</p></td>
            <td><img src="./images/report1.png" style="width: 28%; align-items: center"><p>Detailed Reporting</p></td>
            <td><img src="./images/answer.jpg" style="width: 28%; align-items: center"><p>Answersheet of Tests</p></td>
        </tr>
        <tr>
            <td><img src="./images/dashboard.png" style="width: 28%; align-items: center"><p>User Friendly Dashboard</p></td>
            <td><img src="./images/clicks.png" style="width: 28%; align-items: center"><p>2 Clicks Invitation Process</p></td>
            <td><img src="./images/bulk.png" style="width: 28%; align-items: center"><p>Invite Candidates in Bulk</p></td>
            <td><img src="./images/24h.png" style="width: 28%; align-items: center"><p>24x7 Support</p></td>
        </tr>
    </table></center>
</div>

<!--<section id="values" class="values">-->
<!--      <div>-->
<!--        <header class="section-header">-->
<!--          <h2 style="text-align: center;">Features</h2>-->
          <!--<p>Features that simplify Recruiting!!!</p>-->
<!--        </header>-->

<!--        <div class="row">-->

<!--          <div class="col-lg-4">-->
<!--            <div class="box" data-aos="fade-up" data-aos-delay="200">-->
<!--              <img src="./img/values1.webp" class="img-fluid" width="800px" height="1500px" alt="">-->
<!--               <br><br>-->
<!--              <h3>Schedule Unlimited Test For Free</h3>-->
<!--              <p>KnockOnBrain is the only online assessment tool in market which is 100% free without any hidden cost.</p>-->
<!--            </div>-->
<!--          </div>-->

<!--          <div class="col-lg-4 mt-4 mt-lg-0">-->
<!--            <div class="box" data-aos="fade-up" data-aos-delay="400">-->
<!--              <img src="./img/values7.webp" class="img-fluid" width="800px" height="1000px" style="padding-top: 0px; padding-bottom: 0px;" alt="">-->
<!--              <br><br>-->
<!--              <h3>AI/ML Based Auto Proctoring</h3>-->
<!--              <p>Our remote proctoring system detects face and ensures that candidate has not cheated during the exam</p>-->
<!--            </div>-->
<!--          </div>-->

<!--          <div class="col-lg-4 mt-4 mt-lg-0">-->
<!--            <div class="box" data-aos="fade-up" data-aos-delay="600">-->
<!--              <img src="./img/values3.webp" class="img-fluid" alt="">-->
<!--              <h3>User Friendly Dashboard</h3>-->
<!--              <p>Quick-go flow with interactive and responsive dashboard where you can enjoy all the features</p>-->
<!--            </div>-->
<!--          </div>-->
<!--           <div class="col-lg-4 mt-4 mt-lg-0">-->
<!--            <div class="box" data-aos="fade-up" data-aos-delay="800">-->
<!--              <img src="./img/values6.webp" class="img-fluid" width="800px" height="1500px" alt="">-->
<!--              <br><br>-->
<!--              <h3>Watch Applicant Test Video Anytime</h3>-->
<!--              <p>All test sessions are digitally recorded and can be downloaded or watched anytime</p>-->
<!--            </div>-->
<!--          </div>-->
<!--         <div class="col-lg-4 mt-4 mt-lg-0">-->
<!--            <div class="box" data-aos="fade-up" data-aos-delay="1000">-->
<!--              <img src="./img/values67.webp"class="img-fluid" width="800px" height="1500px" alt="">-->
<!--              <br><br>-->
<!--              <h3>Customize your own test</h3>-->
<!--              <p>The software already have pre-defined tech-stack tests, apart from this you can create your own customize tests.</p>-->
<!--            </div>-->
<!--          </div>-->
<!--           <div class="col-lg-4 mt-4 mt-lg-0">-->
<!--            <div class="box" data-aos="fade-up" data-aos-delay="1200">-->
<!--              <img src="./img/values23.webp" class="img-fluid" width="800px" height="1500px" alt="">-->
<!--              <br><br>-->
<!--              <h3>10,000+ Questions</h3>-->
<!--              <p>With 20+ test categories our portal provides you with a catalogue of 10,000+ questions which make the every set of test questions unique</p>-->
<!--            </div>-->
<!--          </div>-->
          
<!--        </div>-->

<!--      </div>-->

<!--    </section><!-- End Values Section -->
</body>
</html>