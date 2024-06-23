<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  class="h-100">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>PaxmaP - interactive map for Pax Dei</title>
   

    <!-- Bootstrap core CSS -->
<link href="/common/bootstrap_slate.min.css" rel="stylesheet">
<meta name="theme-color" content="#7952b3">
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }

	  #map {
        width: 100%;
        height: 100%;
		background-color:#292929; 
    }	  
    </style>
    
    <!-- Custom styles for this template -->
    <link href="/common/bs_custom.css" rel="stylesheet">

	<!-- Leaflet's CSS -->
	<link rel="stylesheet" href="https://unpkg.com/leaflet@latest/dist/leaflet.css" crossorigin="" />

	<!-- Make sure you put this AFTER Leaflet's CSS -->
	<script src="https://unpkg.com/leaflet@latest/dist/leaflet.js"></script>
	<script src="https://commenthol.github.io/leaflet-rastercoords/example/geojson.js"></script>
	<script src="https://mrmufflon.github.io/Leaflet.Coordinates/dist/Leaflet.Coordinates-0.1.3.src.js" charset="utf-8"></script>
	<link rel="stylesheet" href="https://mrmufflon.github.io/Leaflet.Coordinates/dist/Leaflet.Coordinates-0.1.3.css" />
	<script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
	<link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css' rel='stylesheet' />
	<script src='common/L.switchBasemap.js'></script>
	<link href='common/L.switchBasemap.css' rel='stylesheet' />	
  </head>
  <body class="d-flex h-100 text-center text-white bg-dark">
    
<div class="cover-container d-flex w-100 h-100 p-3 mx-auto flex-column gap-3">
  <header class="mb-auto">
    <div>
      <h3 class="float-md-start mb-0">Pax maP</h3>
      <nav class="nav nav-masthead justify-content-center float-md-end">
        <a class="nav-link active" aria-current="page" href="#">Login</a>
      </nav>
    </div>
  </header>

  <div class="m-0 p-0" style="height: 100%; width: 100%; background-color: rgba(255,0,0,.1);">
	<div id="map"></div>
	<div id="container"></div>
  </div>

  <footer class="mt-1 text-secondary">
    <p class="mb-0"><strong>&copy; 2024 by RtgQuack</strong> -<small>All intellectual property and assets related to <a href="https://playpaxdei.com/en-us" target="_blank" class="text-secondary">Pax Dei game</a> are reserved by <a href="https://themainframe.com/en/" target="_blank" class="text-secondary">MAINFRAME INDUSTRIES</a>. This site is fan-made and not affiliated with Pax Dei game or MAINFRAME.</small></p>
  </footer>
</div>


<script>
	////////////////////////////////////////////////////////////////////////////
	// BASE Source https://github.com/commenthol/leaflet-rastercoords
	//
	// Conversion from (x, y) raster image coordinates to equivalent of latLng
	// Taken from Leaflet tutorial "Non-geographical maps"
	// http://leafletjs.com/examples/crs-simple/crs-simple.html
	////////////////////////////////////////////////////////////////////////////
	var yx = L.latLng;

	var xy = function (x, y) {
		if (L.Util.isArray(x)) { // When doing xy([x, y]);
			return yx(x[1], x[0]);
		}
		return yx(y, x); // When doing xy(x, y);
	};


	var minZoom = 1;
	var maxZoom = 6;
	var img = [
		4096,
		4096
	];

	/**
	 * Tile 0/0/0 is 256 x 256 px, and so are all other tiles.
	 * See https://stackoverflow.com/questions/34638887/leaflet-custom-coordinates-on-image
	 * http://leafletjs.com/reference-1.0.3.html#transformation
	 * 256 px * 2^4 = 4096 px
	 */

	L.CRS.MySimple = L.extend({}, L.CRS.Simple, {
		//                      coefficients: a      b    c     d
		transformation: new L.Transformation(1 / 16, 0, 1 / 16, 0) // Compute a and c coefficients so that  tile 0/0/0 is from [0, 0] to [4096, 4096]
	});

	var bounds = L.latLngBounds([
		xy(0, 0),
		xy(img)
	]);

	var map = L.map("map", {
		crs: L.CRS.MySimple, // http://leafletjs.com/reference-1.0.3.html#map-crs
		fullscreenControl: true,
		maxBounds: bounds,
		minZoom: minZoom,
		maxZoom: maxZoom
	}).setView([2048, 2048], 1);

	// https://github.com/clavijojuan/L.switchBasemap
	new L.basemapsSwitcher([
		{
			layer: L.tileLayer('map_tiles/ancien/{z}/{x}/{y}.png', {
			}).addTo(map), //DEFAULT MAP
			icon: './map_tiles/64/pd_ancien.png',
			name: 'Ancien'
		},
		{
			layer: L.tileLayer('map_tiles/kerys/{z}/{x}/{y}.png', {
			}),
			icon: './map_tiles/64/pd_kerys.png',
			name: 'Kerys'
		},
		{
			layer: L.tileLayer('map_tiles/inis-gallia/{z}/{x}/{y}.png', {
			}),
			icon: './map_tiles/64/pd_inis-gallia.png',
			name: 'Inis Gallia'
		},
		{
			layer: L.tileLayer('map_tiles/merrie/{z}/{x}/{y}.png', {
			}),
			icon: './map_tiles/64/pd_merrie.png',
			name: 'Merrie'
		},
		{
			layer: L.tileLayer('map_tiles/lyonesse/{z}/{x}/{y}.png', {
				attribution: '©2023-2024 Mainframe Industries, all rights reserved. Pax Dei is protected through EU and international trademark registrations of Mainframe Industries'
			}),
			icon: './map_tiles/64/pd_lyonesse.png',
			name: 'Lyonesse'
		}
	], { position: 'bottomleft' }).addTo(map);



	////////////////////////////////////////////////////////////////////////////
	// play araund
	////////////////////////////////////////////////////////////////////////////
	map.addEventListener("basemapChange", function (event) {
		console.log('switched to another map');
		console.log(event);
	});


	////////////////////////////////////////////////////////////////////////////
	// FlyTo
	////////////////////////////////////////////////////////////////////////////

	// var fly1 = document.getElementById("fly1");
	// var fly2 = document.getElementById("fly2");
	var container = document.getElementById("container");

	// fly1.addEventListener("click", function (event) {
	// 	event.preventDefault();
	// 	map.flyTo(xy(0, 0));
	// });

	// fly2.addEventListener("click", function (event) {
	// 	event.preventDefault();
	// 	map.flyTo(xy(img));
	// });


	////////////////////////////////////////////////////////////////////////////
	// Adapted from leaflet-rastercoords example
	// https://commenthol.github.io/leaflet-rastercoords/
	////////////////////////////////////////////////////////////////////////////

	// add layer control object
	L.control.layers({}, {
		'Polygon': layerPolygon(map), // no longer need for rc, using xy conversion instead
		'Countries': layerCountries(map),
		'Bounds': layerBounds(map, img),
		'Info': layerGeo(map)
	}, {
		collapsed: false
	}).addTo(map)

	/**
	 * layer with markers
	 */
	function layerBounds(map, img) {
		// set marker at the image bound edges
		var layerBounds = L.layerGroup([
			L.marker(xy([0, 0])).bindPopup('[0,0]'), // Just use xy conversion instead of rc.unproject
			L.marker(xy(img)).bindPopup(JSON.stringify(img)) // Just use xy conversion instead of rc.unproject
		])
		map.addLayer(layerBounds)

		// set markers on click events in the map
		map.on('click', function (event) {
			// to obtain raster coordinates from the map use `project` => no longer needed!
			var coord = event.latlng;
			// to set a marker, ... in raster coordinates in the map use `unproject` => no longer needed!
			var marker = L.marker(coord)
				.addTo(layerBounds)
			marker.bindPopup(coord.toString() + "<br />x: " + coord.lng + "<br />y: " + coord.lat)
				.openPopup()
		})

		return layerBounds
	}

	/**
	 * layer using geoJson data for countries adding a circle marker
	 */
	function layerCountries(map) {
		var layerCountries = L.geoJson(window.countries, {
			// correctly map the geojson coordinates on the image
			coordsToLatLng: function (coords) {
				return xy(coords) // Just use xy conversion instead of rc.unproject
			},
			// add a popup content to the marker
			onEachFeature: function (feature, layer) {
				if (feature.properties && feature.properties.name) {
					layer.bindPopup(feature.properties.name)

					//////////////////////////////////////////////////////////////
					// Add a flyTo button
					//////////////////////////////////////////////////////////////
					var button = document.createElement("button");

					button.innerHTML = feature.properties.name;
					button.addEventListener("click", function (event) {
						event.preventDefault();
						//map.flyTo(layer.getLatLng(), 5); // This works obviously, but just to demonstrate use of xy conversion:
						map.flyTo(xy(feature.geometry.coordinates), 5);

						map.once("moveend", function () {
							layer.openPopup();
						});
					});

					container.appendChild(button);

					//////////////////////////////////////////////////////////////

				}
			},
			pointToLayer: function (feature, latlng) {
				return L.circleMarker(latlng, {
					radius: 8,
					fillColor: '#800080',
					color: '#D107D1',
					weight: 1,
					opacity: 1,
					fillOpacity: 0.8
				})
			}
		})
		map.addLayer(layerCountries)
		return layerCountries
	}

	/**
	 * layer with red markers
	 */
	function layerGeo(map) {
		var imgDir = 'https://commenthol.github.io/leaflet-rastercoords/example/images/'
		var redMarker = L.icon({
			iconUrl: imgDir + 'marker-icon-red.png',
			iconRetinaUrl: imgDir + 'marker-icon-red-2x.png',
			iconSize: [25, 41],
			iconAnchor: [12, 41],
			popupAnchor: [-0, -31],
			shadowUrl: imgDir + 'marker-shadow.png',
			shadowSize: [41, 41],
			shadowAnchor: [14, 41]
		})
		var layerGeo = L.geoJson(window.geoInfo, {
			// correctly map the geojson coordinates on the image
			coordsToLatLng: function (coords) {
				return xy(coords) // Just use xy conversion instead of rc.unproject
			},
			// add a popup content to the marker
			onEachFeature: function (feature, layer) {
				if (feature.properties && feature.properties.name) {
					layer.bindPopup(feature.properties.name)
				}
			},
			pointToLayer: function (feature, latlng) {
				return L.marker(latlng, {
					icon: redMarker
				})
			}
		})
		map.addLayer(layerGeo)
		return layerGeo
	}

	/**
	 * layer drawing a polygon
	 */
	function layerPolygon(map, rc) {
		var points = window.polygon.map(function (point) {
			return xy(point.x, point.y) // Just use xy conversion instead of rc.unproject
		})
		var layerPolygon = L.polygon([points])
		map.addLayer(layerPolygon)
		return layerPolygon
	}


	////////////////////////////////////////////////////////////////////////////
	// Using Leaflet.Coordinates plugin at https://github.com/MrMufflon/Leaflet.Coordinates
	// As done in https://stackoverflow.com/questions/34638887/leaflet-custom-coordinates-on-image
	////////////////////////////////////////////////////////////////////////////

	// Patch first to avoid longitude wrapping.
	L.Control.Coordinates.include({
		_update: function (evt) {
			var pos = evt.latlng,
				opts = this.options;
			if (pos) {
				//pos = pos.wrap(); // Remove that instruction.
				this._currentPos = pos;
				this._inputY.value = L.NumberFormatter.round(pos.lat, opts.decimals, opts.decimalSeperator);
				this._inputX.value = L.NumberFormatter.round(pos.lng, opts.decimals, opts.decimalSeperator);
				this._label.innerHTML = this._createCoordinateLabel(pos);
			}
		}
	});

	L.control.coordinates({
		position: "bottomleft",
		decimals: 0, //optional default 4
		decimalSeperator: ".", //optional default "."
		labelTemplateLat: "Y: {y}", //optional default "Lat: {y}"
		labelTemplateLng: "X: {x}", //optional default "Lng: {x}"
		enableUserInput: true, //optional default true
		useDMS: false, //optional default false
		useLatLngOrder: false, //ordering of labels, default false-> lng-lat
		markerType: L.marker, //optional default L.marker
		markerProps: {} //optional default {}
	}).addTo(map);
</script>

  </body>
</html>
