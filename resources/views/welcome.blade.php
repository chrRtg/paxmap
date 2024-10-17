<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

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
            background-color: #292929;
        }
        
        .leaflet-control-coordinates {
            color: #000000;
        }
    </style>

    <!-- Custom styles for this template -->
    <link href="/common/bs_custom.css" rel="stylesheet">

    <!-- Leaflet's CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@latest/dist/leaflet.css" crossorigin="" />

    <!-- Make sure you put this AFTER Leaflet's CSS -->
    <script src="https://unpkg.com/leaflet@latest/dist/leaflet.js"></script>
    <script src="https://mrmufflon.github.io/Leaflet.Coordinates/dist/Leaflet.Coordinates-0.1.3.src.js" charset="utf-8">
    </script>
    <link rel="stylesheet" href="https://mrmufflon.github.io/Leaflet.Coordinates/dist/Leaflet.Coordinates-0.1.3.css" />
    <script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
    <link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css'
        rel='stylesheet' />
    <script src='https://unpkg.com/leaflet.featuregroup.subgroup@1.0.2/dist/leaflet.featuregroup.subgroup-src.js'></script>
    <script src='common/L.switchBasemap.js'></script>
    <link href='common/L.switchBasemap.css' rel='stylesheet' />
</head>

<body class="d-flex h-100 text-center text-white bg-dark">
    <div class="cover-container d-flex w-100 h-100 px-0 py-0 mx-auto flex-column gap-0">
        <header class="mb-auto bg-primary px-3 py-0">
            <div>
                <h3 class="float-md-start mb-0">Pax maP</h3>
                <nav class="nav nav-masthead justify-content-center float-md-end py-0">
                    <a class="nav-link active" aria-current="page" href="/admin">Login</a>
                </nav>
            </div>
        </header>

        <div class="m-0 p-0" style="height: 100%; width: 100%; background-color: rgba(255,0,0,.1);">
            <div id="map"></div>
            <!--
            <div id="container">
                <button class="btn-mapgroup" data-map="ancien" data-item="layerGroup0">ALL</button>
                <button class="btn-mapgroup" data-map="ancien" data-item="mySubGroup1">Gruppe 1</button>
                <button class="btn-mapgroup" data-map="ancien" data-item="mySubGroup2">Gruppe 2</button>
                <button class="btn-mapgroup" data-map="ancien" data-item="mySubGroup21">Gruppe 3</button>
            </div>
            //-->
        </div>

        <footer class="mt-0 text-secondary">
            <p class="mb-0"><small><strong>&copy; 2024 by RtgQuack</strong> -All intellectual property and assets
                    related to <a href="https://playpaxdei.com/en-us" target="_blank" class="text-secondary">Pax Dei
                        game</a> are reserved by <a href="https://themainframe.com/en/" target="_blank"
                        class="text-secondary">MAINFRAME INDUSTRIES</a>. This site is fan-made and not affiliated with
                    Pax Dei game or MAINFRAME.</small></p>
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

        var xy = function(x, y) {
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
            transformation: new L.Transformation(1 / 16, 0, 1 / 16,
                0) // Compute a and c coefficients so that  tile 0/0/0 is from [0, 0] to [4096, 4096]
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
        }).setView([1, 1], 2);


        // array with basemaps is in the format understood by L.basemapsSwitcher
        const basemaps = [
            {
                layer: L.tileLayer('map_tiles/ancien/{z}/{x}/{y}.png', {}).addTo(map), //DEFAULT MAP
                icon: './map_tiles/64/pd_ancien.png',
                name: 'Ancien'
            },
            {
                layer: L.tileLayer('map_tiles/kerys/{z}/{x}/{y}.png', {}),
                icon: './map_tiles/64/pd_kerys.png',
                name: 'Kerys'
            },
            {
                layer: L.tileLayer('map_tiles/inis-gallia/{z}/{x}/{y}.png', {}),
                icon: './map_tiles/64/pd_inis-gallia.png',
                name: 'Inis Gallia'
            },
            {
                layer: L.tileLayer('map_tiles/merrie/{z}/{x}/{y}.png', {}),
                icon: './map_tiles/64/pd_merrie.png',
                name: 'Merrie'
            },
            {
                layer: L.tileLayer('map_tiles/lyonesse/{z}/{x}/{y}.png', {}),
                icon: './map_tiles/64/pd_lyonesse.png',
                name: 'Lyonesse'
            }
        ];

        // create object to store map  locations
        var mapdata = new Object();

        mapdata.maps = new Object();
        basemaps.forEach((mapname) => {
            mapdata.maps[mapname.name] = new Object();
            mapdata.maps[mapname.name]['locations'] = new Object();
        });
        // console.log(mapdata);

        // array with basemaps is in the format understood by L.basemapsSwitcher
        // https://github.com/clavijojuan/L.switchBasemap
        new L.basemapsSwitcher(basemaps, {
            position: 'bottomleft'
        }).addTo(map);


        
        // create object to store map  locations
        var mapobjectcategories = new Object();

        fetch('/api/categories')
            .then(response => response.json())
            .then(data => {
                console.log(data);
                for (let key in data) {
                    var c_slug = reduceString(data[key].cat_slug);
                    var ct_slug = reduceString(data[key].cattype_slug);

                    // >>> create category and subcategories in mapobjectcategories
                    // category type in object?
                    if(! mapobjectcategories.hasOwnProperty(ct_slug)) {
                        mapobjectcategories[ct_slug] = {slug: ct_slug, name: data[key].catype_name};
                        mapobjectcategories[ct_slug]['categories'] = new Object();
                    }
                    if(! mapobjectcategories[ct_slug]['categories'].hasOwnProperty(c_slug)) {
                        mapobjectcategories[ct_slug]['categories'][c_slug] = {slug: c_slug, name: data[key].cat_name};
                    }

                    // >>> create for each map object category-type and category and add layers for the locations
                    // foreach(map)
                    //     if(! mapobjectcategories.hasOwnProperty(ct_slug)) {
                    //         mapobjectcategories[ct_slug] = new Object();
                    //         mapobjectcategories[ct_slug]['categories'] = new Object();
                    //         mapobjectcategories[ct_slug]['layer'] = L.layerGroup();
                    //     }
                    //     if(! mapobjectcategories[ct_slug]['categories'].hasOwnProperty(c_slug)) {
                    //         mapobjectcategories[ct_slug]['categories'][c_slug] = new Object();
                    //         mapobjectcategories[ct_slug]['categories']['layer'] = L.layerGroup();
                    //     }
                    // }

                    //console.log(key, data[key]);
                }   
                console.log(mapobjectcategories);
            })
            .catch(error => {
                console.error('Error fetching categories:', error);
            });

        
        ////////////////////////////////////////////////////////////////////////////
        // play araund
        ////////////////////////////////////////////////////////////////////////////
        map.addEventListener("basemapChange", function(event) {
            console.log('switched to another map');
            console.log(event);
        });

        // Creating markers
        var mk11 = new L.Marker([100, 100]);
        var mk12 = new L.Marker([130, 130]);

        var mk21 = new L.Marker([1000, 1000]);
        var mk22 = new L.Marker([1300, 1300]);

        var mk31 = new L.Marker([3000, 3000]);
        var mk32 = new L.Marker([3300, 3300]);


        //
        // Layers
        //  1. map
        //  2. Category Groups (minables, dungeons, fruits)
        //  3. Categorys (datura, lv2 dungeon, iron ore)
        //  4. Items
        //

        // Creating layer group
        var layerGroup0 = L.layerGroup();

        var layerGroup1 = L.layerGroup();
        layerGroup1.id = 'layerGroup1';
        var layerGroup2 = L.layerGroup();
        layerGroup2.id = 'layerGroup2';
        var layerGroup3 = L.layerGroup();
        layerGroup3.id = 'layerGroup3';

        mySubGroup1 = L.featureGroup.subGroup(layerGroup0, [mk11, mk12]);
        mySubGroup2 = L.featureGroup.subGroup(layerGroup0, [mk21, mk22]);
        mySubGroup21 = L.featureGroup.subGroup(mySubGroup2, [mk31, mk32]);

        layerGroup0.addTo(map);
        mySubGroup1.addTo(map);
        mySubGroup2.addTo(map);
        mySubGroup21.addTo(map);


        const mapgroup_buttons = document.querySelectorAll(".btn-mapgroup");
        mapgroup_buttons.forEach(function(button) {
            button.addEventListener("click", function(evt) {
                var layername = evt.target.getAttribute("data-item");
                var layerobj = window[evt.target.getAttribute("data-item")];
                if (map.hasLayer(layerobj)) {
                    evt.target.classList.remove('selected');
                    map.removeLayer(layerobj);
                } else {
                    map.addLayer(layerobj);
                    evt.target.classList.add('selected');
                }
            });
        });

        ////////////////////////////////////////////////////////////////////////////
        // Adapted from leaflet-rastercoords example
        // https://commenthol.github.io/leaflet-rastercoords/
        ////////////////////////////////////////////////////////////////////////////

        // add layer control object
        // L.control.layers({}, {
        // 	'Polygon': layerPolygon(map), // no longer need for rc, using xy conversion instead
        // 	'Countries': layerCountries(map),
        // 	'Bounds': layerBounds(map, img),
        // 	'Info': layerGeo(map)
        // }, {
        // 	collapsed: false
        // }).addTo(map)

        // /**
        //  * layer with markers
        //  */
        // function layerBounds(map, img) {
        // 	// set marker at the image bound edges
        // 	var layerBounds = L.layerGroup([
        // 		L.marker(xy([0, 0])).bindPopup('[0,0]'), // Just use xy conversion instead of rc.unproject
        // 		L.marker(xy(img)).bindPopup(JSON.stringify(img)) // Just use xy conversion instead of rc.unproject
        // 	])
        // 	map.addLayer(layerBounds)

        // 	// set markers on click events in the map
        // 	map.on('click', function (event) {
        // 		// to obtain raster coordinates from the map use `project` => no longer needed!
        // 		var coord = event.latlng;
        // 		// to set a marker, ... in raster coordinates in the map use `unproject` => no longer needed!
        // 		var marker = L.marker(coord)
        // 			.addTo(layerBounds)
        // 		marker.bindPopup(coord.toString() + "<br />x: " + coord.lng + "<br />y: " + coord.lat)
        // 			.openPopup()
        // 	})

        // 	return layerBounds
        // }


        ////////////////////////////////////////////////////////////////////////////
        // Using Leaflet.Coordinates plugin at https://github.com/MrMufflon/Leaflet.Coordinates
        // As done in https://stackoverflow.com/questions/34638887/leaflet-custom-coordinates-on-image
        ////////////////////////////////////////////////////////////////////////////

        // Patch first to avoid longitude wrapping.
        L.Control.Coordinates.include({
            _update: function(evt) {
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
            position: "topleft",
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


        function reduceString(str) {
            return (str.toLowerCase().replace(/[^a-z]/g, ''));
        }
    </script>

</body>

</html>
