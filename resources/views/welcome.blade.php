<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="RtgQUack">
    <title>PaxmaP - interactive map for Pax Dei</title>


    <!-- Bootstrap core CSS -->
    <link href="/common/bootstrap.min.css" rel="stylesheet">
    <script src="/common/bootstrap.bundle.min.js"></script>


    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>

    <!-- Custom styles for this template -->
    <link href="/common/bs_custom.css" rel="stylesheet">

    <!-- Leaflet itself -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css"
        integrity="sha512-h9FcoyWjHcOcmEVkxOfTLnmZFWIH0iZhZT1H2TbOq55xssQGEJHEaIm+PgoUaZbRvQTNTluNOEfb1ZRy6D3BOw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"
        integrity="sha512-puJW3E/qXDqYp9IfhAI54BJEaWIfloJ7JWs7OeD5i6ruC9JZL1gERT1wjtwXFlh7CjE7ZJ+/vcRZRkIYIb6p4g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Make sure you put this AFTER Leaflet's CSS -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/leaflet.coordinates@0.1.5/dist/Leaflet.Coordinates-0.1.5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/leaflet.coordinates@0.1.5/dist/Leaflet.Coordinates-0.1.5.min.js"
        integrity="sha256-Jaj2z55V+5gSK7xYQC11oBfo4rM3SZcGKbTl9AItl9A=" crossorigin="anonymous"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/3.0.2/Control.FullScreen.min.css"
        integrity="sha512-icRYRbqvwyLFADCizHy+7d4vVNnzF92F0ADsgIlPU2eegXZJ9iHtF1BMi7xdgo1lSyd0nsyI5Lvxhhlxx7WxZg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/3.0.2/Control.FullScreen.min.js"
        integrity="sha512-G3uVfdWq1gdYQ0tfaN8APmD3UBQCv0Am3csZtRdaNbCBzNgh57yu7MhgrXozjeflGsRapDpBVdrKCQahT99p0Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/leaflet.featuregroup.subgroup@1.0.2/dist/leaflet.featuregroup.subgroup.min.js">
    </script>

    <link href='common/butterup.min.css' rel='stylesheet' />
    <script src='common/L.switchBasemap.js'></script>
    <link href='common/L.switchBasemap.css' rel='stylesheet' />
    <script>
        let loginmessage = '{!! Session::get('loginmessage') !!} ';
    </script>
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
</head>

<div class="wrapper">
    <!-- Sidebar -->
    <aside id="sidebar">
        <div class="h-100" id="sidebardiv">
            <nav class="navbar navbar-expand px-3 bg-secondary sticky-top">
                <button class="btn btn-sm" type="button" data-bs-theme="dark">
                    <i class="fa-solid fa-hammer pe-2"></i>
                </button>
                <p>&nbsp;</p>
                <div class="ml-auto">
                    <button class="btn btn-info btn-sm" type="button" data-bs-theme="dark" data-bs-toggle="modal"
                        data-bs-target="#helpModal">
                        <i class="fa-solid fa-circle-info"></i> Help</button>

                </div>
            </nav> <!-- Sidebar Navigation -->
            <div id="sidebar-content">
                <ul class="sidebar-nav" id="sidebarhistory">
                    <li class="sidebar-header">
                        <i class="fa-sharp fa-solid fa-clock-rotate-left"></i>
                        History
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link sidebar-link-small">---</a>
                    </li>
                </ul>
                <div id="addmarkerpane" class="addmarkerpane collapse">
                    <div class="panehead"><i class="fa-solid fa-location-dot"></i> <span class="mytext">add new
                            Bluebalibaf</span></div>
                    <div class="">
                        <form action="">
                            <textarea id="inputdescription" name="description" rows="2" placeholder="Optional description"></textarea>
                        </form>
                    </div>
                    <div class="panebottom d-flex justify-content-between">
                        <a href="#" class="active-links addmarkerpaneclose"><i class="fa-solid fa-xmark"></i>
                            cancel</a>
                        <a href="#" class="active-links addmarkerpanesave"><i class="fa-solid fa-plus"></i> save
                            marker</a>
                    </div>
                    <div class="panehelp">Click into the map, drag marker to his position, then click 'save marker'
                    </div>
                </div>
                <ul class="sidebar-nav" id="sidebarfilter">
                    <li class="sidebar-header">
                        <div class="d-flex justify-content-between">
                            <span><i class="fa-solid fa-filter"></i> Filter</span>
                            <span><a href="#" id="filter-show-all" class="active-links"><i
                                        class="fa-solid fa-circle"></i> show all</a></span>
                            <span><a href="#" id="filter-hide-all" class="active-links"><i
                                        class="fa-regular fa-circle"></i> hide all</a></span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </aside>
    <!-- Main Component -->
    <div class="main">
        <nav class="navbar navbar-expand px-1 bg-primary">
            <!-- Button for sidebar toggle -->
            <button class="btn btn-sm" type="button" data-bs-theme="dark" id="asidetoggle">
                <i class="fa-solid fa-bars pe-2"></i>
            </button>
            <a class="navbar-brand" href="#" id="asidetoggle2">PaxmaP</a>
            <div class="collapse navbar-collapse" id="navbarColor01">
                <ul class="navbar-nav mr-auto">
                    <!--
                    <li class="nav-item active">
                        <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                    //-->
                </ul>
                <a class="nav-link active" href="#" id="loginLink"">Login</a>
                <img src="https://cdn.discordapp.com/avatars/282246894787493889/016a09c75cc8d73a2b3d8e2ac6eef43b.png"
                    alt="Avatar" id="avatar" class="avatar d-none">
                <span id="navUsername" class="d-none"></span>
                <a class="nav-link active d-none" href="#" id="logoutLink"">Logout</a>
            </div>

        </nav>
        <main class="content">
            <div id="map"></div>
        </main>
        <footer class="mt-0 text-secondary">
            <p class="mb-0"><small><strong>&copy; 2024 by RtgQuack</strong> -All intellectual property and assets
                    related to <a href="https://playpaxdei.com/en-us" target="_blank" class="text-secondary">Pax Dei
                        game</a> are reserved by <a href="https://themainframe.com/en/" target="_blank"
                        class="text-secondary">MAINFRAME INDUSTRIES</a>. This site is fan-made and not affiliated with
                    Pax Dei game or MAINFRAME.</small></p>
        </footer>
    </div>
</div>



<!-- Bootstrap Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="loginform" action="#">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal"
                        aria-label="Close">X</button>
                </div>
                <div class="modal-body text-start bg-secondary">
                    <div>
                        <label for="loginusername" class="form-label mt-4">User Name</label>
                        <input type="text" class="form-control" name="loginusername" aria-describedby="emailHelp"
                            placeholder="Enter username" required>
                    </div>
                    <div>
                        <label for="loginpassword" class="form-label mt-4">Password</label>
                        <input type="password" class="form-control" name="loginpassword" placeholder="Password"
                            autocomplete="off" required>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <a href="/api/auth/discord" id="discord-login" class="btn"
                        style="background-color: #5865F2"><i class="fa-brands fa-discord"></i> Login with Discord</a>
                    <button type="submit" id="submit-login" class="btn btn-primary">Login</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">PaxmaP Help</h5>
                <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body bg-light text-dark">
                <h1>Map</h1>
                <p>Mouse to move map, Mousewheel to zoom-in and -out. Left side Fullscren-Switch, at the left bottom the map-switch.</p>
                <h1>Filter / History</h1>
                <p>Orange circles to toggle visibility of items. Last enabled item is added to the history. Click element in History to show it on map.</p>
                <h1>Add / Edit Marker</h1>
                <p>Add and Edit is available only if you're logged in. Then you may add markers by click the "+new" link right to a history item, to add a new location of this item.</p>
                <p>Doubleclick on item acitvates drag mode for repositioning. After releasing the mouse button, new location is stored.</p>
            </div>
        </div>
    </div>
</div>

<template id="tplhistoryheader">
    <li class="sidebar-header">
        <i class="fa-sharp fa-solid fa-clock-rotate-left"></i>
        History
    </li>
</template>

<template id="tplhistory">
    <li class="sidebar-item">
        <div class="d-flex justify-content-start">
            <a href="#" class="sidebar-link sidebar-link-small" data-pmap-slugt="" data-pmap-slug=""
                onClick="onFilterElemClick(event); return false;">Starcase</a>
            <a href="#" class="history-action active-links d-none" data-pmap-slugt="" data-pmap-slug=""
                onClick="onCreateMarker(event); return false;">
                <i class="fa-regular fa-plus filtericon"></i> new</a>
        </div>
    </li>
</template>

<template id="tplsidebarinner">
    <li class="sidebar-item">
        <a href="#" class="sidebar-link sidebar-link-small filterelem" data-pmap-slugt="" data-pmap-slug=""
            data-pmap-type="item"><i class="fa-regular fa-circle filtericon notactive"></i>&nbsp;<span
                class="sidebartext">Dungeon</span></a>
    </li>
</template>


<template id="tplsidebarouter">
    <li class="sidebar-item">
        <a href="#" class="sidebar-link collapsed filtergroup" data-pmap-slugt="" data-pmap-type="category"
            data-bs-toggle="collapse" data-bs-target="ctslug" aria-expanded="false" aria-controls="ctslug">
            <span class="sidebartext">Dungeons</span>&nbsp;
            <i class="fa-regular fa-circle filtericon notactive"></i>
        </a>
        <ul id="ctslug" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
        </ul>
    </li>
</template>

<script>
    // Open the modal on click of the Login link
    document.getElementById('loginLink').addEventListener('click', function() {
        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    });

    document.getElementById('asidetoggle').addEventListener('click', function() {
        document.querySelector("#sidebar").classList.toggle("collapsed");
    });
    document.getElementById('asidetoggle2').addEventListener('click', function() {
        document.querySelector("#sidebar").classList.toggle("collapsed");
    });
</script>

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





    ////////////////////////////////////////////////////////////////////////////
    // play araund
    ////////////////////////////////////////////////////////////////////////////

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

    //        layerGroup0.addTo(map);
    //       mySubGroup1.addTo(map);
    //        mySubGroup2.addTo(map);
    //        mySubGroup21.addTo(map);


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
        position: "topcenter",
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
<script src='common/butterup.min.js'></script>
<script src=" https://cdn.jsdelivr.net/npm/js-cookie@3.0.5/dist/js.cookie.min.js "></script>
<script src='common/map.js'></script>

</body>

</html>
