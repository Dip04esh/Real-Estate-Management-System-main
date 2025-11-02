<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="Real Estate PHP">
<meta name="keywords" content="">
<meta name="author" content="Unicoder">
<link rel="shortcut icon" href="images/favicon.ico">
<link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
<link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="css/layerslider.css">
<link rel="stylesheet" type="text/css" href="css/color.css" id="color-change">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
<link rel="stylesheet" type="text/css" href="css/style.css">
<title>Real Estate PHP</title>
</head>
<body>

<div id="page-wrapper">
    <div class="row"> 
        <?php include("include/header.php");?>

        <div class="banner-full-row page-banner" style="background-image:url('images/breadcromb.jpg');">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="page-name float-left text-white text-uppercase mt-1 mb-0"><b>Property Detail</b></h2>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="breadcrumb" class="float-left float-md-right">
                            <ol class="breadcrumb bg-transparent m-0 p-0">
                                <li class="breadcrumb-item text-white"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Property Detail</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="full-row">
            <div class="container">
                <div class="row">
                    <?php
                        $id=$_REQUEST['pid']; 
                        $query=mysqli_query($con,"SELECT property.*, user.* FROM `property`,`user` WHERE property.uid=user.uid and pid='$id'");
                        while($row=mysqli_fetch_array($query))
                        {
                    ?>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-md-12">
                                <div id="single-property" style="width:1200px; height:700px; margin:30px auto 50px;"> 
                                    <div class="ls-slide"><img width="1920" height="1080" src="admin/property/<?php echo $row['18'];?>" class="ls-bg" alt="" /></div>
                                    <div class="ls-slide"><img width="1920" height="1080" src="admin/property/<?php echo $row['19'];?>" class="ls-bg" alt="" /></div>
                                    <div class="ls-slide"><img width="1920" height="1080" src="admin/property/<?php echo $row['20'];?>" class="ls-bg" alt="" /></div>
                                    <div class="ls-slide"><img width="1920" height="1080" src="admin/property/<?php echo $row['21'];?>" class="ls-bg" alt="" /></div>
                                    <div class="ls-slide"><img width="1920" height="1080" src="admin/property/<?php echo $row['22'];?>" class="ls-bg" alt="" /></div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="bg-success d-table px-3 py-2 rounded text-white text-capitalize">For <?php echo $row['5'];?></div>
                                <h5 class="mt-2 text-secondary text-capitalize"><?php echo $row['1'];?></h5>
                                <span class="mb-sm-20 d-block text-capitalize">
                                  <i class="fas fa-map-marker-alt text-success font-12"></i> &nbsp;<?php echo $row['14'];?>
                                </span>

                                <!-- 🧠 AI Location Insights Section -->
                                <div class="card shadow-sm border-0 mt-3">
                                  <div class="card-body">
                                    <h5 class="text-primary mb-3">
                                      <i class="fas fa-robot"></i> AI Location Insights
                                    </h5>
                                    <div class="input-group mb-2">
                                      <input type="text" id="aiLocationInput" class="form-control"
                                             placeholder="Enter location (e.g. Dehradun, Uttarakhand)"
                                             value="<?php echo $row['14']; ?>">
                                      <button id="aiFetchBtn" class="btn btn-outline-success">Analyze</button>
                                    </div>
                                    <div id="aiResult" class="p-2 bg-light rounded small text-secondary">
                                      💬 Enter a location and click <b>Analyze</b> to see AI-powered info.
                                    </div>
                                  </div>
                                </div>
                                <!-- 🧠 End AI Section -->
                            </div>

                            <div class="col-md-6">
                                <div class="text-success text-left h5 my-2 text-md-right">$<?php echo $row['13'];?></div>
                                <div class="text-left text-md-right">Price</div>
                            </div>
                        </div>

                        <div class="property-details">
                            <div class="bg-gray property-quantity px-4 pt-4 w-100">
                                <ul>
                                    <li><span class="text-secondary"><?php echo $row['12'];?></span> Sqft</li>
                                    <li><span class="text-secondary"><?php echo $row['6'];?></span> Bedroom</li>
                                    <li><span class="text-secondary"><?php echo $row['7'];?></span> Bathroom</li>
                                    <li><span class="text-secondary"><?php echo $row['8'];?></span> Balcony</li>
                                    <li><span class="text-secondary"><?php echo $row['10'];?></span> Hall</li>
                                    <li><span class="text-secondary"><?php echo $row['9'];?></span> Kitchen</li>
                                </ul>
                            </div>
                            <h4 class="text-secondary my-4">Description</h4>
                            <p><?php echo $row['2'];?></p>

                            <!-- The rest of your property details remain unchanged -->
                            ...
                        </div>
                    </div>
                    <?php } ?>

                    <div class="col-lg-4">
                        <!-- Sidebar content unchanged -->
                        ...
                    </div>
                </div>
            </div>
        </div>

        <?php include("include/footer.php");?>

        <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a> 
    </div>
</div>

<script src="js/jquery.min.js"></script> 
<script src="js/greensock.js"></script> 
<script src="js/layerslider.transitions.js"></script> 
<script src="js/layerslider.kreaturamedia.jquery.js"></script> 
<script src="js/popper.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/owl.carousel.min.js"></script> 
<script src="js/custom.js"></script> 

<!-- 🧠 AI Integration Script -->
<script>
document.getElementById('aiFetchBtn').addEventListener('click', async () => {
  const loc = document.getElementById('aiLocationInput').value.trim();
  const resBox = document.getElementById('aiResult');
  if (!loc) {
    resBox.textContent = '⚠️ Please enter a location.';
    return;
  }
  resBox.innerHTML = '<em>⏳ Fetching AI insights...</em>';

  try {
    const res = await fetch('ai_location.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'location=' + encodeURIComponent(loc)
    });
    const data = await res.json();
    resBox.textContent = data.text || 'No response received.';
  } catch (err) {
    resBox.textContent = 'Error fetching AI insights.';
  }
});
</script>
<!-- AI Insights Section -->
<div class="card mt-3 shadow-sm border-0">
  <div class="card-body">
    <h5 class="card-title text-primary mb-3">
      <i class="bi bi-lightbulb"></i> AI Location Insights
    </h5>
    <div class="input-group mb-2">
      <input type="text" id="aiLocationInput" class="form-control" 
             placeholder="Enter location (e.g. Dehradun, Uttarakhand)"
             value="<?php echo $row['14']; ?>">
      <button id="aiFetchBtn" class="btn btn-outline-primary">Analyze</button>
    </div>
    <div id="aiResult" class="text-secondary small p-2 bg-light rounded">
      💬 Enter a location and click <b>Analyze</b> to get AI insights.
    </div>
  </div>
</div>

<script>
document.getElementById('aiFetchBtn').addEventListener('click', async () => {
  const loc = document.getElementById('aiLocationInput').value.trim();
  const resBox = document.getElementById('aiResult');
  if (!loc) {
    resBox.textContent = '⚠️ Please enter a location.';
    return;
  }
  resBox.innerHTML = '<em>⏳ Fetching AI insights...</em>';

  try {
    const res = await fetch('ai_location_gemini.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'location=' + encodeURIComponent(loc)
    });
    const data = await res.json();
    resBox.textContent = data.text || 'No response received.';
  } catch (err) {
    resBox.textContent = '❌ Error fetching AI insights.';
  }
});
</script>

</body>
</html>
