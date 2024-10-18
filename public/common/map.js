
// array with basemaps is in the format understood by L.basemapsSwitcher
var currentmapname = 'ancien';
var prevmapname = '';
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
        name: 'Inis-Gallia'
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

// create mapdata object to store map locations in layers
var mapdata = new Object();

basemaps.forEach((mapval) => {
    mapname = reduceString(mapval.name);
    mapdata[mapname] = new Object();
    // location gets data of each location for later processing
    mapdata[mapname]['locations'] = new Object();
    // datalayer is master-maplaser to held all locations of a map
    // if we enable a map we'll addLayer() with his data and removeLayer for previous map
    mapdata[mapname]['mapdatalayer'] = new Object();
});
//console.log('mapdata', mapdata);

// array with basemaps is in the format understood by L.basemapsSwitcher
// https://github.com/clavijojuan/L.switchBasemap
new L.basemapsSwitcher(basemaps, {
    position: 'bottomleft'
}).addTo(map);


// fetch categories and locations from the API. If bth are fetched process them in fetchCategoriesAndLocations()
async function fetchCategoriesAndLocations() {
    const [categoriesResponse, locationsResponse] = await Promise.all([
        fetch('/api/categories'),
        fetch('/api/pdlocations')
    ]);

    const locations = await locationsResponse.json();
    const categories = await categoriesResponse.json();

    return [categories, locations];
}

// resolves the promise from the multiple fetch(), categories and locatoins were fetched and ready for further processing
fetchCategoriesAndLocations().then(([categories, locations]) => {
    // parse categories into data structure
    var mapobjectcategories = CreateMapCategorystorage(categories);
    console.log('mapobjectcategories', mapobjectcategories);

    /*
    * parse locataions in data structures and map layers
    */
    FillMapdata(locations, mapdata);
    //console.log('mapobjectcategories', mapobjectcategories);

    ActivateMap(currentmapname, prevmapname);
    
}).catch(error => {
    console.error('Error fetching locations:', error);
});


// event listener for map changes
map.addEventListener("basemapChange", function(event) {
    prevmapname = currentmapname;
    currentmapname = reduceString(event.name);
    console.log('switched map from ' + prevmapname + ' to ' + currentmapname);
    ActivateMap(currentmapname, prevmapname);
});


/*
    Parse the Categories from the API into a structured Object
*/
function CreateMapCategorystorage(categories) {
    //console.log('api/categories', categories);

    var mapobjectcategories = new Object();

    for (let key in categories) {
        var c_slug = reduceString(categories[key].cat_slug);
        var ct_slug = reduceString(categories[key].cattype_slug);

        // create category and subcategories in mapobjectcategories
        // category type in object?
        if(! mapobjectcategories.hasOwnProperty(ct_slug)) {
            mapobjectcategories[ct_slug] = {slug: ct_slug, name: categories[key].catype_name};
            mapobjectcategories[ct_slug]['categories'] = new Object();
            // add a map layer for this category into each map
            basemaps.forEach((mapval) => {
                mapname = reduceString(mapval.name);
                mapdata[mapname]['mapdatalayer'][ct_slug] = new Object();
            });
        }
        if(! mapobjectcategories[ct_slug]['categories'].hasOwnProperty(c_slug)) {
            mapobjectcategories[ct_slug]['categories'][c_slug] = {slug: c_slug, name: categories[key].cat_name};
            // add a map layer for this subcategory into each map
            basemaps.forEach((mapval) => {
                mapname = reduceString(mapval.name);
                mapdata[mapname]['mapdatalayer'][ct_slug][c_slug] = L.layerGroup(); 
                // mapdata[mapname]['mapdatalayer'][ct_slug][c_slug].addTo(map);
            });
        }
    }

    return(mapobjectcategories);  
}

/*
* parse locations into data structure "Mapdata" and map markers to the layer
*/
function FillMapdata(locations, mapdata) {
    console.log('api/pdlocations', locations);
    for (let key in locations) {
        var ct_slug = reduceString(locations[key].cattype_slug);
        var c_slug = reduceString(locations[key].cat_slug);
        // add marker
        // console.log('in fillMpadata', mapdata[locations[key].pd_map]['mapdatalayer'][ct_slug][c_slug]);
        var text = '('+locations[key].pd_id+')' + locations[key].pd_map + ' - ' + locations[key].cattype_slug + ' / ' + locations[key].cat_slug + '(' +[locations[key].lon + ' : '+ locations[key].lat]+ ')';
        var Marker = new L.Marker([locations[key].lon, locations[key].lat], {
            draggable: true,
            myCustomId: locations[key].pd_id
            }).bindPopup(text);
        Marker.on('dragend', function(e) {
            OnEventMarkerDragged(e)
        });
        mapdata[locations[key].pd_map]['mapdatalayer'][ct_slug][c_slug].addLayer(Marker);
    }
}

/*
* Methode feuert, wenn ein Marker verschoben wurde
*/
function OnEventMarkerDragged(e) {
    console.log('marker drag End with location ID: ', e.target.options.myCustomId + ' to: ' +  e.target.getLatLng().lat.toFixed(0) + ' : ' +  e.target.getLatLng().lng.toFixed(0));
}

function ActivateMap(newmap, oldmap) {
    // remove old map
    if(oldmap) {
        for(let ct_slug in mapdata[oldmap]['mapdatalayer']) {
            for(let c_slug in mapdata[oldmap]['mapdatalayer'][ct_slug]) {
                map.removeLayer(mapdata[oldmap]['mapdatalayer'][ct_slug][c_slug]);
            }
        } 
    }
    // activate newmap
    if(newmap) {
        for(let ct_slug in mapdata[newmap]['mapdatalayer']) {
            for(let c_slug in mapdata[newmap]['mapdatalayer'][ct_slug]) {
                mapdata[newmap]['mapdatalayer'][ct_slug][c_slug].addTo(map);
            }
        }
    }
}

// Helper Function to simplify strings
function reduceString(str) {
    return (str.toLowerCase().replace(/[^a-z]/g, ''));
}