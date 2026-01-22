<!doctype html>
<html class="no-js" lang="zxx">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>Rhythmity</title>
   <meta name="description" content="">
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <!-- <link rel="manifest" href="site.webmanifest"> -->
   <link rel="shortcut icon" type="image/x-icon" href="img/favicon.png">
   <!-- Place favicon.ico in the root directory -->

   <!-- CSS here -->
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <link rel="stylesheet" href="css/owl.carousel.min.css">
   <link rel="stylesheet" href="css/magnific-popup.css">
   <link rel="stylesheet" href="css/font-awesome.min.css">
   <link rel="stylesheet" href="css/themify-icons.css">
   <link rel="stylesheet" href="css/nice-select.css">
   <link rel="stylesheet" href="css/flaticon.css">
   <link rel="stylesheet" href="css/gijgo.css">
   <link rel="stylesheet" href="css/animate.css">
   <link rel="stylesheet" href="css/slicknav.css">
   <link rel="stylesheet" href="css/style.css">
   <!-- <link rel="stylesheet" href="css/responsive.css"> -->
   <style type="text/css">
<!--
.style1 {color: #FF0000}
-->
   </style>
</head>

<body>
   <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->
    <!-- header-start -->
    <header>
      <div class="header-area ">
          <div id="sticky-header" class="main-header-area">
              <div class="container">
                  <div class="header_bottom_border">
                      <div class="row align-items-center">
                          <div class="col-xl-3 col-lg-3">
                              <div class="logo">
                                  <a href="index.html">
                                    <h1 style="color:#FF0000;"> Rhythmity </h1>
                                  </a>
                              </div>
                          </div>
                          <div class="col-xl-6 col-lg-6">
                              <div class="main-menu  d-none d-lg-block">
                                  <nav>
                                      <?php include 'studio_menu.php';?>
                                  </nav>
                              </div>
                          </div>
                          
                          <div class="col-12">
                              <div class="mobile_menu d-block d-lg-none"></div>
                          </div>
                      </div>
                  </div>

              </div>
          </div>
      </div>
  </header>
  <!-- header-end -->
 
     <!-- bradcam_area -->
     <div class="bradcam_area" >
      <div class="single_bradcam  d-flex align-items-center bradcam_bg_1 overlay">
            <div class="container"  >
                  <div class="row align-items-center justify-content-center">
                     
              </div>
            </div>
         </div>
   </div>
  <!-- bradcam_area end -->

   <!--================Blog Area =================-->
   <section class="blog_area single-post-area section-padding">
   
    <hr>
      <div class="container">
         <div class="row">
        
            <div class="col-lg-8 posts-list">
               <div class="single-post">
                  <div class="feature-img">
                     <h1> Studio Profile</h1>
                     <?php
					 session_start();
					
					 $u=$_SESSION['t1'];
					 require_once('dbcon.php');
					 $ss="select * from userprofile where username='$u'";
					 $rs=mysql_query($ss);
					 $row=mysql_fetch_array($rs);
					 ?>
                    <form action="studio_profile_db.php" method="post" enctype="multipart/form-data">
                     <table width="547" height="837">
  <tr>
    <td><img src="upload/<?php echo $row['photo'];?>" width="100" height="100"></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    
    <td>Change Profile Pic</td>
    <td><label>
      <input type="file" name="file" style="width:300px;">
    </label></td>
  </tr>
 
  
  <tr>
    <td>Name</td>
    <td><input type="text" name="t2" id="t2" style="width:300px;" value="<?php echo $row['username'];?>"></td>
  </tr>
  
  <tr>
    <td colspan="2"><span class="style1">Location:</span></td>
    </tr>
  <tr>
    <td>Country</td>
    <td><input type="text" name="t3" id="t3" style="width:300px;" value="<?php echo $row['countery'];?>"></td>
  </tr>
  
  <tr>
    <td>State</td>
    <td><input type="text" name="t6" id="t6" style="width:300px;" value="<?php echo $row['state'];?>"></td>
  </tr>
  <tr>
    <td>City</td>
    <td><input type="text" name="t5" id="t5" style="width:300px;" value="<?php echo $row['city'];?>"></td>
  </tr>
  <tr>
    <td>District</td>
    <td><input type="text" name="t7" id="t7" style="width:300px;" value="<?php echo $row['district'];?>"></td>
  </tr>
  
  
  
  
  <tr>
    <td>About Me</td>
    <td><label>
      <textarea name="a1" id="a1" style="width:300px; height:100px;"><?php echo $row['aboutme'];?></textarea>
    </label></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><label>
      <input type="submit" name="button" id="button" value="Submit" style=" background-color:#0000CC; color:#FFFFFF; width:100px;">
      <input type="reset" name="button2" id="button2" value="Reset" style=" background-color: #009933; color:#FFFFFF; width:100px;">
    </label></td>
  </tr>
</table>

                    </form>
                 </div>
                  <br> <br>
   <div class="blog_details"> 
                  </div>
               </div>
              
               </div>
            <div class="col-lg-4">
               <div class="blog_right_sidebar" style="margin-left:-100px;">
                  <img src="studio.jpg" width="700">
                  
               </div>
            </div>
         </div>
      </div>
   </section>
   <!--================ Blog Area end =================-->


    <!-- brand_area_start  -->
    <div class="brand_area black_bg">
      <div class="container">
          <div class="row"></div>
<div class="row"></div>
      </div>
  </div>
  <!-- brand_area_end  -->
  <!-- footer_start  --><!-- footer_end  -->


   <!-- JS here -->
<script src="js/vendor/modernizr-3.5.0.min.js"></script>
   <script src="js/vendor/jquery-1.12.4.min.js"></script>
   <script src="js/popper.min.js"></script>
   <script src="js/bootstrap.min.js"></script>
   <script src="js/owl.carousel.min.js"></script>
   <script src="js/isotope.pkgd.min.js"></script>
   <script src="js/ajax-form.js"></script>
   <script src="js/waypoints.min.js"></script>
   <script src="js/jquery.counterup.min.js"></script>
   <script src="js/imagesloaded.pkgd.min.js"></script>
   <script src="js/scrollIt.js"></script>
   <script src="js/jquery.scrollUp.min.js"></script>
   <script src="js/wow.min.js"></script>
   <script src="js/nice-select.min.js"></script>
   <script src="js/jquery.slicknav.min.js"></script>
   <script src="js/jquery.magnific-popup.min.js"></script>
   <script src="js/plugins.js"></script>
   <script src="js/gijgo.min.js"></script>

   <!--contact js-->
   <script src="js/contact.js"></script>
   <script src="js/jquery.ajaxchimp.min.js"></script>
   <script src="js/jquery.form.js"></script>
   <script src="js/jquery.validate.min.js"></script>
   <script src="js/mail-script.js"></script>

   <script src="js/main.js"></script>

</body>

</html>