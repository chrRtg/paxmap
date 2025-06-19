<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="RtgQUack">
    <title>PaxmaP – Interactive Map for Pax Dei MMO</title>
    <meta name="description"
        content="PaxmaP is the ultimate interactive map for the Pax Dei MMO. Discover locations, resources, and secrets across Merrie, Kerys, Inis Gallia, Lyonesse, and Ancien." />
    <meta name="keywords"
        content="Pax Dei, interactive map, PaxmaP, MMO, Merrie, Kerys, Inis Gallia, Lyonesse, Ancien, resources, secrets, minables, animals, plants" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="PaxmaP – Interactive Map for Pax Dei MMO" />
    <meta property="og:description"
        content="PaxmaP is the ultimate interactive map for the Pax Dei MMO. Discover locations, resources, and secrets across Merrie, Kerys, Inis Gallia, Lyonesse, and Ancien." />
    <meta property="og:url" content="https://map.paxtools.info/" />
    <meta property="og:image" content="https://map.paxtools.info/common/paxmap-preview.png?v=250608" />
    <meta property="og:image:height" content="630">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:alt" content="PaxmaP – Interactive Map for Pax Dei MMO">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="PaxmaP – Interactive Map for Pax Dei MMO">
    <meta name="twitter:description"
        content="PaxmaP is the ultimate interactive map for the Pax Dei MMO. Discover locations, resources, and secrets across Merrie, Kerys, Inis Gallia, Lyonesse, and Ancien.">
    <meta name="twitter:image:width" content="1200">
    <meta name="twitter:image:height" content="630">
    <meta name="twitter:image:alt" content="PaxmaP – Interactive Map for Pax Dei MMO">
    <meta name="twitter:image" content="https://map.paxtools.info/common/paxmap-preview.png?v=250608">

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">


    <!-- Bootstrap core CSS -->
    <link href="/common/bootstrap.min.css" rel="stylesheet">
    <script src="/common/bootstrap.bundle.min.js"></script>
    <script src='/common/autocomplete.js'></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css"
        integrity="sha512-9xKTRVabjVeZmc+GUW8GgSmcREDunMM+Dt/GrzchfN8tkwHizc5RP4Ok/MXFFy5rIjJjzhndFScTceq5e6GvVQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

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

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@drustack/leaflet.resetview/dist/L.Control.ResetView.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@drustack/leaflet.resetview/dist/L.Control.ResetView.min.js"></script>

    <link href="/common/flag-icons/css/flag-icons.css" rel="stylesheet">


    <link href='/common/butterup.min.css' rel='stylesheet' />
    <script src='/common/L.switchBasemap.js'></script>
    <link href='/common/L.switchBasemap.css' rel='stylesheet' />
    <script>
        let loginmessage = '{!! Session::get('loginmessage') !!} ';
    </script>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside id="sidebar" class="collapsed">
            <div class="h-100" id="sidebardiv">
                <nav class="navbar navbar-expand sticky-top sidenav">
                    <div class="sidebar-search">
                        <form class="needs-validation" novalidate action="#">
                            <input type="text" class="sidebar-textinput autocomplete" id="catsearch"
                                placeholder="search for something" />
                        </form>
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
                            </span>
                        </div>
                        <div class="">
                            <form action="" id="addmarkerform">
                                <textarea id="inputdescription" name="description" rows="2"
                                    placeholder="Optional description"></textarea>
                            </form>
                        </div>
                        <div class="panebottom d-flex justify-content-between">
                            <a href="#" class="active-links addmarkerpaneclose"><i class="fa-solid fa-xmark"></i>
                                close</a>
                            <a href="#" class="active-links addmarkerpanesave"><i class="fa-solid fa-floppy-disk"></i>
                                save marker</a>
                        </div>
                        <div class="panehelp">Click into the map, drag marker to his position, then click 'save marker'
                        </div>
                    </div>

                    <ul class="sidebar-nav" id="sidebarpresets">
                        <li class="sidebar-header">
                            <div class="d-flex justify-content-between">
                                <span><i class="fa-solid fa-floppy-disk"></i> Presets</span>
                            </div>
                        </li>
                        <li class="sidebar-item">
                            <div class="preset-item">
                                <span id="presettext1" class="editable disabled">Preset 1</span>
                                <a href="#" class="history-action active-links float-right"
                                    onclick="saveAsPreset('presettext1'); return false;">save</a>
                            </div>
                        </li>
                        <li class="sidebar-item">
                            <div class="preset-item">
                                <span id="presettext2" class="editable disabled">Preset 2</span>
                                <a href="#" class="history-action active-links float-right"
                                    onclick="saveAsPreset('presettext2'); return false;">save</a>
                            </div>
                        </li>
                        <li class="sidebar-item">
                            <div class="preset-item">
                                <span id="presettext3" class="editable disabled">Preset 3</span>
                                <a href="#" class="history-action active-links float-right"
                                    onclick="saveAsPreset('presettext3'); return false;">save</a>
                            </div>
                        </li>
                    </ul>
                    <ul class="sidebar-nav" id="sidebarfilter">
                        <li class="sidebar-header">
                            <div class="d-flex justify-content-between">
                                <span><i class="fa-solid fa-filter"></i> Filter</span>
                                <span><a href="#" id="filter-show-all" class="active-links">
                                        <i class="fa-solid fa-circle"></i> show all</a></span>
                                <span><a href="#" id="filter-hide-all" class="active-links">
                                        <i class="fa-regular fa-circle"></i> hide all</a></span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>
        <!-- Main Component -->
        <div class="main">
            <nav class="navbar navbar-expand-md bg-primary">
                <div class="container-fluid px-0">
                    <button class="btn btn-lg" type="button" data-bs-theme="dark" id="asidetoggle">
                        <i class="fa-solid fa-angle-left pe-2"></i>
                    </button>
                    <a class="navbar-brand" href="#" id="asidetoggle2">PaxmaP</a>
                    <div id="locationscopemsg" class="small"></div>

                    <button class="navbar-toggler btn-sm" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation"><i
                            class="fa-solid fa-bars pe-2"></i></button>
                    <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                            <li class="nav-item main-item"><a class="nav-link" href="" data-bs-toggle="modal"
                                    data-bs-target="#helpModal">
                                    <i class="fa-solid fa-circle-info"></i> Help</a></li>
                            <li class="dropdown main-item">
                                <a class="nav-link dropdown-toggle" href="#" id="ddserverbtn" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-globe"></i> Select your Server</a>
                                <ul class="dropdown-menu" id="ddserverlist" aria-labelledby="ddserverbtn">
                                </ul>
                            </li>

                            <li class="dropdown main-item">
                                <a class="nav-link dropdown-toggle" href="#" id="ddlangbtn" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="fi fi-en"></span> English
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="ddlangbtn">
                                    <li><a class="dropdown-item" href="#" data-pmap-lang="en"
                                            onclick="onLangSelect(this);"><span class="fi fi-en"></span> English</a>
                                    </li>
                                    <li><a class="dropdown-item" href="#" data-pmap-lang="de"
                                            onclick="onLangSelect(this);"><span class="fi fi-de"></span> Deutsch</a>
                                    </li>
                                    <li><a class="dropdown-item" href="#" data-pmap-lang="fr"
                                            onclick="onLangSelect(this);"><span class="fi fi-fr"></span> Français</a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-item main-item"><a class="nav-link" href="#" id="loginLink""><b>Login</b></a></li>

                            <li class=" dropdown main-item" id="userDropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                                    id="navbarProfile" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <img src="" id="avatar" class="rounded-circle" height="26" alt="Avatar"
                                        loading="lazy" />
                                    &nbsp;<span id="navUsername" class="navusername"></span>
                                </a>
                                <form>
                                    <ul class="dropdown-menu" style="left: -94px; width:230px;"
                                        aria-labelledby="navbarProfile">
                                        <li>
                                            <h6 class="dropdown-header">Show locations for:</h6>
                                        </li>
                                        <li class="form-check" style="padding-left: 3em;">
                                            <input class="form-check-input" type="radio" name="radioLocationScope"
                                                id="radioScopeAll" checked>
                                            <label class="form-check-label" for="radioScopeAll">
                                                all
                                            </label>
                                        </li>
                                        <li class="form-check" style="padding-left: 3em;">
                                            <input class="form-check-input" type="radio" name="radioLocationScope"
                                                id="radioScopeMe">
                                            <label class="form-check-label" for="radioScopeMe">
                                                only mine
                                            </label>
                                        </li>
                                        <li class="form-check d-none" style="padding-left: 3em;">
                                            <input class="form-check-input" type="radio" name="radioLocationScope"
                                                id="radioScopeClan" disabled>
                                            <label class="form-check-label" for="radioScopeClan"
                                                id="radioScopeClanLabel">
                                                select Clan to enable
                                            </label>
                                        </li>
                                        <li class="d-none"><a class="dropdown-item" href="#"
                                                id="selectClanLink">Select
                                                Clan</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="#" id="logoutLink">Logout</a></li>
                                    </ul>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            <main class=" content">
                <div id="map">
                    <div role="tooltip" id="maptooltip" class="maptooltip hidden"></div>
                    <div id="tooltipstartposition"
                        style="position: absolute; width: 1px; height: 1px; z-index: 9999; top: 1px; left:30px">
                        &nbsp;</div>
                </div>
            </main>
            <footer class="mt-0 text-secondary">
                <p class="mb-0"><small><strong>&copy; 2025 by RtgQuack</strong> -All intellectual
                        property and assets related to <a href="https://playpaxdei.com/en-us" target="_blank"
                            class="text-secondary">Pax Dei
                            game</a> are reserved by <a href="https://themainframe.com/en/" target="_blank"
                            class="text-secondary">MAINFRAME INDUSTRIES</a>. This site
                        is fan-made and not affiliated with Pax Dei game or MAINFRAME.</small></p>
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
                            <input type="text" class="form-control" id="loginusername" name="loginusername"
                                aria-describedby="emailHelp" placeholder="Enter username" required>
                        </div>
                        <div>
                            <label for="loginpassword" class="form-label mt-4">Password</label>
                            <input type="password" id="loginpassword" class="form-control" name="loginpassword"
                                placeholder="Password" autocomplete="off" required>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <a href="/api/auth/discord" id="discord-login" class="btn" style="background-color: #5865F2"><i
                                class="fa-brands fa-discord"></i> Login with
                            Discord</a>
                        <button type="submit" id="submit-login" class="btn btn-primary">Login</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="exampleModalLabel">PaxmaP Help</h1>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal"
                        aria-label="Close">X</button>
                </div>
                <div class="modal-body bg-light text-dark">
                    <p>Explore the rich world of <strong>Pax Dei</strong> with PaxmaP – your essential interactive map.
                        Discover minables, plants, animals, bridges, hidden backdoors, and other secrets across the
                        regions of
                        Merrie, Kerys, Inis Gallia, Lyonesse, and Ancien.</p>
                    <h2>first steps</h2>
                    <ul>
                        <li><strong>Server Selection</strong>: Choose your current Pax Dei server to access
                            server-specific categories like "Points of Interest" or "Roleplay."</li>
                        <li><strong>Login via Discord</strong>: Adding, editing, and deleting locations as well
                            using the "me" or the "clan" filters are available only if you are logged in.</li>
                        <li><strong>have Fun</strong>: Navigate the maps and use the filters to discover the map of Pax
                            Dei.</li>
                    </ul>

                    <h2>Map Navigation</h2>
                    <ul>
                        <li><strong>Moving and Zooming</strong>: Hold the left mouse button to move the map, and use
                            the mouse wheel to zoom in and out.</li>
                        <li><strong>Map Switcher</strong>: Located at the bottom left, this allows you to change
                            maps.</li>
                        <li><strong>Full Screen Mode</strong>: Find the full-screen switch in the top left corner of
                            the map.</li>
                        <li><strong>Tooltips</strong>: All locations have tooltips with their item names.</li>
                        <li><strong>Marker Colors</strong>: Markers withan orange circle provide additional information
                            in their tooltips. Markers with a light red background were created by you.</li>

                        <li><strong>Marker Details</strong>: Click on a location to view details.</li>
                        <li><strong>Sharing Locations</strong>: Use the "copy to clipboard" feature in the Marker Detail
                            to copy a link of the location to your clipboard. Share this link with friends to share the
                            location.</li>
                    </ul>

                    <h2>Filter and History</h2>
                    <ul>
                        <li><strong>Categories</strong>: Click on categories to open a list of all item types.</li>
                        <li><strong>Visibility Toggle</strong>: Click on orange circles to toggle the visibility of
                            items or item groups.</li>
                        <li><strong>Orange Border</strong>: Items in the filter or history get an orange border to
                            indicate the items are visible on the map.</li>
                        <li><strong>History</strong>: The last enabled item is added to the history. Click on an
                            item in the history to show it on the map.</li>
                    </ul>

                    <h2>Presets</h2>
                    <ul>
                        <li><strong>Saving Presets</strong>: Press "save" to save your current filter settings to your
                            browser.</li>
                        <li><strong>Activating Presets</strong>: Click on a preset name to activate it.</li>
                        <li><strong>Renaming Presets</strong>: Double-click a preset name to rename it.</li>
                    </ul>


                    <h2>Add, Edit or Delete Location</h2>
                    <ul>
                        <li><strong>Adding New Locations</strong>: Click the "+" link next to a category to add
                            a new location for that item on the map. After reloading the map, the proper icon will
                            appear.</li>
                        <li><strong>Editing Locations</strong>: Double-click on a location to enter edit mode. You can
                            change its position, edit its description, or delete it.</li>
                        <li><strong>Editing Permissions</strong>: You can edit or delete only locations you had created.
                            Dedicated location editors can edit or delete any location.</li>
                        <li><strong>your Locations</strong>: Locations you created have a light orange background.</li>
                    </ul>

                    <h2>Roleplay</h2>
                    <ul>
                        <li><strong>Visibility</strong>: After login you find a drop down below your username. Here you
                            can select to view "All" locations, only yours or yours and from your clan.</li>
                        <li><strong>Clan</strong>: In the dropdown select "Change Clan" to select your clan Discord
                            server.</li>
                    </ul>

                    <h2>Data Storage</h2>
                    <ul>
                        <li><strong>Login Data</strong>: If you log in, we store your username on our server.</li>
                        <li><strong>Marker Data</strong>: If you add locations, they are linked to your user record.
                        </li>
                        <li><strong>Filters, History, Presets and Settings</strong>: These are stored locally in your
                            browser.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- server select / new user Modal -->
    <div class="modal fade" id="serverselectModal" tabindex="-1" aria-labelledby="serverselectModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">pax vobiscum Paxian</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal"
                        aria-label="Close">X</button>
                </div>
                <div class="modal-body bg-light text-dark">
                    <div>I looks like you should select the Pax Dei server you play on. This is neccessary because
                        PaxmaP supports locations which appear only on one server like player build structures or
                        roleplay locations.</div>
                    <div>&nbsp;</div>
                    <h2>select your Server</h2>
                    <div class="list-group" id="ddserverlistnew"></div>
                    <div>&nbsp;</div>
                    <h2>Some more information?</h2>
                    <div>For more Information use the <button class="btn btn-info btn-sm" type="button"
                            data-bs-theme="dark" data-bs-toggle="modal" data-bs-target="#helpModal"><i
                                class="fa-solid fa-circle-info"></i> Help</button> Button in the top left.</div>
                </div>
            </div>
        </div>
    </div>


    <!-- server select / new user Modal -->
    <div class="modal fade" id="wrongserverModal" tabindex="-1" aria-labelledby="wrongserverModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">wrong server</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal"
                        aria-label="Close">X</button>
                </div>
                <div class="modal-body bg-light text-dark">
                    <div>The location you want to show is on <span class="servername" id="wrongserverShould"></span>,
                        but your current server is <span class="servername" id="wrongserverIs"></span>. Switch your
                        server setting?</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="wrongserverSwitch" class="btn btn-primary" data-pmap-serverid="">Change
                        Server</button>
                </div>
            </div>
        </div>
    </div>

    <!-- clan select Modal -->
    <div class="modal fade" id="clanselectModal" tabindex="-1" aria-labelledby="clanselectModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Clan-Discord</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal"
                        aria-label="Close">X</button>
                </div>
                <div class="modal-body bg-light text-dark">
                    <div>Please select the Discord Server of your Clan.</div>
                    <div class="list-group" id="ddclanlist"></div>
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
            <div class="d-flex justify-content-start filterelem">
                <a href="#" class="sidebar-link sidebar-link-small" data-pmap-slugt="" data-pmap-slug=""
                    onClick="onFilterElemClick(event); return false;">
                    <img src="/images/icons/respanshrine.png" class="categoryicon" data-pmap-historycaticon="">
                    <span>Starcase</span></a>
                <a href="#" class="history-action active-links d-none" data-pmap-slugt="" data-pmap-slug=""
                    onClick="onCreateMarker(event); return false;">
                    <i class="fa-regular fa-plus filtericon"></i></a>
            </div>
        </li>
    </template>

    <template id="tplsidebarinner">
        <li class="sidebar-item">
            <div class="d-flex justify-content-start filterelem">
                <a href="#" class="sidebar-link sidebar-link-small filterelem" data-pmap-slugt="" data-pmap-slug=""
                    data-pmap-type="item">
                    <img src="/images/icons/respanshrine.png" class="categoryicon">
                    &nbsp;<span class="sidebartext">dummy</span></a>
                <a href="#" class="filter-add-action active-links d-none" data-pmap-slugt="" data-pmap-slug=""
                    onClick="onCreateMarker(event); return false;">
                    <i class="fa-regular fa-plus filtericon"></i></a>
            </div>
        </li>
    </template>


    <template id="tplsidebarouter">
        <li class="sidebar-item">
            <a href="#" class="sidebar-link collapsed filtergroup" data-pmap-slugt="" data-pmap-type="category"
                data-bs-target="ctslug" aria-expanded="false" aria-controls="ctslug">
                <i class="fa-solid fa-caret-down collapseicon"></i>
                <!--            <a href="#" class="sidebar-link collapsed filtergroup" data-pmap-slugt="" data-pmap-type="category"
            data-bs-toggle="collapse" data-bs-target="ctslug" aria-expanded="false" aria-controls="ctslug"> //-->
                <span class="sidebartext">Dungeons</span>&nbsp;
                <i class="fa-regular fa-circle filtericon notactive"></i>
            </a>
            <ul id="ctslug" class="sidebar-dropdown list-unstyled pmcollapse" data-bs-parent="#sidebar">
            </ul>
        </li>
    </template>

    <template id="tplddservers">
        <li><button class="dropdown-item" type="button" data-pmap-serverid="">Action</button></li>
    </template>
    <template id="tplddserversnew">
        <a href="#" class="list-group-item list-group-item-action" data-pmap-serverid="">Action</a>
    </template>

    <template id="tplddclans">
        <a href="#" class="list-group-item list-group-item-action" data-pmap-clanid="">Action</a>
    </template>

    <template id="tpltest">
        <div class="head">Titatätel dabida</div>
        <div class="body">Yoho Fadabada babba bada!</div>
    </template>

    <template id="tpleditlocation">
        <div class="panehead">
            <i class="fa-solid fa-location-dot"></i>
            <span class="paneheadtext">edit </span>
            <a href="#" class="float-right editmarkerclose"><i class="fa-solid fa-lg fa-xmark"></i></a>
        </div>

        <div class="paneform">
            <form action="" id="editmarkerform">
                <textarea id="editdescription" name="description" rows="2"
                    placeholder="Optional description"></textarea>
            </form>
        </div>
        <div class="paneinfo">
        </div>
        <div class="panebottom d-flex justify-content-between">
            <a href="#" class="active-links editmarkerclose"><i class="fa-solid fa-xmark"></i>
                cancel</a>
            <a href="#" class="active-links editmarkerdelete"><i class="fa-solid fa-trash"></i>
                delete</a>
            <a href="#" class="active-links editmarkersave"><i class="fa-solid fa-floppy-disk"></i>
                save</a>
            <a href="#" class="active-links editmarkerclip"><i class="fa-solid fa-paste"></i>
                copy to clipboard</a>
        </div>
        <div class="panehelp">Drag marker to his position, if you like add some notes, then click 'save'</div>
    </template>

    <script>
        window.addEventListener('DOMContentLoaded', event => {
            // Open the modal on click of the Login link
            document.getElementById('loginLink').addEventListener('click', function () {
                var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
            });

            document.getElementById('asidetoggle').addEventListener('click', function () {
                document.querySelector("#sidebar").classList.toggle("collapsed");
            });
            document.getElementById('asidetoggle2').addEventListener('click', function () {
                document.querySelector("#sidebar").classList.toggle("collapsed");
            });

            // Run once on load
            checkSidbarVisibility();

            // Run on every resize
            window.addEventListener('resize', checkSidbarVisibility);

            // fix for BS5 modal blur issue: https://github.com/twbs/bootstrap/issues/41005
            window.addEventListener('hide.bs.modal', () => {
                if (document.activeElement instanceof HTMLElement) {
                    document.activeElement.blur();
                }
            });
        });

        function checkSidbarVisibility() {
            if (window.innerWidth >= 1000) {
                document.getElementById('sidebar').classList.remove('collapsed');
            } else {
                document.getElementById('sidebar').classList.add('collapsed');
            }
        }
    </script>

    <script src='common/butterup.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.5/dist/js.cookie.min.js "></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2/dist/umd/popper.min.js"></script>
    <script src='common/map.js'></script>
</body>

</html>