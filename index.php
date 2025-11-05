<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
								
?>
<!DOCTYPE html>
<html lang="en">

<head>
<!-- FOR MORE PROJECTS visit: codeastro.com -->
<!-- Required meta tags -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Meta Tags -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<link rel="shortcut icon" href="images/favicon.ico">

<!--	Fonts
	========================================================-->
<link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

<!--	Css Link
	========================================================-->
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
<link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="css/layerslider.css">
<link rel="stylesheet" type="text/css" href="css/color.css" id="color-change">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
<link rel="stylesheet" type="text/css" href="css/style.css">
<style>
    .featured-thumb {
  height: 420px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  border: 1px solid #ddd; /* اختياري */
  border-radius: 6px;
  overflow: hidden;
}
.featured-thumb .overlay-black img {
  width: 100%;
  height: 220px;
  object-fit: cover;
}

.featured-thumb-data {
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
</style>
<!--	Title
	=========================================================-->
<title>Real Estate PHP</title>
</head>
<body>

<!--	Page Loader  -->
<!--<div class="page-loader position-fixed z-index-9999 w-100 bg-white vh-100">
	<div class="d-flex justify-content-center y-middle position-relative">
	  <div class="spinner-border" role="status">
		<span class="sr-only">Loading...</span>
	  </div>
	</div>
</div>  -->
<!--	Page Loader  -->

<div id="page-wrapper">
    <div class="row"> 
        <!--	Header start  -->
		<?php include("include/header.php");?>
        <!--	Header end  -->
		
        <!--	Banner Start   -->
    <div class="overlay-black w-100 slider-banner1 position-relative" style="background-image: url('images/banner/rshmpg.jpg'); background-size: cover; background-position: center;">
  <div class="container h-100">
    <div class="row h-100 align-items-center">
      <div class="col-lg-12 text-white text-center">
        <h1 class="mb-4"><span class="text-success">Let us</span><br>Guide You Home</h1>

        <!-- Simple Search -->
        <form method="post" action="propertygrid.php">
          <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 mb-3">
              <input type="text" name="city" class="form-control form-control-lg" placeholder="Search by City, Type, or Price">
            </div>
            <div class="col-auto mb-3">
              <button type="submit" name="filter" class="btn btn-success btn-lg">Search</button>
            </div>
          </div>

          <!-- Advanced Filters Toggle -->
          <a href="#" class="text-light d-block" data-bs-toggle="collapse" data-bs-target="#advancedFilters">
            <i class="fas fa-sliders-h"></i> Advanced Filters
          </a>

          <!-- Collapsible Advanced Filters -->
          <div class="collapse mt-4" id="advancedFilters">
            <div class="row g-3 justify-content-center">
              <div class="col-md-2">
                <select class="form-select" name="type">
                  <option value="">Type</option>
                  <option value="apartment">Apartment</option>
                  <option value="flat">Flat</option>
                  <option value="building">Building</option>
                  <option value="house">House</option>
                  <option value="villa">Villa</option>
                  <option value="office">Office</option>
                </select>
              </div>
              <div class="col-md-2">
                <select class="form-select" name="stype">
                  <option value="">Status</option>
                  <option value="rent">Rent</option>
                  <option value="sale">Sale</option>
                </select>
              </div>
              <div class="col-md-2">
                <select name="bhk" class="form-select">
                  <option value="">BHK</option>
                  <option value="1 BHK">1 BHK</option>
                  <option value="2 BHK">2 BHK</option>
                  <option value="3 BHK">3 BHK</option>
                  <option value="4 BHK">4 BHK</option>
                </select>
              </div>
              <div class="col-md-2">
                <input type="number" name="minprice" class="form-control" placeholder="Min Price">
              </div>
              <div class="col-md-2">
                <input type="number" name="maxprice" class="form-control" placeholder="Max Price">
              </div>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

        <!--	Banner End  -->
        
        <!--	Text Block One
		======================================================-->
   
		<!-----  Our Services  ---->
		
        <!--	Recent Properties  -->
        <div class="full-row">
            <div class="container" style="max-width: 1100px;">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="text-secondary double-down-line text-center mb-4">Recent Property</h2>
                    </div>
                
                    <div class="col-md-12"><!-- FOR MORE PROJECTS visit: codeastro.com -->
                        <div class="tab-content mt-4" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home">
                                <div class="row">
								
									<?php $query=mysqli_query($con,"SELECT property.*, user.uname,user.utype,user.uimage FROM `property`,`user` WHERE property.uid=user.uid ORDER BY date DESC LIMIT 9");
										if (!$query) {
                                                echo "Query Error: " . mysqli_error($con);
                                            } 
                                        else{    
                                        while($row=mysqli_fetch_array($query))
										{
									?>
								
                                    <div class="col-md-6 col-lg-4"><!-- FOR MORE PROJECTS visit: codeastro.com -->
                                        <div class="featured-thumb hover-zoomer mb-4">
                                          <a href="propertydetail.php?pid=<?php echo $row['pid']; ?>">  <div class="overlay-black overflow-hidden position-relative"> <img src="admin/property/<?php echo $row['pimage'];?>" alt="pimage">
                                                <div class="featured bg-success text-white">New</div>
                                                <div class="sale bg-success text-white text-capitalize">For <?php echo $row['stype'];?></div>
                                                <div class="price text-primary"><b>$<?php echo $row['price'];?> </b><span class="text-white"><?php echo $row['size'];?> Sqft</span></div>
                                            </div></a>
                                            <div class="featured-thumb-data shadow-one">
                                                <div class="p-3">
                                                    <h5 class="text-secondary hover-text-success mb-2 text-capitalize"><a href="propertydetail.php?pid=<?php echo $row['pid'];?>"><?php echo $row['title'];?></a></h5>
                                                    <span class="location text-capitalize"><i class="fas fa-map-marker-alt text-success"></i> <?php echo $row['city'];?></span> </div>
                                                <!-- <div class="bg-gray quantity px-4 pt-4">
                                                    <ul>
                                                        <li><span><?php echo $row['size'];?></span> Sqft</li>
                                                        <li><span><?php echo $row['bedroom'];?></span> Beds</li>
                                                        <li><span><?php echo $row['bathroom'];?></span> Baths</li>
                                                        <li><span><?php echo $row['kitchen'];?></span> Kitchen</li>
                                                        <li><span><?php echo $row['balcony'];?></span> Balcony</li>
                                                        
                                                    </ul>
                                                </div> -->
                                                <div class="p-4 d-inline-block w-100">
                                                    <div class="float-left text-capitalize"><i class="fas fa-user text-success mr-1"></i>By : <?php echo $row['uname'];?></div>
                                                    <div class="float-right"><i class="far fa-calendar-alt text-success mr-1"></i> <?php echo date('d-m-Y', strtotime($row['date']));?></div> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									<?php } }?>

                                </div>
                            </div>
                            
                            
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<!--	Recent Properties  -->
        
        <!--	Why Choose Us -->
       
        <br><br><br>
        <div class="full-row overlay-secondary" style="background-image: url('images/breadcromb.jpg'); background-size: cover; background-position: center center; background-repeat: no-repeat;">
            <div class="container">
                <div class="fact-counter">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="count wow text-center  mb-sm-50" data-wow-duration="300ms"> <i class="flaticon-house flat-large text-white" aria-hidden="true"></i>
								<?php
										$query=mysqli_query($con,"SELECT count(pid) FROM property");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                <div class="count-num text-success my-4" data-speed="3000" data-stop="<?php 
												$total = $row[0];
												echo $total;?>">0</div>
								<?php } ?>
                                <div class="text-white h5">Property Available</div>
                            </div>
                        </div>
						<div class="col-md-3">
                            <div class="count wow text-center  mb-sm-50" data-wow-duration="300ms"> <i class="flaticon-house flat-large text-white" aria-hidden="true"></i>
								<?php
										$query=mysqli_query($con,"SELECT count(pid) FROM property where stype='sale'");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                <div class="count-num text-success my-4" data-speed="3000" data-stop="<?php 
												$total = $row[0];
												echo $total;?>">0</div>
								<?php } ?>
                                <div class="text-white h5">Sale Property Available</div>
                            </div>
                        </div>
						<div class="col-md-3">
                            <div class="count wow text-center  mb-sm-50" data-wow-duration="300ms"> <i class="flaticon-house flat-large text-white" aria-hidden="true"></i>
								<?php
										$query=mysqli_query($con,"SELECT count(pid) FROM property where stype='rent'");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                <div class="count-num text-success my-4" data-speed="3000" data-stop="<?php 
												$total = $row[0];
												echo $total;?>">0</div>
								<?php } ?>
                                <div class="text-white h5">Rent Property Available</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="count wow text-center  mb-sm-50" data-wow-duration="300ms"> <i class="flaticon-man flat-large text-white" aria-hidden="true"></i>
                                <?php
										$query=mysqli_query($con,"SELECT count(uid) FROM user");
											while($row=mysqli_fetch_array($query))
												{
										?>
                                <div class="count-num text-success my-4" data-speed="3000" data-stop="<?php 
												$total = $row[0];
												echo $total;?>">0</div>
								<?php } ?>
                                <div class="text-white h5">Registered Users</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    <!--	Popular Place -->
    <div class="full-row bg-gray">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-12 text-center">
                    <h2 class="text-secondary double-down-line">Popular Places</h2>
                </div>
            </div>

            <div class="row g-4"> <!-- مسافة بين الأعمدة والصفوف -->
                <?php
                $places = [
                    ['city' => 'Olisphis', 'img' => 'images/thumbnail4/img.jpg'],
                    ['city' => 'Awrerton', 'img' => 'images/thumbnail4/2.jpg'],
                    ['city' => 'Floson', 'img' => 'images/thumbnail4/3.jpg'],
                    ['city' => 'Ulmore', 'img' => 'images/thumbnail4/4.jpg'],
                ];

                foreach ($places as $place) {
                    $query = mysqli_query($con, "SELECT COUNT(state) AS total, state, pid FROM property WHERE city='" . mysqli_real_escape_string($con, $place['city']) . "' LIMIT 1");
                    $row = mysqli_fetch_assoc($query);
                    if ($row) {
                ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="overflow-hidden position-relative overlay-secondary hover-zoomer rounded shadow-sm">
                        <img src="<?php echo $place['img']; ?>" class="img-fluid w-100" style="height: 300px; object-fit: cover;" alt="">
                        <div class="text-white xy-center z-index-9 position-absolute text-center w-100">
                            <h5 class="hover-text-success text-capitalize">
                                <a href="stateproperty.php?id=<?php echo $row['pid']; ?>" class="text-white">
                                    <?php echo $row['state']; ?>
                                </a>
                            </h5>
                            <span><?php echo $row['total']; ?> Properties Listed</span>
                        </div>
                    </div>
                </div>
                <?php } } ?>
            </div>
        </div>
    </div>
    <!--	Popular Places -->
            
        <!--	Footer   start-->
		<?php include("include/footer.php");?>
		<!--	Footer   start-->
        
        
        <!-- Scroll to top --> 
        <a href="#" class="bg-success text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a> 
        <!-- End Scroll To top --> 
    </div>
</div>
<!-- Wrapper End --> 

<!--	Js Link
============================================================--> 
<script src="js/jquery.min.js"></script> 
<!--jQuery Layer Slider --> 
<script src="js/greensock.js"></script> 
<script src="js/layerslider.transitions.js"></script> 
<script src="js/layerslider.kreaturamedia.jquery.js"></script> 
<!--jQuery Layer Slider --> 
<script src="js/popper.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/owl.carousel.min.js"></script> 
<script src="js/tmpl.js"></script> 
<script src="js/jquery.dependClass-0.1.js"></script> 
<script src="js/draggable-0.1.js"></script> 
<script src="js/jquery.slider.js"></script> 
<script src="js/wow.js"></script> 
<script src="js/YouTubePopUp.jquery.js"></script> 
<script src="js/validate.js"></script> 
<script src="js/jquery.cookie.js"></script> 
<script src="js/custom.js"></script>
</body>

</html>