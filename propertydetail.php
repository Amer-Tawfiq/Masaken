<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
if (!isset($_GET['pid'])) {
    echo "No property selected.";
    exit;
}

$property_id = intval($_GET['pid']);

// استعلام جلب بيانات العقار بناءً على pid
$query = mysqli_query($con, "SELECT p.*, u.uname 
                             FROM property p 
                             JOIN user u ON p.uid = u.uid 
                             WHERE p.pid = '$property_id'");

if (mysqli_num_rows($query) == 0) {
    echo "Property not found.";
    exit;
}

$row = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
<!-- Required meta tags -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Meta Tags --><!-- FOR MORE PROJECTS visit: codeastro.com -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="Real Estate PHP">
<meta name="keywords" content="">
<meta name="author" content="Unicoder">
<link rel="shortcut icon" href="images/favicon.ico">

<!--	Fonts
	========================================================-->
<link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">
 <!-- تحميل مكتبات Leaflet CSS و JS -->
<link
  rel="stylesheet"
  href="https://unpkg.com/leaflet/dist/leaflet.css"
/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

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
<link rel="stylesheet" type="text/css" href="css/style2.css">

<!--	Title
	=========================================================-->
 <title><?php echo $row['title']; ?> | Property Details</title>
</head>
<body>




<div id="page-wrapper">
    <div class="row"> 
        <!--	Header start  -->
		<?php include("include/header.php");?>
        <!--	Header end  -->
        
  
        <div class="full-row">
            <div class="container mt-5">
                <center>
             <h1 class="text-center mb-4 text-success"><?php echo $row['title']; ?></h1>
            </center>

        <div class="property-details">
            <!-- الصور -->
            <div class="property-images">
                <?php
               $images = [$row['pimage'], $row['pimage1'], $row['pimage2'], $row['pimage3'], $row['pimage4'],$row['mapimage'],$row['topmapimage'],$row['groundmapimage']];
                foreach ($images as $img) {
                    if (!empty($img)) {
                        echo '<img src="admin/property/' . htmlspecialchars($img) . '" class="img-fluid mb-2" style="max-height:300px;">';
                    }
                }
       
                ?>
            </div>

            <!-- تفاصيل الشقة -->
            <div class="property-info">
                 <h2 class="property-title"><?php echo $row['title']; ?></h2>
                 <p class="price">
                            <strong>Price:</strong> 
                            <span class="text-primary">$<?php echo $row['price']; ?></span>
                        </p>
                <p class="description"><?php echo htmlspecialchars($row['2']); ?>
</p>
                 <p class="details">
                        
                            <h4 class="mb-3 text-primary">Property Details</h4>
                            <p><strong>Title:</strong> <?php echo htmlspecialchars($row['title']); ?></p>
                            <p><strong>Price:</strong> <span class="text-success">$<?php echo number_format($row['price']); ?></span></p>
                            <p><strong>Type:</strong> <?php echo htmlspecialchars($row['type']); ?></p>
                            <p><strong>Sale Type:</strong> <?php echo htmlspecialchars($row['stype']); ?></p>
                            <p><strong>BHK:</strong> <?php echo htmlspecialchars($row['bhk']); ?></p>
                            <p><strong>Area:</strong> <?php echo htmlspecialchars($row['size']); ?> Sqft</p>
                            <p><strong>Rooms:</strong> <?php echo $row['bedroom']; ?> Bedrooms, <?php echo $row['bathroom']; ?> Bathrooms</p>
                            <p><strong>Kitchen:</strong> <?php echo $row['kitchen']; ?>, <strong>Hall:</strong> <?php echo $row['hall']; ?></p>
                            <p><strong>Balcony:</strong> <?php echo $row['balcony']; ?></p>
                            <p><strong>Floor:</strong> <?php echo $row['floor']; ?> of <?php echo $row['totalfloor']; ?></p>
                            <!-- <p><strong>Garage:</strong> <?php echo $row['parking']; ?></p> -->
                            <p><strong>City:</strong> <?php echo htmlspecialchars($row['city']); ?></p>
                            <p><strong>State:</strong> <?php echo htmlspecialchars($row['state']); ?></p>

                            <!-- <div class="mt-3">
                              <?php if (!empty($row['lat']) && !empty($row['lng'])): ?>
                                <div class="mt-3">
                                    <h5 class="text-primary">Map View</h5>                                    

                                    <div id="googleMap" style="width: 100%; height: 400px;"></div>
                                </div>
                            <?php endif; ?>


                            </div> -->
                            <div class="mt-3">
                                <?php if (!empty($row['lat']) && !empty($row['lng'])): ?>
                                    <div class="mt-3">
                                    <h5 class="text-primary">Map View</h5>

                                    <div id="leafletMap" style="width: 100%; height: 400px;"></div>
                                    </div>
                                <?php endif; ?>
                                </div>

                            <p><strong>Posted by:</strong> <?php echo htmlspecialchars($row['uname']); ?></p>
                            <p><strong>Date:</strong> <?php echo date('d-m-Y', strtotime($row['date'])); ?></p>
                        </div>
                        </p>
            </div>
        </div>
            </div>
        </div>

         <!--	Footer   start-->
		<?php include("include/footer.php");?>
		<!--	Footer   start-->
        
        
        <!-- Scroll to top --> 
        <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a> 
        <!-- End Scroll To top --> 
    </div>
</div>
<!-- Wrapper End -->  



<!-- <script>
function initMap() {
    const location = {
        lat: <?php echo floatval($row['lat']); ?>,
        lng: <?php echo floatval($row['lng']); ?>
    };

    const map = new google.maps.Map(document.getElementById("googleMap"), {
        center: location,
        zoom: 15,
        mapTypeId: "roadmap"
    });

    const marker = new google.maps.Marker({
        position: location,
        map: map,
        title: "<?php echo htmlspecialchars($row['title']); ?>"
    });
}

// تشغيل الخريطة بعد تحميل الصفحة
google.maps.event.addDomListener(window, 'load', initMap);
</script> -->

<!-- تحميل مكتبة Google Maps -->
<!-- <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAVad_cmRNEP9p3hPvbeJDMDdNegGJfPfA&callback=initMap">
</script> -->

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const lat = <?php echo floatval($row['lat']); ?>;
    const lng = <?php echo floatval($row['lng']); ?>;
    const title = "<?php echo addslashes(htmlspecialchars($row['title'])); ?>";

    const map = L.map('leafletMap').setView([lat, lng], 15);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
      attribution: '&copy; <a href="https://carto.com/">CARTO</a>'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
      .bindPopup(title)
      .openPopup();
  });
</script>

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
<script src="js/custom.js"></script> 

</body>

</html>