
var mapdata = new Object(); // create mapdata object to store map locations in layers
var currentmapname = 'ancien';
var prevmapname = '';
var maplist = [];
var currentserver = 0;
var serverlist = [];
var usermapsettings = new Object(); // data structure to keep per map last position, zoom, filters and more - to be persisted in a cookie

let user_is_loggedin = false;
let userprofile = null;
let currentclan = localStorage.getItem('clan') || null; // current clan of the user, if logged in
let currentlocationscope =  localStorage.getItem('locationscope') || 'all'; // current location-scope - all/clan/user
let language = 'fr';
const languages = {
    'en': 'English',
    'de': 'Deutsch',
    'fr': 'Français'
};

let locations; // object with all locations fetched from API
let mapobjectcategories;
let collapse_addmarkerpane = null;
let collapse_editmarkerpane = null;
let obj_newmarker = null // object which helds information about a marker to be set
let arr_newmarkerlist = []; // array with all markers added in this session
let current_editmarker; // current marker in edit-state
let show_marker = null; // keeps all information about a dedicated marker the map should show

// Butterup Toast Settings
butterup.options.maxToasts = 5; // default
butterup.options.toastLife = 2500; // in ms

// Map tooltip
let map_tooltip = Object();

let history = [];
let filterstate = new Object();
let category_lookuptable = [];
const MAX_HISTORY_LEN = 5;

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
    8192,
    8192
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
    doubleClickZoom: false,
    maxBounds: bounds,
    minZoom: minZoom,
    maxZoom: maxZoom
}).setView([1, 1], 2);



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

// getMarkerById() method
L.Map.include({
    getMarkerById: function (id) {
        var marker = null;
        this.eachLayer(function (layer) {
            if (layer instanceof L.Marker) {
                if (layer.options.myCustomId === id) {
                    marker = layer;
                }
            }
        });
        return marker;
    }
});

L.control.resetView({
    position: "topleft",
    title: "Reset view",
    latlng: [0, 0],
    zoom: 2,
}).addTo(map);

// Check if user is logged in and set the navbar accordingly
init();


var MAPVERSION = '250611';
var MAPTILES = 'map_tiles';

const url = new URL(window.location.href);
if(url.searchParams.get('tmp')) {
    MAPTILES = 'map_tiles_tmp';
} 

// array with basemaps is in the format understood by L.basemapsSwitcher
const basemaps = [
    {
        layer: L.tileLayer(`${MAPTILES}/ancien/{z}/{x}/{y}.png?v=${MAPVERSION}`, {}).addTo(map), //DEFAULT MAP
        icon: './map_tiles/64/pd_ancien.png',
        name: 'Ancien',
        techname: reduceString('Ancien'),
        mapid: 8,
    },
    {
        layer: L.tileLayer(`${MAPTILES}/kerys/{z}/{x}/{y}.png?v=${MAPVERSION}`, {}),
        icon: './map_tiles/64/pd_kerys.png',
        name: 'Kerys',
        techname: reduceString('Kerys'),
        mapid: 9,
    },
    {
        layer: L.tileLayer(`${MAPTILES}/inis-gallia/{z}/{x}/{y}.png?v=${MAPVERSION}`, {}),
        icon: './map_tiles/64/pd_inis-gallia.png',
        name: 'Inis-Gallia',
        techname: reduceString('Inis-Gallia'),
        mapid: 10,
    },
    {
        layer: L.tileLayer(`${MAPTILES}/merrie/{z}/{x}/{y}.png?v=${MAPVERSION}`, {}),
        icon: './map_tiles/64/pd_merrie.png',
        name: 'Merrie',
        techname: reduceString('Merrie'),
        mapid: 11,
    },
    {
        layer: L.tileLayer(`${MAPTILES}/lyonesse/{z}/{x}/{y}.png?v=${MAPVERSION}`, {}),
        icon: './map_tiles/64/pd_lyonesse.png',
        name: 'Lyonesse',
        techname: reduceString('Lyonesse'),
        mapid: 12,
    }
];


// setup datastructures per map
basemaps.forEach((mapval) => {
    mapname = reduceString(mapval.name);
    mapdata[mapname] = new Object();
    mapdata[mapname]['mapid'] = mapval.mapid;
    mapdata[mapname]['mapname'] = mapval.name;
    usermapsettings[mapname] = { 'zoom': 1, 'x': 2048, 'y': 2048 };

    maplist[mapval.mapid] = { 'name': mapval.name, 'sname': mapname };

    // datalayer is master-maplaser to held all locations of a map
    // if we enable a map we'll addLayer() with his data and removeLayer for previous map
    mapdata[mapname]['mapdatalayer'] = new Object();
});

// array with basemaps is in the format understood by L.basemapsSwitcher
// https://github.com/clavijojuan/L.switchBasemap
new L.basemapsSwitcher(basemaps, {
    position: 'bottomleft'
}).addTo(map);


// create list of servers
fetchServers();

// new user without server set?, select your server
userHasServer();

// p parameter handling, prepare marker
checkMarkerHighlight();


// fetch categories and locations from the API. If boh are fetched process them in fetchCategoriesAndLocations()
const getloc_params = new URLSearchParams({ 
    scope: currentlocationscope,
    clan_id: (currentclan && JSON.parse(currentclan).id ? JSON.parse(currentclan).id : null),
});

async function fetchCategoriesAndLocations() {
    const [categoriesResponse, locationsResponse] = await Promise.all([
        fetch('/api/categories'),
        fetch(`/api/pdlocations?${getloc_params}`)
    ]);

    locations = await locationsResponse.json();
    const categories = await categoriesResponse.json();

    return [categories, locations];
}

// resolves the promise from the multiple fetch(), categories and locatoins were fetched and ready for further processing
fetchCategoriesAndLocations().then(([categories, locations]) => {

    initMapTooltip();

    LoginFromHTML();

    initLanguage();

    // parse categories into data structure
    mapobjectcategories = CreateMapCategorystorage(categories);

    // parse locations in data structures and map layers
    fillMapdata(locations, mapdata);

    ActivateMap(currentmapname, prevmapname);

    BuildCategorySelection(mapobjectcategories);

    setLastMap(); // restore last map

    ActivateFilterEvents();

    initMapActions(map);

    initCategorySearch();

    //console.log('mapobjectcategories', mapobjectcategories);
    //console.log('mapdata', mapdata);
    //console.log('locations', locations);
    //console.log('servers', servers);
    //console.log('category_lookuptable', category_lookuptable);
    // console.log('logged in (init)? ', user_is_loggedin);
}).catch(error => {
    toastError(error, 'Error on loading ');
});


/**
 * Click and DoubleClick Event Listener for Marker Events.
 * 
 * Depending on if a click or doubleClick is detected the respective event handlers are called.
 * @param {*} e Marker-Event
 */
let eventMarkerClickCount = 0;
let eventMarkerClickTimer;

function onEventMarkerClick(e) {
    eventMarkerClickCount++;
    destroyMapTooltip();

    if (eventMarkerClickCount === 1) {
        eventMarkerClickTimer = setTimeout(function () {
            eventMarkerClickCount = 0;
            onMarkerInfo(e);
        }, 300);
    } else if (eventMarkerClickCount === 2) {
        clearTimeout(eventMarkerClickTimer);
        eventMarkerClickCount = 0;
        onMarkerEdit(e)
    }
}


/**
 * On single click on a location open a information tooltip
 * 
 * @param {*} e 
 */
function onMarkerInfo(e) {
    const marker = e.target;
    MarkerInfo(marker);
}

function MarkerInfo(marker) {

    // if a marker is in Edit mode, cancel his edit state
   if (current_editmarker) {
        onCancelEditMarker(); // cancel previous marker
        current_editmarker = null; 
    }

    var location_key = findLocationById(marker.options.myCustomId);
    var location = locations[location_key];
    const { lat, lng } = marker.getLatLng();

    // replace tooltip with template
    const tooltip = document.getElementById('maptooltip');
    const tpl_tooltipcontent = document.getElementById('tpleditlocation');
    let tplouter_clone = tpl_tooltipcontent.content.cloneNode(true);
    tooltip.replaceChildren(tplouter_clone);

    tooltip.querySelector(".paneheadtext").textContent = location.cat_name;
    tooltip.querySelector(".panehelp").textContent = "";
    tooltip.querySelector(".paneform").classList.add('d-none');

    const paneinfo = tooltip.querySelector(".paneinfo");
    paneinfo.classList.remove('d-none');

    let panetext = (location.description ? '<div class="description">' + location.description + '<br></div>' : '');
    panetext += 'Map: ' + mapdata[currentmapname]['mapname'] + '<br>';
    panetext += (location.pdserver_id ? 'Server: ' + serverlist[location.pdserver_id] + '<br>' : '');
    panetext += 'Location: ' + parseInt(lng) + ' / ' + parseInt(lat) + '  (' + location.pd_id + ')' + '<br>';

    paneinfo.innerHTML = panetext;

    // hide save and delete function, enable cancel
    tooltip.querySelector(".editmarkersave").classList.add('d-none');
    tooltip.querySelector(".editmarkerdelete").classList.add('d-none');
    tooltip.querySelector(".editmarkerclose").classList.remove('d-none');

    const editMarkerClip = tooltip.querySelector(".editmarkerclip");
    editMarkerClip.classList.remove('d-none');
    editMarkerClip.addEventListener("click", function (e) {
        copyToClipboard(`${document.location.origin}?p=${location.pd_id}`);
        onCancelInfoMarker();
    });

    tooltip.querySelectorAll(".editmarkerclose").forEach(item => {
        item.addEventListener('click', e => {
            onCancelInfoMarker();
        })
    });

    showMapTooltip(marker.getElement());
}


/**
 * show MapTooltip
 * 
 * @param {*} marker_element 
 */
function showMapTooltip(marker_element) {
    destroyMapTooltip(); // destroy previous tooltip

    map_tooltip.elem.classList.remove('hidden');

    map_tooltip.popper = Popper.createPopper(marker_element, map_tooltip.elem, {
        placement: 'left-start',
        modifiers: [
            {
                name: 'flip',
                options: {
                    fallbackPlacements: ['top-end', 'bottom-end', 'right-start'],
                    removeOnDestroy: true,
                },
            },
            {
                name: 'offset',
                options: {
                    offset: [10, 20],
                },
            },
        ],
    });
    map_tooltip.popper.update();
}

/**
 * Initialize a map marker tooltip
 */
function initMapTooltip() {
    map_tooltip.elem = document.getElementById('maptooltip');
    map_tooltip.elem.classList.add('hidden');

    map.on('move', function (e) {
        if (map_tooltip.popper) {
            map_tooltip.popper.update();
        }
    });
}


/**
 * Destroy a map marker tooltip 
 * 
 * Popper instance gets destroyed, Tooltip hidden
 */
function destroyMapTooltip() {
    if (map_tooltip.popper) {
        map_tooltip.popper.destroy();
        map_tooltip.popper = null;
    }
    if (map_tooltip.elem) {
        map_tooltip.elem.classList.add('hidden');
    }
}


/**
 * This event handler is triggered when a marker has been doubleClicked
 * It enables the user to move a existing marker
 * @param {event} e - the event
 */
function onMarkerEdit(e) {
    
    // check if user has right to edit
    const marker = e.target;
    var location_key = findLocationById(marker.options.myCustomId);
    var location = locations[location_key];
    var editpermission = hasUserPermission('update_pdlocation', location.user_id);
    var deletepermission = hasUserPermission('delete_pdlocation', location.user_id);

    // no permission to edit or delete
    if (!editpermission && !deletepermission) {
        return;
    }

    // if any marker in add (new) state, remove him
    if (obj_newmarker && obj_newmarker.uuid) onCancelAddMarker();

    // if another marker is already in edit state first cancel his edit state
    if (current_editmarker) {
        onCancelEditMarker(); // cancel previous marker
    }
    current_editmarker = marker;

    // replace tooltip with template
    const tooltip = document.getElementById('maptooltip');
    const tpl_tooltipcontent = document.getElementById('tpleditlocation');
    let tplouter_clone = tpl_tooltipcontent.content.cloneNode(true);
    tooltip.replaceChildren(tplouter_clone);

    // make EDIT-marker available in the global scope

    // show/hide save buttion according to user rights
    if (editpermission) {
        tooltip.querySelector(".maptooltip .editmarkersave").classList.remove('d-none');
        tooltip.querySelector(".maptooltip .editmarkersave").addEventListener('click', function () { onSaveEditMarker(); });
    } else {
        tooltip.querySelector(".maptooltip .editmarkersave").classList.add('d-none');
    }

    // show/hide delete button according to user rights
    if (deletepermission) {
        tooltip.querySelector(".maptooltip .editmarkerdelete").classList.remove('d-none');
        tooltip.querySelector(".maptooltip .editmarkerdelete").addEventListener('click', function () { onDeleteEditMarker(); });
    } else {
        tooltip.querySelector(".maptooltip .editmarkerdelete").classList.add('d-none');
    }

    tooltip.querySelector(".editmarkerclip").classList.add('d-none');
    tooltip.querySelector(".editmarkerclose").classList.remove('d-none');
    tooltip.querySelectorAll(".editmarkerclose").forEach(item => {
        item.addEventListener('click', e => {
            onCancelEditMarker();
        })
    });

    // fill Edit Pane with location data
    var description = location.description;

    tooltip.querySelector(".paneheadtext").textContent = 'edit ' + location.cat_name;
    tooltip.querySelector(".panehelp").textContent = "Drag marker to his position, if you like add some notes, then click 'save'";
    tooltip.querySelector('#editdescription').value = description;

    tooltip.querySelector(".paneform").classList.remove('d-none');
    tooltip.querySelector(".paneinfo").classList.add('d-none');

    // open/show pane
    showMapTooltip(marker.getElement());

    // Enable dragging for the target marker
    marker.dragging.enable();
    marker._icon.classList.add("drag_marker");

    // hide editpane while dragging, update position on dragend
    marker.on('dragstart', function (e) {
        map_tooltip.elem.classList.add('hidden');
    });
    marker.on('dragend', function (e) {
        map_tooltip.elem.classList.remove('hidden');
        map_tooltip.popper.update();
    });

}

/**
 * Edit Marker - cancel action
 */
function onCancelEditMarker() {
    const marker = current_editmarker;
    // reset var with current edit-marker after use
    current_editmarker = null;

    if (!marker) {
        return;
    }

    // Disable dragging for the marker
    marker.dragging.disable();
    marker._icon.classList.remove("drag_marker");

    // resest position
    const { myCustomId } = marker.options;
    var location_key = findLocationById(myCustomId);
    var location = locations[location_key];
    var newLatLng = new L.LatLng(location.lat, location.lon);
    marker.setLatLng(newLatLng);

    destroyMapTooltip();
}


/**
 * Edit Marker - delete action
 */
function onDeleteEditMarker() {

    const marker = current_editmarker;
    // reset var with current edit-marker after use
    current_editmarker = null;
    destroyMapTooltip();

    const { myCustomId } = marker.options;
    var location_key = findLocationById(myCustomId);
    var location = locations[location_key];

    // remove marker from map
    map.removeLayer(marker);
    delete locations[location_key];

    // delete in DB
    const myHeaders = new Headers();
    myHeaders.append("Authorization", "Bearer " + Cookies.get('atok'));
    myHeaders.append("Accept", "application/json");
    myHeaders.append("Content-Type", "application/json");

    const requestOptions = {
        method: "DELETE",
        headers: myHeaders,
        redirect: "follow"
    };

    fetch("/api/pdlocations/" + location.pd_id, requestOptions)
        .then((response) => response.text())
        .then((result) => toastSuccess('Marker deleted'))
        .catch((error) => toastError(error, 'Error while deleting your marker'));
}

/**
 * Edit Marker - save action
 *
 */
function onSaveEditMarker() {
    // Disable dragging for the marker
    const marker = current_editmarker;
    current_editmarker = null; // reset him after use
    marker.dragging.disable();
    marker._icon.classList.remove("drag_marker");

    // tooltip
    destroyMapTooltip();

    // Log the marker's custom ID and its new location
    const { myCustomId } = marker.options;
    const { lat, lng } = marker.getLatLng();
    //console.log(`Marker drag ended with location ID: ${myCustomId} to: ${lat.toFixed(3)} : ${lng.toFixed(3)}`);

    // update icon and tooltip
    var location_key = findLocationById(myCustomId);
    var location = locations[location_key];
    var description = document.getElementById('editdescription').value;
    var tooltip_text = location.cat_name;
    var marker_class = 'marker_icon_bg';
    if (description) {
        tooltip_text += '<br>' + description;
        marker_class = 'marker_descicon_bg'
    }
    marker.setTooltipContent(tooltip_text);
    marker._icon.classList.add(marker_class);


    // update position in DB
    const myHeaders = new Headers();
    myHeaders.append("Authorization", "Bearer " + Cookies.get('atok'));
    myHeaders.append("Accept", "application/json");
    myHeaders.append("Content-Type", "application/json");

    const raw = JSON.stringify({
        "lon": lng.toFixed(3),
        "lat": lat.toFixed(3),
        //        "map_id": mapdata[currentmapname]['mapid'],
        "description": description
    });
    const requestOptions = {
        method: "PUT",
        headers: myHeaders,
        body: raw,
        redirect: "follow"
    };

    fetch(`/api/pdlocations/${myCustomId}`, requestOptions)
        .then(response => {
            if (!response.ok) {
                toastError(response.status, 'HTTP error!');
            }
            return response.text();
        })
        .then(result => onSaveEditMarkerCallback(result))
        .catch(error => {
            toastError(error, 'Error while saving your updated marker');
        });

}


/**
 * Success Callback for onSaveEditMarker
 * updates local location object with the new data
 * @param {*} result_str
 */
function onSaveEditMarkerCallback(result_str) {
    var result = JSON.parse(result_str);

    var location_key = findLocationById(result.id);
    var location = locations[location_key];

    location.lat = result.lat;
    location.lon = result.lon;
    location.description = result.description;

    toastSuccess('new location saved');
}


/**
 * Event handler to enable the create new marker logic.
 *
 * Invoked by click on +new
 *
 * @param {*} evt
 */
function onCreateMarker(evt) {
    let ct_slug = evt.currentTarget.getAttribute('data-pmap-slugt');
    let c_slug = evt.currentTarget.getAttribute('data-pmap-slug');
    let name = category_lookuptable[c_slug].name;
    let id = category_lookuptable[c_slug].id;

    // show this kind of category on the map
    showFilterCategory(ct_slug, c_slug);
    addHistory(ct_slug, c_slug, name); // if we add a new marker we want to show it in the history
    renderFilterState(); // update filter view

    // if a marker is in Edit mode, cancel him
    if (current_editmarker) onCancelEditMarker();

    // if a "new" Marker is already on the map, remove him
    if (obj_newmarker && obj_newmarker.uuid) {
        if (map.hasLayer(arr_newmarkerlist[obj_newmarker.uuid])) {
            map.removeLayer(arr_newmarkerlist[obj_newmarker.uuid]);
        }
    }

    obj_newmarker = {
        name: name,
        ct_slug: ct_slug,
        c_slug: c_slug,
        c_id: id
    };


    // show form - replace tooltip with template
    const tooltip = document.getElementById('maptooltip');
    const tpl_tooltipcontent = document.getElementById('tpleditlocation');
    let tplouter_clone = tpl_tooltipcontent.content.cloneNode(true);
    tooltip.replaceChildren(tplouter_clone);
    // add text to tooltip
    tooltip.querySelector(".paneheadtext").textContent = 'add ' + obj_newmarker.name;
    tooltip.querySelector(".panehelp").textContent = "Click into map to set location";
    tooltip.querySelector('#editdescription').value = '';

    tooltip.querySelector(".paneform").classList.remove('d-none');
    tooltip.querySelector(".paneinfo").classList.add('d-none');

    // hide save and delete function, enable cancel
    tooltip.querySelector(".editmarkersave").classList.add('d-none');
    tooltip.querySelector(".editmarkerdelete").classList.add('d-none');
    tooltip.querySelector(".editmarkerclip").classList.add('d-none');
    tooltip.querySelector(".editmarkerclose").classList.remove('d-none');
    tooltip.querySelectorAll(".editmarkerclose").forEach(item => {
        item.addEventListener('click', e => {
            onCancelAddMarker();
        })
    });

    // open/show pane
    showMapTooltip(document.getElementById('tooltipstartposition'));

    document.getElementById('map').classList.add('showcross');

    // receive click from map
    map.on('click', onMapClickNewMarker);
}


/**
 * Event handler if new marker has been positioned on the map.
 * New marker is draggable till he has been saved
 *
 * @param {*} event
 */
function onMapClickNewMarker(event) {

    // click done - remove click event from map
    map.removeEventListener('click', onMapClickNewMarker);
    document.getElementById('map').classList.remove('showcross');

    const uuid = uuidv4();

    const marker = new L.Marker(event.latlng, {
        draggable: true,
        myCustomId: uuid,
        ct_slug: obj_newmarker.ct_slug,
        c_slug: obj_newmarker.c_slug,
    });

    marker.on('dragstart', function (e) {
        map_tooltip.elem.classList.add('hidden');
    });
    marker.on('dragend', function (e) {
        map_tooltip.elem.classList.remove('hidden');
        map_tooltip.popper.update();
    });

    // add new marker to data structure
    obj_newmarker.uuid = uuid;
    arr_newmarkerlist[uuid] = marker;

    // Add marker to map data layer
    mapdata[currentmapname]['mapdatalayer'][obj_newmarker.ct_slug][obj_newmarker.c_slug].addLayer(marker);

    // after marker is added we can access his _icon
    marker._icon.classList.add("drag_marker");

    // take care layer is shown (otherwise the marker is hidden)
    showFilterCategory(obj_newmarker.ct_slug, obj_newmarker.c_slug);

    // update form
    const tooltip = document.getElementById('maptooltip');
    tooltip.querySelector(".panehelp").textContent = "Drag marker to final position, if you like add a description, then click 'save";    // show/hide save buttion according to user rights
    tooltip.querySelector(".editmarkersave").classList.remove('d-none');
    tooltip.querySelector(".editmarkersave").addEventListener('click', function (e) { onSaveAddMarker(); });

    // open/show pane
    showMapTooltip(marker.getElement());
}


/**
 * Event handler for Add Marker Save Link
 * It's the final step in creating a pdlocation. Therefore we send it to the API for storing it.

 * @param {*} event
 */
function onSaveAddMarker(e) {
    const marker_latlng = arr_newmarkerlist[obj_newmarker.uuid].getLatLng();

    arr_newmarkerlist[obj_newmarker.uuid].bindTooltip(obj_newmarker.name, {
        permanent: false,
        direction: 'bottom',
        offset: L.point(-14, 14),
        noWrap: false,
        opacity: 0.9
    });

    // Description as popup text to marker
    const description_text = document.getElementById('editdescription').value;

    // Take care of loccation specific to a server
    const mapspec = mapobjectcategories[obj_newmarker.ct_slug].mapspec;
    var mapspec_val = null;
    if (mapspec && !currentserver) {
        toastError(error, 'Cannot save this kind of marker before you have a server selected');
    } else if (mapspec && currentserver) {
        mapspec_val = currentserver;
    }

    // update position in DB
    const myHeaders = new Headers();
    myHeaders.append("Authorization", "Bearer " + Cookies.get('atok'));
    myHeaders.append("Accept", "application/json");
    myHeaders.append("Content-Type", "application/json");

    const currentclan_id = (currentclan && JSON.parse(currentclan).id ? JSON.parse(currentclan).id : null);

    const raw = JSON.stringify({
        "lon": marker_latlng.lng.toFixed(3),
        "lat": marker_latlng.lat.toFixed(3),
        "description": description_text,
        "categorie_id": obj_newmarker.c_id,
        "map_id": mapdata[currentmapname]['mapid'],
        "pdserver_id": mapspec_val,
        "clan_id": currentclan_id,
    });
    const requestOptions = {
        method: "POST",
        headers: myHeaders,
        body: raw,
        redirect: "follow"
    };

    fetch("/api/pdlocations", requestOptions)
        .then(response => {
            if (!response.ok) {
                toastError('Location not saved, error: ' + response.status);
            }
            return response.json(); // or response.text() if not JSON
        })
        .then(data => {
            if(data.method === 'created') {
                toastSuccess('New location created');
            } else { 
                toastSuccess('New location discovered');
            }
            // cleanUp 
            if (obj_newmarker) {
                map.removeLayer(arr_newmarkerlist[obj_newmarker.uuid]); // remove interim marker from map
                arr_newmarkerlist[obj_newmarker.uuid] = null; // remove from array
                obj_newmarker = {}; // clean object (after adding to db)
            }
            // create marker for location
            addMarkerToMap(data.location); // put on map
            locations.push(data.location); // add to locations array
        })
        .catch(error => {
            toastError(error, 'Error while saving your marker');
            console.error('There was a problem with the fetch operation:', error);
        });

    // immediate disable interaction with the interim marker
    if (obj_newmarker) {
        arr_newmarkerlist[obj_newmarker.uuid].dragging.disable();
    }

    destroyMapTooltip();
}


/**
 * Event handler for Add Marker Cancel link
 * @param {*} event
 */
function onCancelAddMarker(e) {
    // remove the event listener here as well in case someone has not set a icon
    map.removeEventListener('click', onMapClickNewMarker);
    document.getElementById('map').classList.remove('showcross');

    if (obj_newmarker.uuid) {
        if (map.hasLayer(arr_newmarkerlist[obj_newmarker.uuid])) {
            map.removeLayer(arr_newmarkerlist[obj_newmarker.uuid]);
        }
    }

    obj_newmarker = {}; // clean object
    destroyMapTooltip();
}

function onCancelInfoMarker(e) {
    destroyMapTooltip();
    if (show_marker) {
        show_marker = null;
    }
}

// ############################################################
// Servers Handling
//

function fetchServers() {
    fetch('/api/pdservers')
        .then(response => response.json())
        .then(data => initServers(data))
        .catch(error => toastError(error, 'Error while fetching a location'));
}

/**
 * Initializes the server list dropdown 
 * for the list in the header and the new User modal
 * 
 * @param {Array} servers - An array of server objects.
 */
function initServers(servers) {
    const serverdd_tpl = document.querySelector("#tplddservers");
    const serverdd_list = document.querySelector("#ddserverlist");

    const serverddnew_tpl = document.querySelector("#tplddserversnew");
    const serverdd_listnew = document.querySelector("#ddserverlistnew");

    currentserver = localStorage.getItem('pdserver');
    document.querySelector('#ddserverbtn').innerHTML = '<i class="fa-solid fa-globe"></i> select Pax Dei Server';

    // add servers to list
    for (const sitem of servers) {
        serverlist[sitem.id] = sitem.region + ' - ' + sitem.name;

        // dropdown
        const serverdd_tpl_clone = serverdd_tpl.content.cloneNode(true);
        const dditem = serverdd_tpl_clone.querySelector(".dropdown-item");
        dditem.textContent = sitem.region + ' - ' + sitem.name;
        dditem.addEventListener("click", onServerSelect);
        serverdd_tpl_clone.querySelector('[data-pmap-serverid=""]').setAttribute('data-pmap-serverid', sitem.id);

        if (sitem.id == currentserver) {
            document.querySelector('#ddserverbtn').innerHTML = '<i class="fa-solid fa-globe"></i> ' + dditem.textContent;
        }
        serverdd_list.append(serverdd_tpl_clone);

        // new user modal
        const serverddnew_tpl_clone = serverddnew_tpl.content.cloneNode(true);
        const ddnewitem = serverddnew_tpl_clone.querySelector('a');
        ddnewitem.textContent = sitem.region + ' - ' + sitem.name;
        ddnewitem.addEventListener("click", onServerSelect);
        serverddnew_tpl_clone.querySelector('[data-pmap-serverid=""]').setAttribute('data-pmap-serverid', sitem.id);
        serverdd_listnew.append(serverddnew_tpl_clone);
    }

}

function onServerSelect(evt) {
    const selected_elem_id = evt.target.dataset.pmapServerid;
    localStorage.setItem('pdserver', selected_elem_id);
    location.reload();
}


// ############################################################
// Language Select
function initLanguage() {
    currentlang = localStorage.getItem('pdlang');
    if (!currentlang) {
        currentlang = 'en'
        localStorage.setItem('pdlang', currentlang);
    }
    language = currentlang;
    document.querySelector('#ddlangbtn').innerHTML = `<span class="fi fi-${currentlang}"></span> ${languages[currentlang]}`;
}

function onLangSelect(elem) {
    const selected_elem_id = elem.getAttribute('data-pmap-lang');
    localStorage.setItem('pdlang', selected_elem_id);
    location.reload();
}

// ############################################################
// Category Structures
//

/**
 * Creates a structured object from API categories.
 * @param {Array} categories - The API categories.
 * @returns {Object} The structured category object.
 */
function CreateMapCategorystorage(categories) {

    var mapobjectcategories = new Object();

    for (let key in categories) {
        var c_slug = reduceString(categories[key].cat_slug);
        var ct_slug = reduceString(categories[key].cattype_slug);

        // create category and subcategories in mapobjectcategories

        // category type in object? Otherwise add him
        if (!mapobjectcategories.hasOwnProperty(ct_slug)) {
            mapobjectcategories[ct_slug] = {
                tid: categories[key].cattype_id,
                slug: ct_slug,
                name: categories[key]['cattype_name_' + language] ? categories[key]['cattype_name_' + language] : categories[key]['cattype_name'],
                mapspec: categories[key].cattype_mapspec
            };
            mapobjectcategories[ct_slug]['categories'] = new Object();
            // add a map layer for this category into each map
            basemaps.forEach((mapval) => {
                mapname = reduceString(mapval.name);
                mapdata[mapname]['mapdatalayer'][ct_slug] = new Object();
            });
        }
        // add category entry
        if (!mapobjectcategories[ct_slug]['categories'].hasOwnProperty(c_slug)) {
            mapobjectcategories[ct_slug]['categories'][c_slug] = {
                tid: categories[key].cattype_id,
                id: categories[key].cat_id,
                type: categories[key].loc_type,
                slug: c_slug,
                name: categories[key]['cat_name_' + language] ? categories[key]['cat_name_' + language] : categories[key]['cat_name']
            };
            category_lookuptable[c_slug] = {
                id: categories[key].cat_id,
                type: categories[key].loc_type,
                name: categories[key]['cat_name_' + language] ? categories[key]['cat_name_' + language] : categories[key]['cat_name'],
                ct: ct_slug,
                icon: (categories[key].cat_icon ? 'storage/' + categories[key].cat_icon : 'images/icons/img404.png'),
            };
            // add a map layer for this subcategory into each map
            basemaps.forEach((mapval) => {
                mapname = reduceString(mapval.name);
                mapdata[mapname]['mapdatalayer'][ct_slug][c_slug] = L.layerGroup();
            });
        }
    }

    return (mapobjectcategories);
}

/**
 * Build the UI for oject selection (aka "Filter")
 *
 * @param {*} mapobjectcategories
 */
function BuildCategorySelection(mapobjectcategories) {
    // iterate over object "mapobjectcategories" and iterate over each child in "Categories"
    const tpl_sidebar_outer = document.querySelector("#tplsidebarouter")
    const tpl_sidebar_inner = document.querySelector("#tplsidebarinner")

    for (const [key, value] of Object.entries(mapobjectcategories)) {
        // console.log(`${key}: ${value.name}: ${value.slug}`);
        filterstate[value.slug] = new Object();
        filterstate[value.slug]['_state'] = 0;

        // create category Types
        let tplouter_clone = tpl_sidebar_outer.content.cloneNode(true);
        tplouter_clone.querySelector(".sidebartext").textContent = value.name;
        tplouter_clone.querySelector('[aria-controls="ctslug"]').setAttribute('aria-controls', 'ctslug-' + value.slug);
        tplouter_clone.querySelector('[data-bs-target="ctslug"]').setAttribute('data-bs-target', '#ctslug-' + value.slug);
        tplouter_clone.querySelector("#ctslug").setAttribute('id', 'ctslug-' + value.slug);
        tplouter_clone.querySelector('[data-pmap-slugt=""]').setAttribute('data-pmap-slugt', value.slug);


        var icon = tplouter_clone.querySelector('.filtericon');
        icon.addEventListener('click', onEventCategoryTypeIconClick);

        document.querySelector("#sidebarfilter").append(tplouter_clone);

        // Sort categories by localized name
        let sorted_category = Object.fromEntries(
            Object.entries(mapobjectcategories[key]['categories']).sort(([, a], [, b]) => a.name.localeCompare(b.name))
        );

        // add categories
        for (const [ckey, cvalue] of Object.entries(sorted_category)) {
            filterstate[value.slug][cvalue.slug] = false;

            let tplinner_clone = tpl_sidebar_inner.content.cloneNode(true);
            tplinner_clone.querySelector(".sidebartext").textContent = cvalue.name;
            setMultipleAttributesonElement(tplinner_clone.querySelectorAll('[data-pmap-slug=""]'), { "data-pmap-slug": cvalue.slug, "data-pmap-slugt": value.slug });
            if (checkAddMarkerPermission(cvalue.type)) {
                let add_link = tplinner_clone.querySelector(".filter-add-action");
                add_link.classList.remove("d-none");
            }

            tplinner_clone.querySelector("img.categoryicon").src = category_lookuptable[cvalue.slug].icon;
            document.querySelector('#ctslug-' + value.slug).append(tplinner_clone);
            //console.log(`${ckey}: ${cvalue.name}: ${cvalue.slug}`);
        }
    }
}


/**
 * Check if the user has the permission to add some kind of marker
 * @param {*} location_type 
 * @returns bool
 */
function checkAddMarkerPermission(location_type) {

    if(!user_is_loggedin) {
        return false; // no permission to add a marker if not logged in
    }

    if (location_type === 'location') {
        return true; // any logged in user can add locations
    } 

    if (location_type === 'text') {
        return checkPermission('force_delete_any_pdlocation'); // funny to use force_delete_any_pdlocation for this kind of check
    } 

    return false; // unknown location type, do not allow adding
}

/**
 * Fill map data with markers from locations.
 * parse locations into data structure "Mapdata" and map markers to the layer
 *
 * @param {Object[]} locations - Array of location objects.
 * @param {Object} mapdata - Map data object.
 */
function fillMapdata(locations, mapdata) {

    locations.forEach((location) => {
        // create marker
        addMarkerToMap(location);
    });
}

/**
 * Put a location marker to the map.
 * @param {*} location 
 * @returns 
 */
function addMarkerToMap(location) {

    const ctSlug = reduceString(location.cattype_slug);
    const cSlug = reduceString(location.cat_slug);

    // if categorytype of location is specific to a server check if current location matches current selected server
    if (location.cattype_mapspec != 0 && currentserver != location.pdserver_id) {
        // no match, skip, don't show the location
        return;
    }

    // if category of icon not exists, skip this
    if (!mapdata[currentmapname]['mapdatalayer'][ctSlug][cSlug]) {
        return;
    }
    
    let marker = null;
    switch (location.loc_type) {
        case 'location':
            marker = addLocationToMap(location, cSlug, ctSlug);
            break;
        case 'text':
            marker = addTextToMap(location, cSlug, ctSlug);
            break;
        default:
            console.warn('Unknown location type: ' + location.loc_type);
    }

    if (marker) {
        // the Handler detects and distinguished between single and doubleclick
        marker.on('click', (e) => {
            onEventMarkerClick(e);
        });

        // Add marker to map data layer
        if (location.mapname && mapdata[location.mapname]) {
            mapdata[location.mapname]['mapdatalayer'][ctSlug][cSlug].addLayer(marker);
        }

        if (show_marker && show_marker['location_id'] == location.pd_id) {
            show_marker['marker'] = marker;
        }
    }   // if marker is in new state, add it to the new marker list}
}


/**
 * Creates a location-marker for a location and binds a tooltip to it.
 * called by addMarkerToMap()
 * @param {Object} location - The location object containing lat, lon, description, etc.
 * @param {string} cSlug - The category slug.
 * @param {string} ctSlug - The category type slug.
 * @returns {L.Marker} - The created marker with tooltip.
 */
function addLocationToMap(location, cSlug, ctSlug) {
    var tooltip_text = category_lookuptable[cSlug].name;
    var marker_class = 'marker_icon_bg';

    // if location has a description, add it to the tooltip and highlight the marker
    if (location.description) {
        tooltip_text += '<br>' + location.description;
        marker_class = 'marker_descicon_bg'
    }

    // if location is owned by the user, highlight the marker background
    if (userprofile && userprofile.user) {
        if (location.user_id === userprofile.user.id) {
            marker_class += ' marker_ownericon_bg'
        }
    }

    // define icon
    var pdIcon = L.icon({
        iconUrl: category_lookuptable[cSlug].icon,
        iconSize: [32, 32], // size of the icon
        iconAnchor: [16, 16], // point of the icon which will correspond to marker's location
        shadowAnchor: [32, 16],
        className: marker_class
    });

    // Create a new marker
    const marker = new L.Marker([location.lat, location.lon], {
        draggable: false,
        myCustomId: location.pd_id,
        ct_slug: ctSlug,
        c_slug: cSlug,
        icon: pdIcon,
    });

    marker.bindTooltip(tooltip_text, {
        permanent: false,
        direction: 'bottom',
        offset: L.point(0, 14),
        noWrap: false,
        opacity: 0.9
    });

    return marker;
}


/**
 * Creates a text-marker and binds a tooltip to it.
 * called by addMarkerToMap()
 * @param {Object} location - The location object containing lat, lon, description, etc.
 * @param {string} cSlug - The category slug.
 * @param {string} ctSlug - The category type slug.
 * @returns {L.Marker} - The created text-marker with tooltip.
 */
function addTextToMap(location, cSlug, ctSlug) {

    const marker = L.marker([location.lat, location.lon], {
        icon: L.divIcon({
            html: '<div>' + location.description + '</div>',
            className: 'text-label',
            iconSize: null
            }),
        draggable: false,
        myCustomId: location.pd_id,
        ct_slug: ctSlug,
        c_slug: cSlug,
    });

    return marker;
}


/**
 * Activates additional PaxMap Layers after a map has changed.
 * Funtion is called after onMapChange Event
 *
 * @param {*} newmap
 * @param {*} oldmap
 */
function ActivateMap(newmap, oldmap) {
    // remove old map
    if (oldmap) {
        for (let ct_slug in mapdata[oldmap]['mapdatalayer']) {
            for (let c_slug in mapdata[oldmap]['mapdatalayer'][ct_slug]) {
                map.removeLayer(mapdata[oldmap]['mapdatalayer'][ct_slug][c_slug]);
            }
        }
    }
    // activate newmap
    if (newmap) {
        for (let ct_slug in mapdata[newmap]['mapdatalayer']) {
            for (let c_slug in mapdata[newmap]['mapdatalayer'][ct_slug]) {
                // >>> activate last setting for map from user session
                //mapdata[newmap]['mapdatalayer'][ct_slug][c_slug].addTo(map);
            }
        }
    }
}

// ################################################
//
// filter Handling

/**
 * Initialize Filter by adding neccessary EventListener
 */
function ActivateFilterEvents() {
    document.getElementById('filter-show-all').addEventListener('click', function () { onFilterShowAll(); });
    document.getElementById('filter-hide-all').addEventListener('click', function () { onFilterHideAll(); });

    const filtergroup_elems = document.getElementsByClassName("filtergroup");
    for (let element of filtergroup_elems) {
        element.addEventListener('click', onFilterGroupClick);
    };

    const filter_elems = document.getElementsByClassName("filterelem");
    for (let element of filter_elems) {
        element.addEventListener('click', onFilterElemClick);
    };
}


/**
 *  Event Hander for Show-All Link or button
 *
 * @param {*} evt
 */
function onFilterShowAll(evt) {
    filterShowAll();
}

/**
 * Event Hander for Hide-All Link or button
 *
 * @param {*} evt
 */
function onFilterHideAll(evt) {
    for (let ct_slug in mapdata[currentmapname]['mapdatalayer']) {
        deActivateFilterCategoryType(ct_slug);
    }
}


/**
 * Event Handler for Click on Category Group Link
 * Clickt expand/collapse the filter group
 *
 * @param {*} evt
 */
function onFilterGroupClick(evt) {

    let ct_slug = evt.currentTarget.getAttribute('data-pmap-slugt');
    let collapsible = document.getElementById('ctslug-' + ct_slug);

    if (collapsible.classList.contains("open")) {
        collapsible.classList.remove('open');
        evt.currentTarget.querySelector('i.collapseicon').classList.remove("show");
    } else {
        collapsible.classList.add('open');
        evt.currentTarget.querySelector('i.collapseicon').classList.add("show");
    }
}


/**
 * Event Handler for Click on Category Group Show/Hide Icon
 * Click shows or hides all mapitems in the group
 * @param {*} evt
 */
function onEventCategoryTypeIconClick(evt) {

    evt.stopPropagation();
    let ct_slug = evt.target.closest('a').getAttribute('data-pmap-slugt'); //get Link the Icon is embedded into to get parameter

    if (filterstate[ct_slug]['_state']) {
        deActivateFilterCategoryType(ct_slug);
    } else {
        activateFilterCategoryType(ct_slug);
    }
}


/**
 * Event Handler on Category Click
 *
 * @param {*} evt
 */
function onFilterElemClick(evt) {
    let ct_slug = evt.currentTarget.getAttribute('data-pmap-slugt');
    let c_slug = evt.currentTarget.getAttribute('data-pmap-slug');
    filterToggleCategory(ct_slug, c_slug);
}

/**
 * Show all categories on the current map
 */
function filterShowAll() {
    for (let ct_slug in mapdata[currentmapname]['mapdatalayer']) {
        activateFilterCategoryType(ct_slug);
    }
}

/**
 * renders and set the active and incactive states in the filter
 */
function renderFilterState() {
    var c_num_active = 0;
    var c_num_inactive = 0;

    // iterate over categories in current category type
    for (let ct_slug in filterstate) {
        var show = false;

        // hide serverspecific filters, if no server has been selected
        const dom_filterelem = document.querySelector('[data-pmap-slugt=' + CSS.escape(ct_slug) + '][data-pmap-type="category"]').parentElement;
        if (!currentserver && mapobjectcategories[ct_slug].mapspec != 0) {
            // hide category type
            dom_filterelem.classList.add('d-none');
        } else {
            // show category type
            dom_filterelem.classList.remove('d-none');
            show = true;
        }

        for (let c_slug in filterstate[ct_slug]) {
            if (c_slug == '_state') { continue; }

            // does the stored filter category still exist?
            // if it has been disabled or deleted remove it from our stored object
            if (!mapdata[currentmapname]['mapdatalayer'][ct_slug][c_slug]) {
                delete filterstate[ct_slug][c_slug];
                continue;
            }

            if (show && filterstate[ct_slug][c_slug] == true) {
                showFilterCategory(ct_slug, c_slug);
                c_num_active++;
            } else {
                hideFilterCategory(ct_slug, c_slug);
                c_num_inactive++;
            }
        }
        // set state for category type
        if (c_num_active == 0) {
            filterstate[ct_slug]['_state'] = 0;
            setFilterCategoryTypeIconInactive(ct_slug);
        } else if (c_num_inactive == 0) {
            filterstate[ct_slug]['_state'] = 1;
            setFilterCategoryTypeIconActive(ct_slug);
        } else {
            filterstate[ct_slug]['_state'] = 2;
            setFilterCategoryTypeIconPartial(ct_slug);
        }
        c_num_active = 0;
        c_num_inactive = 0;
    }

    localStorage.setItem('filterstate', JSON.stringify(filterstate));
}


/**
 * Show or hide a item category on the current map
 *
 * @param {*} ct_slug
 * @param {*} c_slug
 */
function filterToggleCategory(ct_slug, c_slug) {

    if(!ct_slug || !c_slug) {
        return;
    }

    if (filterstate[ct_slug][c_slug] == true) {
        hideCategory(ct_slug, c_slug);
    } else {
        showCategory(ct_slug, c_slug);
    }
}

/**
 * show a category item on the map, add it to the history and activate category
 * @param {*} ct_slug 
 * @param {*} c_slug 
 */
function showCategory(ct_slug, c_slug) {
    filterstate[ct_slug][c_slug] = true;
    addHistory(ct_slug, c_slug, category_lookuptable[c_slug].name);
    renderFilterState();
}


/**
 * hide a category item on the map, eactivate category in filter
 * @param {*} ct_slug 
 * @param {*} c_slug 
 */
function hideCategory(ct_slug, c_slug) {
    filterstate[ct_slug][c_slug] = false;
    renderFilterState();
}

/**
 * Show a category type and all child categories on the map
 * set proper filter UI
 *
 * @param {*} ct_slug
 */
function activateFilterCategoryType(ct_slug) {

    filterstate[ct_slug]['_state'] = 1;
    // activate all elements inside
    for (let c_slug in filterstate[ct_slug]) {
        if (c_slug == '_state') { continue; }
        filterstate[ct_slug][c_slug] = true;
    }
    renderFilterState();
}

/**
 *  hide a category type and all child categories on the map
 * set proper filter UI
 *
 * @param {*} ct_slug
 */
function deActivateFilterCategoryType(ct_slug) {

    filterstate[ct_slug]['_state'] = 0;
    // deactivate all elements inside
    for (let c_slug in filterstate[ct_slug]) {
        if (c_slug == '_state') { continue; }
        filterstate[ct_slug][c_slug] = false;
    }
    renderFilterState();
}

/**
 * set icon of Category type to reflect all categories inside were selected
 * @param {*} ct_slug
 */
function setFilterCategoryTypeIconActive(ct_slug) {
    let elem_t = document.querySelector('[data-pmap-slugt=' + CSS.escape(ct_slug) + '][data-pmap-type="category"]');
    if (elem_t) {
        let icon = elem_t.querySelector('i.filtericon');
        icon.classList.remove("fa-regular");
        icon.classList.add("fa-solid");
        icon.classList.remove("fa-circle-half-stroke");
        icon.classList.add("fa-circle");
    }
}

/**
 * set icon of Category type to reflect no categories inside were selected
 * @param {*} ct_slug
 */
function setFilterCategoryTypeIconInactive(ct_slug) {
    let elem_t = document.querySelector('[data-pmap-slugt=' + CSS.escape(ct_slug) + '][data-pmap-type="category"]')
    if (elem_t) {
        let icon = elem_t.querySelector('i.filtericon');
        icon.classList.remove("fa-solid");
        icon.classList.add("fa-regular");
        icon.classList.remove("fa-circle-half-stroke");
        icon.classList.add("fa-circle");
    }
}

/**
 * set icon of Category type to reflect at least one but not all categories inside were selected
 * @param {*} ct_slug
 */
function setFilterCategoryTypeIconPartial(ct_slug) {
    let elem_t = document.querySelector('[data-pmap-slugt=' + CSS.escape(ct_slug) + '][data-pmap-type="category"]')
    if (elem_t) {
        let icon = elem_t.querySelector('i.filtericon');
        //
        icon.classList.remove("fa-regular");
        icon.classList.add("fa-solid");
        icon.classList.remove("fa-circle");
        icon.classList.add("fa-circle-half-stroke");
    }
}


/**
 * show a category on the map
 * set filter icon to active
 *
 * @param {*} ct_slug
 * @param {*} c_slug
 */
function showFilterCategory(ct_slug, c_slug) {
    map.addLayer(mapdata[currentmapname]['mapdatalayer'][ct_slug][c_slug]);

    // if no icon the event does not come from the filter. Therefore fetch the filter to properly set visual state
    let elem = document.querySelector('[data-pmap-slugt=' + CSS.escape(ct_slug) + '][data-pmap-slug=' + CSS.escape(c_slug) + '][data-pmap-type="item"]')

    if (elem) {
        let cicon = elem.querySelector('img.categoryicon');
        if (cicon) {
            cicon.classList.add("active");
        }
    }

    let historyicon = document.querySelector('[data-pmap-historycaticon=' + CSS.escape(c_slug) + ']');
    if (historyicon) {
        historyicon.classList.add("active");
    }
}


/**
 * hide a single category on the map
 * set filter icon to in-active
 *
 * @param {*} ct_slug
 * @param {*} c_slug
 */
function hideFilterCategory(ct_slug, c_slug) {
    map.removeLayer(mapdata[currentmapname]['mapdatalayer'][ct_slug][c_slug]);

    // if no icon the event does not come from the filter. Therefore fetch the filter to properly set visual state
    let elem = document.querySelector('[data-pmap-slugt=' + CSS.escape(ct_slug) + '][data-pmap-slug=' + CSS.escape(c_slug) + '][data-pmap-type="item"]')

    if (elem) {
        let cicon = elem.querySelector('img.categoryicon');
        if (cicon) {
            cicon.classList.remove("active");
        }
    }

    let historyicon = document.querySelector('[data-pmap-historycaticon=' + CSS.escape(c_slug) + ']');
    if (historyicon) {
        historyicon.classList.remove("active");
    }
}

// ################################################
//
// PRESET

var presetitemtext = '';

/**
 * Initialize Presets
 * 
 */
function initPreset() {
    // show Presets, make them editable and add event listeners
    initPresetElem('presettext1');
    initPresetElem('presettext2');
    initPresetElem('presettext3');
}

/**
 * Initialize the preset item
 * 
 * @param {*} presetid 
 * @returns 
 */
function initPresetElem(presetid) {
    // load preset in local object
    var lc_storedpreset = localStorage.getItem(presetid);
    if (!lc_storedpreset) {
        return false;
    }
    var tmp_storedpreset = JSON.parse(lc_storedpreset);

    const presetElement = document.querySelector(`#${presetid}`);
    // set name
    presetElement.innerText = tmp_storedpreset['name'];
    // make link active
    presetElement.classList.remove('disabled');

    // make it editable + storeable
    initPresetEditable(presetid);
}


/**
 * Make Preset-Element editable on double click, Handle regular click
 * 
 * @param {*} presetid Element to become editable
 */
function initPresetEditable(presetid) {
    var element = document.getElementById(presetid);
    element.contentEditable = false;

    // on doubleclick make the element editable, on the second doubleclick disable edit mode
    element.addEventListener('dblclick', function (e) {
        e.preventDefault();
        var elem = e.target;

        if (elem.isContentEditable) {
            // Disable Editing
            elem.contentEditable = false;
            setPresetName(e.target);
        } else {
            // Start Edit Mode
            presetitemtext = elem.innerText;
            elem.contentEditable = true;
            elem.focus();
            selectElementContents(elem);
        }
    });

    // on blur save the new name
    element.addEventListener('blur', function (e) {
        e.target.contentEditable = false;
        setPresetName(e.target);
    });

    // on enter save the new name
    element.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            e.target.contentEditable = false;
            setPresetName(e.target);
        }
    });

    // after click wait some milliseconds. If the element remain not editable it's a click. 
    // If it becomes editable, the click was just the first of the doubleclick
    element.addEventListener('click', function (e) {
        //console.log('click elem ' + e.detail);
        setTimeout(function () {
            // if the element remain un-editable after 300ms we have a valid click not a double click
            if (e.target.isContentEditable == false) {
                activatePreset(e.target.id);
            }
        }, 400);
    });
}


/**
 * Save the new preset name in local storage
 * 
 * @param {*} presetelem 
 */
function setPresetName(presetelem) {
    // check if preset name had changed
    if (presetitemtext && presetitemtext != presetelem.innerText) {
        // load preset in local object
        var lc_storedpreset = localStorage.getItem(presetelem.id);
        if (!lc_storedpreset) {
            return false;
        }
        var tmp_storedpreset = JSON.parse(lc_storedpreset);
        // change name
        tmp_storedpreset['name'] = presetelem.innerText;
        // save preset
        localStorage.setItem(presetelem.id, JSON.stringify(tmp_storedpreset));

    }
    presetitemtext = null;
}


/**
 * Load and activate the selected preset
 * 
 * @param {*} elemname 
 */
function activatePreset(elemname) {
    // load preset in local object
    var lc_storedpreset = localStorage.getItem(elemname);
    if (!lc_storedpreset) {
        return false;
    }
    var tmp_storedpreset = JSON.parse(lc_storedpreset);
    filterstate = tmp_storedpreset['data'];
    renderFilterState();

    toastSuccess('Preset &raquo;' + tmp_storedpreset['name'] + '&laquo; loaded');
}


/**
 * Save current filterstate as a preset
 * 
 * @param {*} elemid 
 */
function saveAsPreset(elemid) {
    const presetelem = document.getElementById(elemid);
    const presetstore = new Object();

    presetstore['id'] = presetelem.id;
    presetstore['name'] = presetelem.innerText;
    presetstore['data'] = filterstate;
    localStorage.setItem(presetelem.id, JSON.stringify(presetstore));
    toastSuccess('Preset &raquo;' + presetstore['name'] + '&laquo; saved');

    // make link active and editable
    initPresetEditable(presetelem.id);
    presetelem.classList.remove('disabled');
}



// ################################################
//
// HISTORY

/**
 * Add element to the history on the topmost position.
 * Takes care the history never excced MAX_HISTORY_LEN elements
 * Renders the history
 *
 * @param {*} ct_slug
 * @param {*} c_slug
 * @param {*} name
 */
function addHistory(ct_slug, c_slug, name) {
    // check if already in history, if remove it from array
    let pos = findElemInHistory(history, ct_slug, c_slug);
    if (pos !== false) {
        history.splice(pos, 1);
    }

    // add element to topmost position
    let data_push = { ct_slug: ct_slug, c_slug: c_slug, name: name };
    history.unshift(data_push);

    // limit length of history
    history = history.slice(0, MAX_HISTORY_LEN);

    // enable element in the filter
    filterstate[ct_slug][c_slug] = true;

    renderHistory();
}


/**
 * render the history from the history array into the sidebar
 */
function renderHistory() {
    const history_dom = document.querySelector("#sidebarhistory");
    const tpl_historyhead = document.querySelector("#tplhistoryheader")
    const tpl_history = document.querySelector("#tplhistory")

    // remove  all history items
    while (history_dom.firstChild) {
        history_dom.removeChild(history_dom.firstChild);
    }
    // add history header
    history_dom.append(tpl_historyhead.content.cloneNode(true));

    // add history elem
    for (const hitem of history) {
        let tpl_history_clone = tpl_history.content.cloneNode(true);
        // show icon
        let history_icon = tpl_history_clone.querySelector("img.categoryicon");
        history_icon.src = category_lookuptable[hitem.c_slug].icon;
        history_icon.setAttribute('data-pmap-historycaticon', hitem.c_slug);
        // if active in filter also show active in history
        if (filterstate[hitem.ct_slug][hitem.c_slug] == true) {
            history_icon.classList.add("active");
        }

        tpl_history_clone.querySelector(".sidebar-link span").textContent = category_lookuptable[hitem.c_slug].name;
        tpl_history_clone.querySelector('[data-pmap-slugt=""]').setAttribute('data-pmap-slugt', hitem.ct_slug);
        tpl_history_clone.querySelector('[data-pmap-slug=""]').setAttribute('data-pmap-slug', hitem.c_slug);
        if (checkAddMarkerPermission(category_lookuptable[hitem.c_slug].type)) {
            let action_link = tpl_history_clone.querySelector(".history-action");
            action_link.classList.remove("d-none");
            action_link.setAttribute('data-pmap-slugt', hitem.ct_slug);
            action_link.setAttribute('data-pmap-slug', hitem.c_slug);
        }

        history_dom.append(tpl_history_clone);
    }

    localStorage.setItem('history', JSON.stringify(history));
}


/**
 * Find an element in the history
 *
 * @param {*} arr
 * @param {*} ct_slug
 * @param {*} c_slug
 * @returns index number or false
 */
function findElemInHistory(arr, ct_slug, c_slug) {
    for (let i = 0; i < arr.length; i++) {
        // console.log(arr[i]['ct_slug'], ct_slug, arr[i]['c_slug'], c_slug);
        if (arr[i]['ct_slug'] == ct_slug && arr[i]['c_slug'] == c_slug) {
            return (i);
        }
    }
    return false;
}



// ################################################
//
// LOGIN / LOGOUT Handling

document.getElementById("loginform").addEventListener("submit", onEventSubmitLoginForm);
document.getElementById('logoutLink').addEventListener('click', function () { Logout(); });

/**
 * Event Handler for LoginForm,
 * Fires  when the form is submitted
 *
 * @param {*} e
 */
function onEventSubmitLoginForm(e) {
    e.preventDefault();

    const formData = new FormData(e.target);
    //console.log('### onEventSubmitLoginForm');

    if (formData.get("loginusername") == '' || formData.get("loginpassword") == '') {
        butterup.toast({
            message: 'Playername and Password are required',
            icon: true,
            type: 'warning',
        });
        return;
    }

    closeModalById('loginModal');

    const myHeaders = new Headers();
    myHeaders.append("Content-Type", "application/json");

    const raw = JSON.stringify({
        "name": formData.get("loginusername"),
        "password": formData.get("loginpassword")
    });

    const requestOptions = {
        method: "POST",
        headers: myHeaders,
        body: raw,
        redirect: "follow"
    };

    fetch("/api/login", requestOptions)
        .then((response) => response.text())
        .then((result) => LoginHandler(result))
        .catch((error) => toastError(error, 'Login Error'));
}


/**
 * Called if /api/login answers
 * Function handles Login
 *
 * @param {*} result
 */
function LoginHandler(result) {
    result_obj = JSON.parse(result);
    if (!result_obj.success) {
        butterup.toast({ message: 'Login Error: ' + result_obj.message, icon: true, type: 'warning' });
        return;
    }
    logInUser(result_obj.data.name, result_obj.data.token, null);
}

/**
 * On load/reload after social login.
 * var loginmessage is provided by server and injected into script section of the page HTML
 * @returns
 */
function LoginFromHTML() {
    var msg = null;
    if (loginmessage) {
        try {
            msg = JSON.parse(loginmessage);
        } catch (e) {
            return false;
        }
        logInUser(msg.name, msg.token, msg.avatar);
    }
}

/**
 * Called after successful login
 * @param {*} name
 * @param {*} token
 * @param {*} avatar
 */
function logInUser(name, token, avatar) {
    fetchUserProfile(token);
    handleLogin(name, avatar);

    Cookies.set('atok', token);
    Cookies.set('username', name);
    Cookies.set('useravatar', avatar);

    butterup.toast({ message: 'Willkommen ' + name, icon: true, type: 'success', toastLife: 2500 });
}

/**
 * Fetch the user profile via the API
 * @param {*} token
 */
function fetchUserProfile(token) {
    const myHeaders = new Headers();
    myHeaders.append("Authorization", "Bearer " + token);
    myHeaders.append("Accept", "application/json");
    myHeaders.append("Content-Type", "application/json");

    const requestOptions = {
        method: "GET",
        headers: myHeaders,
        redirect: "follow"
    };

    fetch("/api/profile", requestOptions)
        .then((response) => response.json())
        .then((result) => onGetUserProfile(result))
        .catch((error) => toastError(error, 'Error while fetching your profile'));;
}

/**
 * Response callback for fetchUserProfile()
 * store user profile in global variable
 * @param {*} result
 */
function onGetUserProfile(result) {
    if(!result && result.result === 'found') {
        return;
    }

    userprofile = result;

    initClan();
    initLocationScope();
}

/**
 * Check if user has the permission or is owner of a entry
 * @param {*} userpermission Permission String
 * @param {*} elem_userid  UserID of DB entry
 * @returns true if one condition matches, otherwise false
 */
function hasUserPermission(userpermission, elem_userid) {
    // if user has the permission by role or is owner of the elem
    if (userprofile && userprofile.user && (checkPermission(userpermission) || elem_userid === userprofile.user.id)) {
        return (true);
    }

    return (false);
}

/**
 * True if userpermission is in the permissions of the user
 * @param {*} userpermission
 * @returns
 */
function checkPermission(userpermission) {
    if(!userprofile || !userprofile.user || !userpermission) return false;

    for (let perm in userprofile.permissions) {
        if (userprofile.permissions[perm] == userpermission) return true;
    }
    return false;
}


/**
 * Shows the Login Link and hides the User Dropdown and clears the Username and Avatar
 */
function showLoginLink() {
    const elem_loginlink = document.getElementById("loginLink");
    const elem_username = document.getElementById("navUsername");
    const elem_avatar = document.getElementById("avatar");
    const elem_userdd = document.getElementById("userDropdown");

    elem_avatar.src = '/images/avatar.svg';
    elem_userdd.classList.add("d-none");
    elem_loginlink.classList.remove("d-none");
    elem_username.innerText = '';

    // set user to logged out
    user_is_loggedin = false;
}


/**
 * Called after a successfull Login.
 * 
 * Hides the Login Link and shows the User Dropdown and populates the Username and Avatar
 * @param {*} username
 */
function handleLogin(username, avatar) {
    const elem_loginlink = document.getElementById("loginLink");
    const elem_username = document.getElementById("navUsername");
    const elem_userdd = document.getElementById("userDropdown");

    elem_loginlink.classList.add("d-none");
    elem_userdd.classList.remove("d-none");
    elem_username.innerText = username;

    const elem_avatar = document.getElementById("avatar");
    if (avatar) {
        elem_avatar.classList.remove("d-none");
        elem_avatar.src = avatar;
    } else {
        elem_avatar.src = '/images/avatar.svg';
    }

    // set user to loggedIn
    user_is_loggedin = true;
}

/**
 * if user logout
 */
function Logout() {
    Cookies.remove('atok');
    Cookies.remove('username');
    Cookies.remove('useravatar');
    history = [];
    renderHistory();
    showLoginLink();
}


/**********************************************
 * Profile Dropdown
 */

/**
 * Initialize the location scope selection
 */
function initLocationScope() {
    LocationScopeRadiosInit();
    LocationScopeRadiosHandler();
}


/**
 * Initialize the location scope radio buttons
 * Reads the current location scope from localStorage and sets the radio buttons accordingly
 * If no location scope is set, it defaults to 'all'.
 */
function LocationScopeRadiosInit() {

    locscopemsg = document.getElementById('locationscopemsg')

    switch (currentlocationscope) {
        case 'all':
            document.getElementById('radioScopeAll').checked = true;
            locscopemsg.textContent = '';
            break;
        case 'me':
            document.getElementById('radioScopeMe').checked = true;
            locscopemsg.textContent = 'only your locations';
            break;
        case 'clan':
            // if set to clan, but user has not selected a clan, fallback to all as default
            if(currentclan) {
                document.getElementById('radioScopeClan').checked = true;
                locscopemsg.textContent = 'only your and your clan locations';
            } else {
                document.getElementById('radioScopeAll').checked = true;
                currentlocationscope = 'all'; 
                locscopemsg.textContent = '';
        }
            break;
    }
}      


/**
 * Set the event listeners for the location scope radio buttons
 * Event stores selection to currentlocationscope and loca1Storage "locationscope"
 */
function LocationScopeRadiosHandler() {
    const radioButtons = document.querySelectorAll('input[name="radioLocationScope"]');
    radioButtons.forEach(radio => {
        radio.addEventListener('change', function (e) {
            if (this.checked) {
                switch (this.id) {
                    case 'radioScopeAll':
                        currentlocationscope = 'all';
                        break;
                    case 'radioScopeMe':
                        currentlocationscope = 'me';
                        break;
                    case 'radioScopeClan':
                        currentlocationscope = 'clan';
                        break;
                }
                localStorage.setItem('locationscope', currentlocationscope);
                window.location.reload();
            }
        });
    });
}


/**
 * Initialize the clan selection in the profile dropdown
 */
function initClan() {

    const elem_clanLink = document.getElementById('selectClanLink');
    const elem_clanRadio = document.getElementById('radioScopeClan');

    if (userprofile && userprofile.user && userprofile.user.guild_list) {
        // user has clans according to discord
        // setup clan select modal
        initClanSelect(JSON.parse(userprofile.user.guild_list));

        // radio button for clan scope
        // if user has already selected a clan
        if (currentclan) {
            elem_clanRadio.disabled = false;
            setClanRadioLabel('Clan <span class="small">(' + JSON.parse(currentclan).name + ')</span>');
            elem_clanLink.textContent = 'Change Clan';
        }

        // show UI elements
        elem_clanLink.closest('li').classList.remove('d-none');
        elem_clanRadio.closest('li').classList.remove('d-none');
        elem_clanLink.addEventListener('click', selectClanLinkClickHandler);
    } else {
        // user is not in a clan - hide anything
        elem_clanLink.closest('li').classList.add('d-none');
        elem_clanRadio.closest('li').classList.add('d-none');
    }
}


/**
 * Handler for the select clan link click in the profile dropdown
 * On Click the modal for clan selection is shown
 * 
 * @param {*} evt 
 */
function selectClanLinkClickHandler(evt) {
    const selectClanModalElement = document.getElementById('clanselectModal');
    const selectClanModal = bootstrap.Modal.getOrCreateInstance(selectClanModalElement)
    selectClanModal.show();
}


/**
 * Prepare list of clans in the clan select modal
 * 
 * @param {*} clans 
 */
function initClanSelect(clans) {
    const clanddnew_tpl = document.querySelector("#tplddclans");
    const clandd_list = document.querySelector("#ddclanlist");

    for (const citem of clans) {

        // new user modal
        const clanddnew_tpl_clone = clanddnew_tpl.content.cloneNode(true);
        const ddnewitem = clanddnew_tpl_clone.querySelector('a');
        ddnewitem.textContent = citem.name;
        ddnewitem.addEventListener("click", onclanSelect);
        clanddnew_tpl_clone.querySelector('[data-pmap-clanid=""]').setAttribute('data-pmap-clanid', citem.id);
        clandd_list.append(clanddnew_tpl_clone);
    }

}

/**
 * Handler for the clan selection in the clan select modal
 * @param {*} evt 
 */
function onclanSelect(evt) {
    evt.preventDefault();
    const clanid = evt.currentTarget.getAttribute('data-pmap-clanid');

    if (userprofile && userprofile.user && userprofile.user.guild_list) {
        // user has clans according to discord
        let clanlist = JSON.parse(userprofile.user.guild_list);
        currentclan = JSON.stringify(getClanByID(clanid));
        localStorage.setItem('clan', currentclan);
        document.getElementById('radioScopeClan').disabled = false;
        setClanRadioLabel('Clan <span class="small">(' + JSON.parse(currentclan).name + ')</span>');
    }

    closeModalById('clanselectModal');
}


/**
 * Setter for the clan radio label  
 * @param {*} clanname 
 */
function setClanRadioLabel(clanname) {
    const elem_clanRadioLabel = document.getElementById('radioScopeClanLabel');
    if (elem_clanRadioLabel) {
        elem_clanRadioLabel.innerHTML = clanname;
    }
}


/**
 * find Clan in userprofile.user.guild_list by id
 * @param {*} needle 
 * @returns Guild Object or undefined if not found
 */
function getClanByID(needle) {
    if (userprofile && userprofile.user && userprofile.user.guild_list) {
        // user has clans according to discord
        let clanlist = JSON.parse(userprofile.user.guild_list);
        for (const citem of clanlist) {
            if (citem.id == needle) {
                return citem;
            }
        }
    }
}


/***********************************************
 * INITIALIZE
 */

/**
 * Initialize anything required BEFORE the map and data structures is initialized
 *
 */
function init() {
    initLogin();
    initPreset();
}


/**
 * Check if user is logged in and set the navbar accordingly
 */
function initLogin() {
    const cookie_token = Cookies.get('atok');
    const cookie_user = Cookies.get('username');

    fetchUserProfile(cookie_token);

    if (cookie_token && cookie_user) {
        handleLogin(cookie_user, Cookies.get('useravatar'));
    } else {
        showLoginLink();
    }
}


/**
 * After the map has been loaded add some eventListeners and restore proper state of the map
 * @param {*} map
 */
function initMapActions(map) {

    map.addEventListener("basemapChange", handleMapChange);
    map.addEventListener("zoomend", handleMapZoomChange);
    map.addEventListener("moveend", handleMapMoveChange);

    getUserFilterSettings(); // restore filter settings from localstorage
    getUserHistory();
    getUserMapSettings(); // restore last pos and zoom level
}


/**
 * Set last postion and zoom level for each map.
 *
 * @returns false if setting not found in local storage
 */
function getUserMapSettings() {
    // if a location should get highlighted and it's not server specfic or location server is current server
    if (show_marker && currentserver && (!show_marker['server_id'] || (show_marker['server_id'] && currentserver && show_marker['server_id'] == currentserver))) {
        // if neccessary, activate map the marker is on
        basemapSwithMap(show_marker['map_id'], show_marker['loc'].mapname);
        // set map to location position and zoom level
        map.setView([show_marker['loc'].lat, show_marker['loc'].lon], 6);
        // make location type visible and enable in filter
        filterstate[reduceString(show_marker['loc'].cattype_slug)][reduceString(show_marker['loc'].cat_slug)] = true;
        renderFilterState();

        MarkerInfo(show_marker['marker']);
        removeURLParameter('p');
        return;
    }

    // no specific location requested, restore previous view (Map/Position/Zoom)
    const lc_usermapsettings = localStorage.getItem('usermapsettings');
    if (!lc_usermapsettings) {
        return false;
    }
    usermapsettings = JSON.parse(lc_usermapsettings);

    if (usermapsettings[currentmapname]) {
        // set location from former session
        map.setView([usermapsettings[currentmapname].y, usermapsettings[currentmapname].x], usermapsettings[currentmapname].zoom);
    }
}



/**
 * If a "p" parameter is given in the URL one location should be highlighted
 * 
 */
function checkMarkerHighlight() {
    // did we got a position from the get parameter?
    let params = new URLSearchParams(document.location.search);
    let pparam = params.get("p");

    if (pparam && pparam.match(/^\d{1,6}$/)) {
        fetch('/api/pdlocations?l=' + pparam)
            .then(response => response.json())
            .then(data => setMarkerHighlight(data))
            .catch(error => toastError(error, 'Error while fetching a location'));
    }
}

/**
 * Calback after fetch single location in checkMarkerHighlight()
 * prepare neccessary actions to show detailed location
 * 
 * @param {*} data 
 */
function setMarkerHighlight(data) {
    if (data.length == 1) {
        // if location is on a different server, offer swithcing servers
        if (currentserver && data[0].pdserver_id && data[0].pdserver_id != currentserver) {
            let tmp_slist = serverlist;
            // console.log('servers', serverlist);
            const wrongServerModalElement = document.getElementById('wrongserverModal');
            document.getElementById('wrongserverShould').innerHTML = tmp_slist[data[0].pdserver_id];
            document.getElementById('wrongserverIs').innerHTML = tmp_slist[currentserver];

            const wrongserverSwitchElem = document.getElementById('wrongserverSwitch');
            wrongserverSwitchElem.setAttribute('data-pmap-serverid', data[0].pdserver_id);
            wrongserverSwitchElem.addEventListener("click", onServerSelect);

            const wrongServerModal = bootstrap.Modal.getOrCreateInstance(wrongServerModalElement)
            wrongServerModal.show();
        } else {
            // if no specific or correct server prepare to show location
            show_marker = [];
            show_marker['location_id'] = data[0].pd_id;
            show_marker['map_id'] = data[0].map_id;
            show_marker['server_id'] = data[0].pdserver_id;
            show_marker['loc'] = data[0];
            show_marker['marker'] = null;
        }
    }
}


/**
 * Users without a server in the local storage we treat as new users and force
 * them to select a server first.
 * @returns bool hasServer
 */
function userHasServer() {
    currentserver = localStorage.getItem('pdserver');
    if (!currentserver) {
        const newUserModalElement = document.getElementById('serverselectModal');
        const newUserModal = bootstrap.Modal.getOrCreateInstance(newUserModalElement)
        newUserModal.show();
        return (false);
    }
    return (true);
}


/**
 * get filter settings from local storage
 * Adds category types and categories which were added in the meantime to the stored object
 */
function getUserFilterSettings() {
    var lc_filterstate = localStorage.getItem('filterstate');

    if (lc_filterstate) {
        storage_filterstate = JSON.parse(lc_filterstate);

        // walk through emtpy filterstate from categories, add Categorie Types and Categories not exisiting in the stored data
        // because they were added in the meantime
        for (let ct_slug in filterstate) {
            if (!storage_filterstate[ct_slug]) {
                storage_filterstate[ct_slug] = new Object();
                storage_filterstate[ct_slug]['_state'] = 0;
            }
            // iterate over categories in current category type
            for (let c_slug in filterstate[ct_slug]) {
                if (c_slug == '_state') { continue; }
                if (!storage_filterstate[ct_slug][c_slug]) {
                    storage_filterstate[ct_slug][c_slug] = false;
                }
            }
        }

        filterstate = storage_filterstate;
    } else {
        // if user ha no filters let's assume it's a new user and set all categories to visible
        filterShowAll();
    }
    renderFilterState();
}

/**
 * get History from Local Storage and activates it on the map
 */
function getUserHistory() {
    var lc_history = localStorage.getItem('history');

    if (lc_history) {
        history = JSON.parse(lc_history);
        renderHistory();
    }
}


/**
 * Switch Maps via basemapsSwitch
 * mimicks ui switch
 * 
 * @param {*} mapid 
 * @param {*} maptechname 
 */
function basemapSwithMap(mapid, maptechname) {
    if (mapdata[currentmapname]['mapid'] != mapid) {
        // switch to right map
        let sbasemap = document.getElementById('LSwitchBasemap-' + maptechname)
        if (sbasemap) {
            sbasemap.click();
            sbasemap.classList.remove('hidden');
        }
    }
}

/**
 * Handles the basemap change event.
 * @param {Object} event - The event object.
 */
function handleMapChange(event) {
    prevmapname = currentmapname;
    currentmapname = reduceString(event.name);

    localStorage.setItem('paxmap', currentmapname);

    // restore last pos and zoom level
    getUserMapSettings();

    // get filter-settings from local storage
    getUserFilterSettings();

    ActivateMap(currentmapname, prevmapname);
}


/**
 * Event handler for Map onZoomChange event
 * persist the zoom level on the current map
 *
 * @param {event} event
 */
function handleMapZoomChange(event) {
    // store current zoom to usersettings
    usermapsettings[currentmapname].zoom = event.target.getZoom();
    persistUserMapSettings();

    textSizeByZoom(event.target.getZoom());
}


/**
 * Event handler for Map onMove event
 * persist the x/y position on the current map
 *
 * @param {*} event
 */
function handleMapMoveChange(event) {
    let pos = event.target.getCenter();
    usermapsettings[currentmapname].x = pos.lng;
    usermapsettings[currentmapname].y = pos.lat;

    persistUserMapSettings();
}


/**
 * External trigger to trigger click event  L.switchBasemap to change the map in a compatible manner
 *
 * requires patched L.switchBasemap with ID for the element the click event is attached to
 *
 * @param {E} name
 */
function switchMap(name) {
    const myElement = document.getElementById('LSwitchBasemap-' + name);
    if (myElement) {
        triggerEvent(myElement, 'click');
        myElement.classList.remove('hidden'); // show the current map element
    }
}


/**
 * restore last active map from localStorage
 */
function setLastMap() {
    // restore last active map
    var lc_currentmapname = localStorage.getItem('paxmap');
    if (lc_currentmapname) {
        currentmapname = lc_currentmapname;
        switchMap(currentmapname);
    }
}

/**
 * Write usermapsettings (zoom, x/y) for each map to localStorage
 * Used to restore map individual view state on map change or reload
 */
function persistUserMapSettings() {
    localStorage.setItem('usermapsettings', JSON.stringify(usermapsettings));
}

/**
 * ignore this event handler
 * @param {i} event
 */
function handleTestCase(event) {
    switchMap('Inis-Gallia');
}


// ################################################
//
// Autocomplete

/**
 * Initialize the Category search field
 */
function initCategorySearch() {
    var searchfield = document.getElementById('catsearch');

    searchfield.onfocus = function() {
        this.value = '';
    };

    const ac = new Autocomplete(searchfield, {
        maximumItems: 5,
        threshold: 2,
        onSelectItem: ({label, value}) => {
            onCategorySearched(label, value);
        }
    });

    // parse data in proper format for autosuggest
    let ac_data = new Array();
    for (const [ckey, cvalue] of Object.entries(category_lookuptable)) {
        ac_data.push({
            label: cvalue.name, 
            value: ckey + '|' + cvalue.ct
        });
    }
    ac.setData(ac_data);

    searchfield.blur(); // remove inital focus

}

/**
 * onEnter handler for Category search.
 * put found item to history, topmost position, activate filter and show on map
 * 
 * @param {*} label 
 * @param {*} value 
 */
function onCategorySearched(label, value) {

    document.getElementById('sidebardiv').scrollTop = 0;

    // empty searchfield after 3 secs, but only if it's not in use again
    setTimeout(function() {
        let searchfield =document.getElementById('catsearch');
        if(searchfield !== document.activeElement) {
            searchfield.value = '';
        }
    }, 3000);

    let result = value.split('|');
    showCategory(result[1], result[0]);
}

// ################################################
//
// Helper Functions

/**
* Find a location in the locations object by his id
*
* @param {*} id
* @returns id of location in locations object or null
*/
function findLocationById(id) {
    for (const [key, value] of Object.entries(locations)) {
        if (value.pd_id == id) {
            return key;
        }
    }
    return null;
}


// Helper Function to simplify strings
function reduceString(str) {
    return (str.toLowerCase().replace(/[^a-z]/g, ''));
}


function closeModalById(id) {
    var myModalEl = document.getElementById(id);
    var modal = bootstrap.Modal.getInstance(myModalEl)
    modal.hide();
}

/**
 * Create a V4 UUID
 * @returns string UUID
 */
function uuidv4() {
    return "10000000-1000-4000-8000-100000000000".replace(/[018]/g, c =>
        (+c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> +c / 4).toString(16)
    );
}


/**
 * Succes Toast Message
 * @param {*} msg
 * @param {*} title
 */
function toastSuccess(msg, title) {
    butterup.options.toastLife = 5000;
    butterup.toast({
        title: title,
        message: msg,
        icon: true,
        type: 'success',
        location: 'bottom-right',
        theme: 'brutalist',
    });
}

/**
 * Warning Toast Message
 * @param {*} msg
 * @param {*} title
 */
function toastWarn(msg, title) {
    butterup.options.toastLife = 5000;
    butterup.toast({
        title: title,
        message: msg,
        icon: true,
        type: 'warning',
        location: 'bottom-right',
        theme: 'brutalist',
    });
}

/**
 * Info Toast Message
 * @param {*} msg
 * @param {*} title
 */
function toastInfo(msg, title) {
    butterup.options.toastLife = 12000;
    butterup.toast({
        title: title,
        message: msg,
        icon: true,
        type: 'info',
        location: 'top-center',
        theme: 'brutalist',
    });
}

/**
 * Error Toast Message
 * @param {*} msg
 * @param {*} title
 */
function toastError(msg, title) {
    butterup.options.toastLife = 5000;
    butterup.toast({
        title: title,
        message: msg,
        icon: true,
        type: 'error',
        location: 'bottom-right',
        theme: 'brutalist',
    });
}



/**
 * Set font size of all text-markers according to the zoom factor
 * @param {*} zoom 
 */
function textSizeByZoom(zoom = 1) {
    var factor = 1 + (zoom - 1) * 0.5;
    document.querySelectorAll('#map .text-label').forEach(function(el) {
        el.style.fontSize  = `${factor}em`;
    });
}


/**
 * Select the inner Text of the element
 * 
 * taken from https://stackoverflow.com/questions/6139107/programmatically-select-text-in-a-contenteditable-html-element
 * @param {*} el 
 */
function selectElementContents(el) {
    var range = document.createRange();
    range.selectNodeContents(el);
    var sel = window.getSelection();
    sel.removeAllRanges();
    sel.addRange(range);
}


/**
 * Removes a GET Parameter from the browser location URL
 * 
 * After a page has been called with the parameter we remove him.
 * 
 * @param {*} paramName 
 */
function removeURLParameter(paramName) {
    const url = new URL(window.location.href);
    url.searchParams.delete(paramName);
    window.history.replaceState({}, '', url);
}


/**
 * Copy text to clipboard
 * 
 * @param {*} text 
 */
function copyToClipboard(text) {
    if (navigator && navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
            toastSuccess('Text copied to clipboard');
        }).catch(err => {
            toastError('Could not copy text: ', err);
        });
    } else {
        toastError('Clipboard API not supported');
    }
}


/**
 * A function to set multiple attributes.
 * elmnt is the element.
 * attributesToSet is/are the attribute(s).
 * Example Call: setMultipleAttributes(elem, {disabled: '', style: 'color:white; background-color:blue;'});
 */
function setMultipleAttributesonElement(elements, elemAttributes) {
    elements.forEach(element => {
        Object.keys(elemAttributes).forEach(attribute => {
            element.setAttribute(attribute, elemAttributes[attribute]);
        });
    });
}

/**
 * Event Dispatcher
 *
 * Anwendung:
 *   const myElement = document.getElementById('my-element');
 *   myElement.addEventListener('click', e => console.log(e.detail));
 *   triggerEvent(myElement, 'click', { username: 'bob' });
 *
 * Credits: https://www.30secondsofcode.org/js/s/trigger-event/
 *
 * @param {*} el
 * @param {*} eventType
 * @param {*} detail
 * @returns
 */
const triggerEvent = (el, eventType, detail) =>
    el.dispatchEvent(new CustomEvent(eventType, { detail }));
;
