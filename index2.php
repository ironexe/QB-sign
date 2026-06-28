<?php
session_start();





$_SESSION['nom']=$_POST['nom'];

$image = imagecreatefromjpeg("Sign1.jpg");
$black = imagecolorallocate($image, 0, 0, 0);
$green = imagecolorallocate($image, 5, 108, 13);

if (isset($_POST['fct'])) {
  $fct = $_POST['fct'];
}

if (isset($_POST['nom'])) {
  $nom = $_POST['nom'];
}
if (isset($_POST['email'])) {
  $email = $_POST['email'];
}
if (isset($_POST['mfirst-part'])) {
  $mfp = $_POST['mfirst-part'];
}
if (isset($_POST['msecond-part'])) {
  $msp = $_POST['msecond-part'];
}
if (isset($_POST['mthird-part'])) {
  $mtp = $_POST['mthird-part'];
}
if (isset($_POST['tfirst-part'])) {
  $tfp = $_POST['tfirst-part'];
}
if (isset($_POST['tsecond-part'])) {
  $tsp = $_POST['tsecond-part'];
}
if (isset($_POST['tthird-part'])) {
  $ttp = $_POST['tthird-part'];
}

$adrs="Bloc 2, Timersit 86150 Ait Melloul - Maroc";
$site="www.qualitybean.ma";





imagettftext($image, 40, 0, 610, 44, $black, "fonts/gothicb.ttf", $nom);

imagettftext($image, 20, 0, 605, 85, $green, "fonts/Century Gothic.ttf", $fct);

imagettftext($image, 19, 0, 767, 175, $black, "fonts/Myriad Pro SemiExtended.otf", "+212  ".$tfp.' '.$tsp.' '.$ttp);
imagettftext($image, 19, 0, 767, 210, $black, "fonts/Myriad Pro SemiExtended.otf", "+212  ".$mfp.' '.$msp.' '.$mtp);

imagettftext($image, 20, 0, 767, 244, $black, "fonts/Myriad Pro SemiExtended.otf", $email);


imagejpeg($image, "sign.jpg", 100);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset=" ISO-8859-1">
    <link rel="icon" type="image/x-icon" href="qb.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ready</title>
  </head>
  
<style>
   body {
    margin: 50px;
    font-family: helvetica, sans-serif;
    
    
    

}

#wrap {
    margin: 20px auto;
    text-align: center;
}

.btn-slide, .btn-slide2 {
    position: relative;
    display: inline-block;
    height: 50px;
    width: 200px;
    line-height: 50px;
    padding: 0;
    border-radius: 50px;
    background: #fdfdfd;
    border: 2px solid #0099cc;
    margin: 10px;
    transition: .5s;
}

.btn-slide2 {
    border: 2px solid #efa666;
}

.btn-slide:hover {
    background-color: #0099cc;
}

.btn-slide2:hover {
    background-color: #efa666;
}

.btn-slide:hover span.circle, .btn-slide2:hover span.circle2 {
    left: 100%;
    margin-left: -45px;
    background-color: #fdfdfd;
    color: #0099cc;
}

.btn-slide2:hover span.circle2 {
    color: #efa666;
}

.btn-slide:hover span.title, .btn-slide2:hover span.title2 {
    left: 40px;
    opacity: 0;
}

.btn-slide:hover span.title-hover, .btn-slide2:hover span.title-hover2 {
    opacity: 1;
    left: 40px;
}

.btn-slide span.circle, .btn-slide2 span.circle2 {
    display: block;
    background-color: #0099cc;
    color: #fff;
    position: absolute;
    float: left;
    margin: 5px;
    line-height: 42px;
    height: 40px;
    width: 40px;
    top: 0;
    left: 0;
    transition: .5s;
    border-radius: 50%;
}

.btn-slide2 span.circle2 {
    background-color: #efa666;
}

.btn-slide span.title,
  .btn-slide span.title-hover, .btn-slide2 span.title2,
  .btn-slide2 span.title-hover2 {
    position: absolute;
    left: 70px;
    text-align: center;
    margin: 0 auto;
    font-size: 16px;
    font-weight: bold;
    color: #30abd5;
    transition: .5s;
}


.btn-slide2 span.title2,
  .btn-slide2 span.title-hover2 {
    color: #efa666;
    left: 80px;
  }

.btn-slide span.title-hover, .btn-slide2 span.title-hover2 {
    left: 80px;
    opacity: 0;
}

.btn-slide span.title-hover, .btn-slide2 span.title-hover2 {
    color: #fff;
}
</style>

<body>
<div id="wrap">

        
<a href="download.php" class="btn-slide2">
          <span class="circle2"><i class="fa fa-download"></i></span>
          <span class="title2">Télécharger</span>
          <span class="title-hover2">Cliquez here</span>
        </a>

        <a href="#" id="showImageLink" class="btn-slide">
          <span class="circle"></span>
          <span class="title"> Afficher Demo</span>
          <span class="title-hover">Cliquez ici</span>
        </a><br>



        <img  class="az" src="sign.jpg" height="200px" alt="Image" id="imageElement" style="display: none; border: 2px solid black;"">
<style>
  .az{
    margin-left:300px;
  }
</style>
        
</div>        
        <script>
            const showImageLink = document.getElementById('showImageLink');
            const imageElement = document.getElementById('imageElement');
            
            // Add a click event listener to the link
            showImageLink.addEventListener('click', function (event) {
              // Prevent the default link behavior (preventing the page from jumping to the top)
              event.preventDefault();
            
              // Toggle the visibility of the image element
              if (imageElement.style.display === 'none') {
                imageElement.style.display = 'block';
              } else {
                imageElement.style.display = 'none';
              }
            });
            function centerImage() {
  // Set the parent container (body) as a flex container
  document.body.style.display = 'flex';
  document.body.style.justifyContent = 'center';
  document.body.style.alignItems = 'center';
}
            </script>


</body>
</html>

