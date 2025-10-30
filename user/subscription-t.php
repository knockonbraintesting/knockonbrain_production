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
  box-sizing: border-box;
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
/************************************************************************************************************************************************/
.para{
    width:100%;
    word-wrap:break-word;
}
.wrapper{
   
  height: 75vh;
  margin:auto;
  margin-top:40px;
  width:auto;
  display: flex;
  justify-content: center;
  align-items: center;
}
.flex-item-left{
    flex:50%;
}
.flex-item-right{
    flex:50%;
}
.upper{
   
    display:flex;
    position:relative;
    flex-direction:column;
    row-gap:30px;
    margin:auto;
    margin-left:10%;
    width:100%;
    max-width:800px;
}
.my-img{
    
  
   /*max-width:200px;*/
   padding-left:0px;
}
@media (max-width: 600px){
    
   /*.wrapper {*/
   /*    display: flex;*/
   /*    flex-direction: column;*/
   /*    width: fit-content;*/
   /*     margin-left: -4%;*/
   /*     margin-right:10%;*/
   /* }*/
   /* .flex-item-right{*/
   /*     flex:20%;*/
   /* }*/
  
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
    .cmp-img{
       width:108%;
       padding-top:21px;
   }
   .flex-item-right{
       flex:0 0 10%;
   }
}
@media (max-width: 850px) {
    .wrapper{
        flex-direction:column;
        margin-top:11%;
        margin-left:11%;
    }
  .flex-item-right, .flex-item-left {
    flex: 100%;
    padding-right:24%;
    margin-top:6%;
  }
   
}
@media (max-width: 767px) {
   
    .xyz{
        margin-left: 60px;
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
	margin: 8px auto;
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
       <div class="upper flex-item-left">
           <div class="head1"> 
               <h2 class="heads" style="font-size: 35px; 
            letter-spacing: 1.5px;
            color: #fa46d9;
            text-transform: uppercase;">Plan and Pricing </h2>
           </div>
            <div class="para" style="">
                <!--margin-left: -330px;margin-right: -30px;-->
            <!--<h2 style="margin-top: 70px; margin-bottom: 30px"> Plan and Pricing</h2><br>-->
            <h4 style="font-size: 25px;margin-bottom: 30px;color: white; font-family:'Times New Roman' , Times, serif;font-weight: normal;">For quotation write us on contactus@knockonbrain.com.<br>We offer the best in class features at best price.<br><br></h4>
           
            <a class="btn btn-warning price_btn" style="color: black;" href="../schedule.php">
    			<span style="">Request a Demo</span> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--! Font Awesome Pro 6.1.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. --><path d="M438.6 278.6l-160 160C272.4 444.9 264.2 448 256 448s-16.38-3.125-22.62-9.375c-12.5-12.5-12.5-32.75 0-45.25L338.8 288H32C14.33 288 .0016 273.7 .0016 256S14.33 224 32 224h306.8l-105.4-105.4c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0l160 160C451.1 245.9 451.1 266.1 438.6 278.6z"/></svg>
    		</a>
    		</div>
    	</div>
			
		<div class="my-img flex-item-right">
		  <img  src="https://www.imocha.io/Content-New/images/front-page-image/pricing-image.png" class="cmp-img"  alt="">

		</div>
    </div>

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
     <div class="slide"><img src="/user/images/14.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/15.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/16.png" height="100px" width="250px"></div>
     <div class="slide"><img src="/user/images/17.png" height="100px" width="250px"></div>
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


</body>
</html>