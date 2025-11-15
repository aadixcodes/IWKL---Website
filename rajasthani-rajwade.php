<!doctype html>
<html>
<head>
<meta charset="UTF-8">	
<meta name="viewport" content="width=device-width, initial-scale=1">

	
<title>IWKL</title>	
	


<link rel= "icon" href="images/favicon.png" type="image/ico"  />
<link rel= "SHORTCUT ICON" href="images/favicon.png" />
<link rel="apple-touch-icon" href="images/favicon.png" alt="Touch icon">	
	
	
	
	
	
<script type="text/javascript">
<!--
function toggle_visibility(id) {
var x = document.getElementById(id);
if (x.style.display === "block") {
x.style.display = "none";
} else {
x.style.display = "block";
}
} //-->
</script>	
		
	
	
	
<!-- Sticky Header -->
<script src="js/classie.js"></script>
<script>
function init() {
window.addEventListener('scroll', function(e){
var distanceY = window.pageYOffset || document.documentElement.scrollTop,
shrinkOn = 50,
header = document.querySelector("header");
if (distanceY > shrinkOn) {
classie.add(header,"darker");
} else {
if (classie.has(header,"darker")) {
classie.remove(header,"darker");
}
}
});
}
window.onload = init();
</script>
<!-- Sticky Header -->
		
<!-- Banner Script Starts -->
<link href="slider/prrple.slider.css" rel="stylesheet" type="text/css">
<link href="slider/styles.css" rel="stylesheet" type="text/css" />
<script src="slider/jquery.touchSwipe.1.6.min.js"></script>
<script src="slider/jquery.1.11.1.min.js"></script>
<script src="slider/prrple.slider.js"></script>
<script src="slider/scripts.js"></script>
<!-- Banner Script Starts -->	
	



<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link rel="stylesheet" href="css/lightbox-new.css">

	
<link href="css/menu.css" rel="stylesheet" type="text/css" />	
<link href="css/custom.css" rel="stylesheet" type="text/css" />
<link href="css/custom-responsive.css" rel="stylesheet" type="text/css" />		
		
	
	
</head>

<body>
	
	
<!-- Header -->			
<?php include 'header.php';?>	
<!-- Header -->				
	
	
	
	
<div class="header-gap"></div>	
	
	
	
	
	
	
<!-- Inside Banner -->
<div class="inside-banner">
<div class="grid-1280">
<div class="row">

<div class="col-1-of-1">
<h2 class="page-title">Rajasthani Rajwade</h2>
</div>


</div>
</div>
</div>
<!-- Inside Banner -->	
	
	
	
	


	
<!-- Inside Content Area -->
<div class="inside-content-area">
<div class="grid-1280">
<div class="row">

<div class="col-1-of-1">

<h3>Rajasthani Rajwade: Empowering Women in Kabaddi</h3>

<p>In the heart of Rajasthan, amidst the arid landscapes and vibrant culture, emerges a formidable force in the realm of sports—the Rajasthani Rajwade, a pioneering team in the Indian Women's Kabaddi League. Representing the rich heritage and indomitable spirit of Rajasthan, this team stands as a beacon of empowerment and athleticism for women across the state and beyond.</p>

<strong>A Legacy of Strength and Skill</strong>
<p>The Rajasthani Rajwade embodies the essence of kabaddi—a sport deeply rooted in Indian tradition, requiring agility, strength, and strategic prowess. This team, comprising talented athletes from diverse backgrounds within Rajasthan, showcases the state's commitment to nurturing sporting talent and promoting gender equality in sports.</p>

<strong>Trailblazing in the Indian Women's Kabaddi League</strong>
<p>As participants in the Indian Women's Kabaddi League, the Rajasthani Rajwade have consistently demonstrated their mettle on the mat. They have captured hearts and headlines alike with their thrilling performances and unwavering determination. Their journey is not just about winning matches but also about breaking stereotypes and inspiring young girls to dream big in sports.</p>

<strong>The Spirit of Rajasthan</strong>

<p>Rajasthan, known for its valorous history and cultural richness, lends its spirit to the Rajasthani Rajwade. The team's name, Rajwade, resonates with the ethos of Rajasthan's noble lineage and warrior traditions, symbolizing courage, resilience, and a never-say-die attitude—qualities that define both the team and its players.</p>

<strong>Championing Women's Sports</strong>
<p>Beyond the realm of kabaddi, the Rajasthani Rajwade are ambassadors for women's sports empowerment. They encourage grassroots participation, conduct outreach programs, and engage with communities to foster a culture of sportsmanship and inclusion. Their efforts extend beyond the mat, contributing to the broader movement of promoting women in sports across India.</p>

<strong>Looking Ahead</strong>
<p>As the Rajasthani Rajwade continue to evolve and excel, their journey serves as an inspiration for future generations of athletes. With each match, they rewrite the narrative of women in sports, proving that with determination and opportunity, women can achieve greatness in any field.</p>
<p>In conclusion, the Rajasthani Rajwade of the Indian Women's Kabaddi League epitomize the spirit of Rajasthan—bold, resilient, and unstoppable. They are not just athletes but also torchbearers of change, blazing a trail towards a future where women's sports are celebrated and revered across the nation.</p>


</div>


</div>
</div>
</div>
<!-- Inside Content Area -->	
	




































<!-- Footer -->			
<?php include 'footer.php';?>	
<!-- Footer -->					
	
	
	
	
	
	
	
	
	
	
	
	
<div class='scrolltop'><div class='scroll icon'><a href="#"><span>&nbsp;</span></a></div></div>
	
	
	

<script type="text/javascript">
<!--
$(window).scroll(function() {
if ($(this).scrollTop() > 50 ) {
$('.scrolltop:hidden').stop(true, true).fadeIn();
} else {
$('.scrolltop').stop(true, true).fadeOut();
}
});
$(function(){$(".scroll").click(function(){$("html,body").animate({scrollTop:$(".thetop").offset().top},"1000");return false})})	
//-->
</script>		
		
	
	
	
	
	
<script>
function myFunction2(x) {x.classList.toggle("change");}	
</script>		

	
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
	easing: 'ease-in-out-sine'
  });
  setInterval(addItem, 300);
  var itemsCounter = 1;
  var container = document.getElementById('aos-demo');
  function addItem () {
	if (itemsCounter > 42) return;
	var item = document.createElement('div');
	item.classList.add('aos-item');
	item.setAttribute('data-aos', 'fade-up');
	item.innerHTML = '<div class="aos-item__inner"><h3>' + itemsCounter + '</h3></div>';
	container.appendChild(item);
	itemsCounter++;
  }
</script>			


</body>
</html>
