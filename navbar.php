<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://kit.fontawesome.com/e48d166edc.js" crossorigin="anonymous"></script>
  <!-- Coding with Nick -->
  
  <style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
*{
  padding: 0;
  margin: 0;
  text-decoration: none;
  list-style: none;
  box-sizing: border-box;
}

nav{
  background: #fff;
  height: 60px;
  width: 100%;
  position: fixed;
  z-index: 1000;
}
label.logo{
  font-family: 'Poppins';
  color: #2359cf;
  font-size: 35px;
  line-height: 80px;
  padding: 0 100px;
  font-weight: 500;
}

nav ul{
  float: right;
  margin-right: 30px;
  margin-top: -12px;
}
nav ul li {
  display: inline-block;
  line-height: 80px;
  margin: 0 5px;
}
nav ul li a{
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 0 0 25px;
    font-family: "Nunito", sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #013289;
    white-space: nowrap;
    transition: 0.3s;
}

a.active,a:hover{
  color: #4154f1;
  transition: .5s;
}
.checkbtn{
  font-size: 20px;
  color: #013289;
  float: right;
  line-height: 55px;
  margin-right: 15px;
  cursor: pointer;
  display: none;
}
#check{
  display: none ;
}
@media (max-width: 952px){
label.logo{
  font-size: 30px;
  padding-left: 50px;
}
nav ul li a{
  font-size: 16px;
}

}
@media (max-width: 858px){
  .checkbtn{
    display: block;
  }
  ul{
    position: inherit;
    width: inherit;
    height: -webkit-fill-available;
    background: #f2f5fa;
    top: 75px;
    left: -100%;
    /*text-align: center;*/
    transition: all .5s;
  }
  nav ul li{
    display: block;
    margin: 50px 0;
    line-height: 30px;
  }
  nav ul li a{
    font-size: 20px;
  }
  
#check:checked ~ ul{
  left: 0;
}
}

  </style>
</head>
<body>
  <div>
    <nav>
      <input type="checkbox" id="check">
      <label for="check" class="checkbtn">
        <i class="fas fa-bars"></i>
      </label>
      <label class="logo">
          <a href="index.php">
          <img style="width:180px; max-height:revert; color: white; margin-left: -50px; margin-top: -30px;" src="logo1.png" alt="">
        <!--<img src="assets/img/logo.png" alt="">-->
        <!--<span style="font-family: Times New Roman; font-size:32px">KnockOnBrain</span>-->
      </a>
      </label>

      <ul>
        <li><a class="active" href="index.php">Home</a></li>
        <li><a href="#benefits">Benefits</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#pricing">Why Us</a></li>
        <li><a href="#gallery">Gallery</a></li>
        <li><a href="#footer">Contact Us</a></li>
      </ul>
    </nav>

  </div>
  
</body>
</html>