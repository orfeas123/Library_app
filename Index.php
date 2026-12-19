<?php 
    
session_start();


  
?>




<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.6/dist/leaflet.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/Style.css" />
    <script type="importmap">
		  {"imports": {"leaflet": "https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.6/dist/leaflet.js"}}
	  </script>
  </head>
<body>
  <header>
      <h1>Municipal Library prototype</h1>
    </header>
    <div class="topnav">
      <?php if (isset($_SESSION['user_id'])): ?>
          <a href="dashboard.php">Dashboard</a>
          <a href="logout.php">Log out</a>
      <?php else: ?>
          <a href="login.php">Log In</a>
          <a href="register.php">Sign Up</a>
      <?php endif; ?>
    </div>
  <h2>Hello! We welcome you in our website for our Library. In here you can see and rent all the books we have in store for you online! Or if you want you can find us and rent them in person!  </h2>
  <div id="map" style="height: 400px"></div>
	<script type="module">

		import {LeafletMap, TileLayer, Marker, Circle, Polygon} from 'leaflet';

    
    // the map code goes here
    const map = new LeafletMap('map').setView([38.0564, 23.8050], 13);
    const tiles = new TileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		  maxZoom: 19,
		  attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
      
	  }).addTo(map);
    const marker = new Marker([38.0564, 23.8050]).addTo(map);
   
	</script>

</body>
</html>

