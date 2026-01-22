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
                                  <a href="#">
                                    <h1 style="color:#FF0000;"> Rhythmity </h1>
                                  </a>
                              </div>
                          </div>
                          <div class="col-xl-6 col-lg-6">
                              <div class="main-menu  d-none d-lg-block">
                                  <nav>
                                      <?php include 'organizer_menu.php';?>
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
     <p style="margin-left:300px;font-weight:bold;"> <span style="color:#0000FF;"><a href="followers_view2.php">Followers</a> </span> /  <span style="color:#009933;"><a href="following_view2.php"> Following </a></span> <span style="margin-left:700px;color:#990000;"> <a href="find_people.php"> Find People </a> </span></p>
    <hr>
      <div class="container">
         <div class="row">
        
            <div class="col-lg-8 posts-list">
               <div class="single-post">
                  <div class="feature-img">
                     <h1> Search Talents</h1>
                     <hr>
                     
                     <?php
           session_start();
           $u=$_SESSION['t1'];
           $loc=$_GET['loc'];
           $cat=$_GET['cat'];
           
           require_once('dbcon.php');
           
           $ss="select * from userprofile where (city='$loc' or countery='$loc'or state='$loc' or district='$loc') and (category='$cat')";
           $rs=mysql_query($ss);
           ?>
                    <form action="organizer_profile_con.php" method="post" enctype="multipart/form-data">
                     <table width="392" height="209">
                    <?php
           while($row=mysql_fetch_array($rs))
           {
              $fuser=$row['emailid'];
           ?>
  <tr>
    <td width="253"><?php echo $row['emailid'];?></td>
    <td width="282"><label></label></td>
  </tr>
  <tr>
    <td><a href="user_profile_view2.php?id=<?php echo $fuser;?>"><img src="upload/<?php echo $row['photo'];?>" width="100" height="100"></a></td>
    <td><label></label></td>
  </tr>
  
  <tr>
    <td style="color:#FF0000;">category: <?php echo $row['category'];?>
       <br>
      <span> <a href="view_post_s.php?id=<?php echo $fuser;?>">View Posts</a></span>
    </td>
    <?php
  $f="select * from follower where followeruser='$fuser' and username='$u'";
  $f1=mysql_query($f);
  $f2=mysql_fetch_array($f1);
  if(!empty($f2))
  {
  ?>
    
    <td><span style="font-weight:bold;"> follows you </span> </td>
    <?php
  }
   else
   {
   ?>
      <td><span style="font-weight:bold;"> --------- </span> </td>
     <?php
   }
  ?>
      <?php
    $m="select * from following where followinguser='$fuser'";
    $m1=mysql_query($m);
    $m2=mysql_fetch_array($m1);
    
    if(empty($m2))
    {
    ?>
    
    <td> <a href="follow1.php?u=<?php echo $u;?>&category=<?php echo $row['category'];?>&fuser=<?php echo $row['emailid'];?>" style="color:#0000FF; font-weight:bold;"> Follow </a> </td>
    
    <?php
  }
  else
  {
  ?>
    <td> <span style="color: #330066; font-weight:bold;"> Following </span></td>
    <?php
  }
  ?>
  </tr>
  <tr>
    <td colspan="2"><hr></td>
    </tr>
  
  <?php
  }
  ?>
</table>

                    </form>
                 </div>
                  <br> <br>
   <div class="blog_details"> 
                  </div>
               </div>
              
               </div>
            <div class="col-lg-4">
               <div class="blog_right_sidebar">
                  
                  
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