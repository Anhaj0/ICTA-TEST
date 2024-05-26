   @include('web_layout.header')
 <style>
    .navbar-toggler-icon {
  width: 30px;
  height: 30px;
  background-image: url('data:image/svg+xml;charset=utf8,%3Csvg viewBox="0 0 30 30" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath stroke="%23ffffff" stroke-width="3" d="M4 7h22M4 15h22M4 23h22"/%3E%3C/svg%3E'); /* Changed color to red */
}

     .full-height {
      height: 100vh;
      z-index: 5550;
    }
     .custom-border {
          background-color: #49b0f2;
    }
        .no-radius {
    border-radius: 0 !important;
    }
    .no-click-effect:focus,
.no-click-effect:active,
.no-click-effect:focus:active {
    outline: none;
    box-shadow: none; /* Preserve original background color */
    border-color: initial; /* Preserve original border color */
}
  </style>

   <body>

       <div class="container-fluid h-custom">

           <!-- left menu start -->

           <div class="bs-canvas bs-canvas-left position-fixed bg-light h-100 full-height">
 <button class="no-click-effect no-radius left-middle text-light custom-border  btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" id="toggleButton">
    <span class="navbar-toggler-icon" ></span>
    Sidebar
  </button>
               <header class="bs-canvas-header pt-4 pb-4 ">
                   <h4 class="d-inline-block mb-0 text-light font-weight-bold">Sri Lanka Digital Health Atlas</h4>
                   <!-- <button type="button" class="bs-canvas-close close" aria-label="Close"><span aria-hidden="true" class="text-light">&times;</span></button> -->
               </header>
               <div class="bs-canvas-content px-3 py-5">
                   <div class="card mb-5">
                       <div class="card-header font-weight-bold">
                           Filter by System Name
                       </div>
                       <div class="card-body pl-3">

                           <div id="systemsContainer">

                           </div>

                           {{-- @foreach ($health_systems as $key => $health_system)
                               <div class="form-check ">
                                   <input class="form-check-input pl-3" type="checkbox" name="systems[]"
                                       id={{ $health_system->short_code }} value={{ $health_system->short_code }}>
                                   <label class="form-check-label pl-2" for={{ $health_system->short_code }}>
                                       {{ $health_system->short_code }}
                                   </label>
                               </div>
                           @endforeach --}}
                       </div>
                   </div>

                   <div class="card mb-5">
                       <div class="card-header font-weight-bold">
                           Filter by Institution Categories
                       </div>
                       <div class="card-body">

                           <div class="form-check">
                               <input class="form-check-input institute" type="checkbox" id="District"
                                   value="District">
                               <label class="form-check-label" for="District">Districts Hospitals</label>
                           </div>
                           <div class="form-check ">
                               <input class="form-check-input institute" type="checkbox" id="Divisional"
                                   value="Divisional">
                               <label class="form-check-label" for="Divisional">Divisional Hospitals</label>
                           </div>
                           <div class="form-check ">
                               <input class="form-check-input institute" type="checkbox" id="PMCU" value="PMCU">
                               <label class="form-check-label" for="PMCU">Primary Medical Care Units</label>
                           </div>
                           <div class="form-check ">
                               <input class="form-check-input institute" type="checkbox" id="MOH" value="MOH">
                               <label class="form-check-label" for="MOH">MOH Offices</label>
                           </div>
                           <div class="form-check ">
                               <input class="form-check-input institute" type="checkbox" id="Teaching"
                                   value="Teaching">
                               <label class="form-check-label" for="Teaching">Teaching Hospitals</label>
                           </div>
                           <div class="form-check ">
                               <input class="form-check-input institute" type="checkbox" id="Specialized"
                                   value="Specialized">
                               <label class="form-check-label" for="Specialized">Specialized Hospitals</label>
                           </div>
                           <div class="form-check ">
                               <input class="form-check-input institute" type="checkbox" id="Base" value="Base">
                               <label class="form-check-label" for="Base">Base Hospitals</label>
                           </div>
                           <div class="form-check ">
                               <input class="form-check-input institute" type="checkbox" id="Other" value="Other">
                               <label class="form-check-label" for="Other">Other Organizations</label>
                           </div>
                           <div class="form-check ">
                               <input class="form-check-input institute" type="checkbox" id="Provincial_General"
                                   value="Provincial_General">
                               <label class="form-check-label" for="Provincial_General">Provincial General
                                   Hospital</label>
                           </div>

                           <div class="h-equal">
                               <div class="form-check form-check-inline pt-3">
                                   <button type="button" class="btn btn-success" id="search">Apply
                                       Filter</button>
                               </div>
                               <div class="form-check form-check-inline pt-3">
                                   <button type="button" class="btn btn-danger" id="clear">Clear Filter</button>
                               </div>
                           </div>
                           <div class="h-equal form-check form-check-inline d-none pt-4" id="empty_msg">
                               <div class="alert alert-danger" role="alert">
                                   Please select one or more institution categories
                               </div>
                           </div>

                       </div>
                   </div>

                   <form>

                       <div class="card mb-5">
                           <div class="card-header font-weight-bold">
                               System Users
                           </div>
                           <div class="card-body h-equal">

                               <div class="form-check form-check-inline">
                                   <p class="text-center mb-0 form-check-inline"><button type="button"
                                           onclick="window.location='{{ URL::to('/register') }}' "
                                           class="btn btn-info">Register</button></p>
                               </div>

                               <div class="form-check form-check-inline">
                                   <p class="text-center mb-0 form-check-inline"><button type="button"
                                           class="btn btn-success"
                                           onclick="window.location='{{ URL::to('/login') }}' ">Login</button></p>
                               </div>

                           </div>
                       </div>



                   </form>
               </div>
           </div>

           <!-- left menu end -->

           <div id="viewDiv">
           </div>

           <div id="sketch" style="background-color: #fff;	width:240px; font-size: 10px; padding:10px;">
               <strong>
                   <div id="count">0</div>
               </strong>

           </div>

       </div>

   </body>

   <script>
       require(["esri/Map", "esri/views/MapView", "esri/Graphic",
           "esri/layers/FeatureLayer", "esri/tasks/QueryTask", "esri/geometry/SpatialReference",
           "esri/widgets/Legend", "esri/widgets/Search",
           "esri/layers/GraphicsLayer", "dojo/dom", "esri/config", "esri/core/urlUtils", "dojo/on"
       ], (Map, MapView, Graphic, FeatureLayer, QueryTask, SpatialReference, Legend, Search, GraphicsLayer, dom,
           esriConfig, urlUtils,
           on) => {
           const map = new Map({
               // basemap: "streets-vector"
               basemap: "topo-vector"

           });

           urlUtils.addProxyRule({
               urlPrefix: "gisapps.nsdi.gov.lk/server",
               proxyUrl: "https://gisapps.nsdi.gov.lk/Dotnet/proxy.ashx"
           });

           var measureThisAction = {
               title: "Overview",
               id: "measure-this",
               className: "esri-icon-media"
           };

           const view = new MapView({
               container: "viewDiv",
               map: map,
               zoom: 8,
               center: [80.767102, 7.874093] // longitude, latitude
           });



           // tool tip pop up template
           const template = {

               // autocasts as new PopupTemplate()
               title: "{hospital_n}",
               actions: [measureThisAction],
               content: [{
                   // It is also possible to set the fieldInfos outside of the content
                   // directly in the popupTemplate. If no fieldInfos is specifically set
                   // in the content, it defaults to whatever may be set within the popupTemplate.
                   type: "fields",
                   fieldInfos: [{
                           fieldName: "system_name",
                           label: "HIN",
                           format: {
                               digitSeparator: true,
                               places: 0
                           }
                       },
                       {
                           fieldName: "institute",
                           label: "Institution Name",
                           format: {
                               digitSeparator: true,
                               places: 0
                           }
                       },
                       {
                           fieldName: "hospital_c",
                           label: "Institution Type Level 1",
                           format: {
                               digitSeparator: true,
                               places: 0
                           }
                       },
                       {
                           fieldName: "hospital_c",
                           label: "Institution Type Level 2",
                           format: {
                               digitSeparator: true,
                               places: 0
                           }
                       },
                       {
                           fieldName: "address",
                           label: "Location",
                           format: {
                               digitSeparator: true,
                               places: 0
                           }
                       },
                   ]
               }]
           };


           // name of hospital in maps
           const labelClass = {
               // autocasts as new LabelClass()
               symbol: {
                   type: "text", // autocasts as new TextSymbol()
                   color: "black",
                   font: {
                       // autocast as new Font()
                       family: "Merriweather",
                       size: 11
                   }
               },
               labelPlacement: "above-center",
               labelExpressionInfo: {
                   expression: "$feature.hospital_n"
               }
           };


           const labelClassCount = {
               // autocasts as new LabelClass()
               symbol: {
                   type: "text", // autocasts as new TextSymbol()
                   color: "green",
                   font: {
                       // autocast as new Font()
                       family: "Merriweather",
                       size: 16
                   }
               },
               labelPlacement: "center-right",
               labelExpressionInfo: {
                   expression: "'-'+$feature.cnt"
               },
               where: "cnt > '0'"
           };



           const SL_Boundary = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/1",
           });


           const District_General_Hospital = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/2",
               popupTemplate: template,
               labelingInfo: [labelClass],
               outFields: ["*"],
           });

           const Divisional_Hospital = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/1",
               popupTemplate: template,
               labelingInfo: [labelClass, labelClassCount],
               outFields: ["*"],
           });

           const Base_Hospital = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/0",
               popupTemplate: template,
               labelingInfo: [labelClass, labelClassCount],
               outFields: ["*"],
           });

           const MOH = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/3",
               popupTemplate: template,
               labelingInfo: [labelClass, labelClassCount],
               outFields: ["*"],
           });

           const PMCU = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/4",
               popupTemplate: template,
               labelingInfo: [labelClass, labelClassCount],
               outFields: ["*"],
           });

           const Specialized_Hospital = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/6",
               popupTemplate: template,
               labelingInfo: [labelClass, labelClassCount],
               outFields: ["*"],
           });

           const Teaching_Hospital = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/5",
               popupTemplate: template,
               labelingInfo: [labelClass, labelClassCount],
               outFields: ["*"],
           });

           const Other_Organization = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/7",
               popupTemplate: template,
               title: "Hospital All - Country Boundary",
               labelingInfo: [labelClass, labelClassCount],
               outFields: ["*"],
           });

           const Provincial_General_Hospital = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/8",
               popupTemplate: template,
               labelingInfo: [labelClass, labelClassCount],
               outFields: ["*"],
           });

           const All_Hospital = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/0",
           });

           const Implemented_Places = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_Edit/MapServer/1"
           });

           const Implemented_Places_and_ALL_Hospital = new FeatureLayer({
               url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital_All/MapServer/2"
           });





           map.add(District_General_Hospital);
           map.add(Divisional_Hospital);
           map.add(Base_Hospital);
           map.add(MOH);
           map.add(PMCU);
           map.add(Specialized_Hospital);
           map.add(Teaching_Hospital);
           map.add(SL_Boundary);
           map.add(Other_Organization);
           map.add(Provincial_General_Hospital);



           const searchWidget = new Search({
               view: view,
               allPlaceholder: "Place Name",
               includeDefaultSources: false,
               locationEnabled: false,
               sources: [{
                   layer: All_Hospital,
                   searchFields: ["hospital_n"],
                   exactMatch: false,
                   suggestionTemplate: "{hospital_n}:{hospital_c}",
                   outFields: ["*"],
                   name: "Hospital",
                   placeholder: "Karapitiya",
                   popupTemplate: template,
                   zoomScale: 5000,

               }]
           });

           // Add the search widget to the top left corner of the view
           view.ui.add(searchWidget, {
               position: "top-right"
           });


           var SearchEvt = dom.byId("search");

           SearchEvt.addEventListener("click", showCount);
           window.addEventListener("load", showCount);

           window.addEventListener("load", showSystems);

           var queryParameters = {
               outFields: "system_name", // Specify the fields to retrieve
               returnGeometry: false, // Exclude geometry from the results
               groupByFieldsForStatistics: "system_name", // Specify the field to group by
               outStatistics: [{
                   statisticType: "count",
                   onStatisticField: "system_name",
                   outStatisticFieldName: "count"
               }], // Specify the count of records for each system_name
               f: "json" // Response format
           };

           function showSystems() {
               var query = Implemented_Places.createQuery();
               query.queryParameters = queryParameters;
               query.where = " status = '1' ";
               console.log('Query:', query); // Log the constructed query
               query.outSpatialReference = new SpatialReference(4326);
               Implemented_Places.queryFeatures(query)
                   .then(function(result) {
                       var features = result.features;
                       var distinctSystemNames = [];
                       for (var i = 0; i < features.length; i++) {
                           var form_system_name = features[i].attributes.system_name;
                           if (!distinctSystemNames.includes(form_system_name)) {
                               distinctSystemNames.push(form_system_name);
                           }
                       }
                       console.log(distinctSystemNames);
                       displaySystemNames(distinctSystemNames);
                   })
                   .catch(function(error) {
                       console.error("Error:", error);
                   });
           }


           function displaySystemNames(systemNames) {
               var systemsContainer = document.getElementById(
                   "systemsContainer"
                   ); // Assuming you have a container with the id "systemsContainer" to hold the checkboxes

               for (var i = 0; i < systemNames.length; i++) {
                   var healthSystem = systemNames[i];
                   var checkbox = document.createElement("input");
                   checkbox.className = "form-check-input pl-3";
                   checkbox.type = "checkbox";
                   checkbox.name = "systems[]";
                   checkbox.id = healthSystem;
                   checkbox.value = healthSystem;

                   var label = document.createElement("label");
                   label.htmlFor = healthSystem;
                   label.textContent = healthSystem;

                   var div = document.createElement("div");
                   div.className = "form-check";
                   div.appendChild(checkbox);
                   div.appendChild(label);

                   systemsContainer.appendChild(div);
               }
           }


           function showCount() {

               //var where = " '1' = '1' ";

               //hospital categories
               var where = "'No'";
               var District = dom.byId("District").checked;
               var Divisional = dom.byId("Divisional").checked;
               var PMCULayer = dom.byId("PMCU").checked;
               var MOHLayer = dom.byId("MOH").checked;
               var Teaching = dom.byId("Teaching").checked;
               var Specialized = dom.byId("Specialized").checked;
               var Base = dom.byId("Base").checked;
               var Other = dom.byId("Other").checked;
               var Provincial_General = dom.byId("Provincial_General").checked;
               // var Special = dom.byId("Special").checked;

               if (District == false && Divisional == false && PMCULayer == false && MOHLayer == false &&
                   Teaching == false && Specialized == false && Base == false && Other == false &&
                   Provincial_General == false) {
                   $("#empty_msg").removeClass("d-none");
               } else {
                   $("#empty_msg").addClass("d-none");
                   map.removeAll();
                   map.add(SL_Boundary);

                   ///////////////////////////////////////////////////System Name Filter/////////////////

                   var where2 = "'No2'";

                   var checkedValues = $('input[name="systems[]"]:checked').map(function() {
                       return $(this).val();
                   }).get();

                   var where2 = checkedValues.map(value => `'${value}'`).join(', ');

                   if (where2 == "") {
                       where2New = " '1' = '1' ";

                   } else {
                       var where2New = " system_name IN (" + where2 + ") ";

                       var where2NewImplemented = " form_system_name IN (" + where2 + ") ";
                   }

                   Base_Hospital.definitionExpression = (where2New);
                   Divisional_Hospital.definitionExpression = (where2New);
                   District_General_Hospital.definitionExpression = (where2New);
                   PMCU.definitionExpression = (where2New);
                   MOH.definitionExpression = (where2New);
                   Teaching_Hospital.definitionExpression = (where2New);
                   Specialized_Hospital.definitionExpression = (where2New);
                   Other_Organization.definitionExpression = (where2New);
                   Provincial_General_Hospital.definitionExpression = (where2New);
                   //////////////////////////////////////////////////////////////////////////////

                   if (Base) {
                       map.add(Base_Hospital);
                       where = where + ", 'Base Hospital' ";
                   }
                   if (Divisional) {
                       map.add(Divisional_Hospital);
                       where = where + ", 'Divisional Hospital' ";
                   }
                   if (District) {
                       map.add(District_General_Hospital);
                       where = where + ", 'District General Hospital' ";
                   }
                   if (PMCULayer) {
                       map.add(PMCU);
                       where = where + ", 'PMCU' ";
                   }
                   if (MOHLayer) {
                       map.add(MOH);
                       where = where + ", 'MOH Office' ";
                   }
                   if (Teaching) {
                       map.add(Teaching_Hospital);
                       where = where + ", 'Teaching Hospital' ";
                   }
                   if (Specialized) {
                       map.add(Specialized_Hospital);
                       where = where + ", 'Specialized Hospital' ";
                   }
                   if (Provincial_General) {
                       map.add(Provincial_General_Hospital);
                       where = where + ", 'Provincial General Hospital' ";
                   }
                   if (Other) {
                       map.add(Other_Organization);
                       whereOther = "hospital_type =  'Other' ";
                   } else {
                       whereOther = "'1' =  '0' ";
                   }

                   if (where == "'No'") {
                       whereNew = whereOther;
                   } else {
                       var whereNew = "( hospital_c IN (" + where + ")  OR (" + whereOther + "))";
                   }
                   // filter systems and hospital categories by main table
                   var whereJoin = whereNew + " AND " + where2New;

                   // filter systems by table view
                   var whereJoinImplemented = whereNew + " AND " + where2NewImplemented +
                       " AND status = '1'";

                   console.log(whereJoinImplemented);

                   if (where2 != "") {
                       queryHospitalCountImplemented(whereJoinImplemented).then(displayResultsImplemented);
                   } else {
                       queryHospitalCount(whereJoin).then(displayResults);

                   }

               }

           }

           $("#clear").click(function() {
               $('input:checkbox').prop('checked', false);
               $("#empty_msg").addClass("d-none");
           });

           var resultsLayer = new GraphicsLayer({
               title: "Hospital Count"
           });

           const simpleMarkerSymbol = {
               type: "simple-marker",
               color: [255, 0, 0, 0.9], // Orange
               outline: {
                   color: [210, 105, 30, 2], // White
                   width: 1
               }
           };



           function queryHospitalCountImplemented(where) {
               var query = Implemented_Places_and_ALL_Hospital.createQuery();
               query.where = where;
               query.outSpatialReference = new SpatialReference(4326);

               console.log(Implemented_Places_and_ALL_Hospital.queryFeatures(query));
               return (Implemented_Places_and_ALL_Hospital.queryFeatures(query));
           }

           //    function queryHospitalCountImplemented(where) {
           //        var query = Implemented_Places_and_ALL_Hospital.createQuery();
           //        query.where = where;
           //        query.outSpatialReference = new SpatialReference(4326);

           //        return Implemented_Places_and_ALL_Hospital.queryFeatures(query)
           //            .then(function(result) {
           //                // Extract the hospital_i values from the result
           //                var hospitalIds = result.features.reduce(function(uniqueIds, feature) {
           //                    var hospitalId = feature.attributes.hospital_i;
           //                    if (!uniqueIds.includes(hospitalId)) {
           //                        uniqueIds.push(hospitalId);
           //                    }
           //                    return uniqueIds;
           //                }, []);

           //                console.log(uniqueIds);

           //                // Perform the grouped query using hospital_i values
           //                query.where = where + " AND hospital_i IN (" + queryFeatures(query) + ")";
           //                console.log(Implemented_Places_and_ALL_Hospital.queryFeatures(query))
           //                return Implemented_Places_and_ALL_Hospital.queryFeatures(query);
           //            });
           //    }


           function displayResultsImplemented(results2) {

               map.removeAll();
               map.add(SL_Boundary);
               map.add(resultsLayer);

               var hospitalCountImplemented = (results2.features.length);

               document.getElementById("count").innerHTML = "Count - " + hospitalCountImplemented;
               resultsLayer.removeAll();




               //    const features2 = results3.features.map(function(graphic) {
               //        graphic.symbol = textSymbol;
               //        graphic.popupTemplate = template;
               //        return graphic;

               //    });

               //    resultsLayer.addMany(features2);


               //    const features = results2.features.map(function(graphic) {
               //        graphic.symbol = simpleMarkerSymbol;
               //        graphic.popupTemplate = template;
               //        return graphic;

               //    });

               //    view.goTo(features);
               //    //view.zoom = 16;
               //    resultsLayer.addMany(features);


               //    console.log(features);






               results2.features.forEach(function(feature) {
                   // Create multiple graphics with different symbols for the same feature

                   console.log("Filter - ", template, feature.attributes.hospital_i);
                   var graphic1 = new Graphic({
                       geometry: feature.geometry,
                       popupTemplate: template,
                       symbol: simpleMarkerSymbol,
                       attributes: feature.attributes,
                   });

                   let textSymbol = {
                       type: "text", // autocasts as new TextSymbol()
                       text: feature.attributes.hospital_n,
                       color: "black",
                       font: {
                           // autocast as new Font()
                           family: "Merriweather",
                           size: 11
                       }
                   };

                   var graphic2 = new Graphic({
                       geometry: feature.geometry,
                       symbol: textSymbol,
                       dx: 0,
                       dy: -10
                   });

                   resultsLayer.addMany([graphic1, graphic2]); // Add the graphics to the graphics layer
               });

                view.goTo({
                    target: results2.features,
                    zoom: 10
                });

           }


           function queryHospitalCount(where) {
               var query = All_Hospital.createQuery();
               query.where = where;
               query.outSpatialReference = new SpatialReference(4326);
               console.log(All_Hospital.queryFeatures(query));
               return (All_Hospital.queryFeatures(query));
           }

           function displayResults(results) {

               map.add(resultsLayer);

               var hospitalCount = (results.features.length);

               document.getElementById("count").innerHTML = "Count - " + hospitalCount;
               resultsLayer.removeAll();

           }
           var where = " '1' = '1' ";

           ///////////////////////////////////////////////////////queryHospitalCount(where).then(displayResults);

           // Get the screen point from the view's click event

           SL_Boundary.on("click", function(event) {

               // console.log('hi');
           });

           view.on("click", function(event) {
               var screenPoint = {
                   x: event.x,
                   y: event.y
               };


               // Search for graphics at the clicked location
               view.hitTest(screenPoint).then(function(response) {

                   console.log(response.results);

                   if (response.results.length == 2) {


                       var graphic = response.results.filter(function(result) {
                           // check if the graphic belongs to the layer of interest
                           // console.log(result.graphic.layer.title, Other_Organization.title);

                           return result.graphic.layer.title == Other_Organization.title;
                       })[0].graphic;
                       // do something with the result graphic



                       // $('body').prepend(
                       //     '<div class="bs-canvas-overlay bg-dark position-fixed w-100 h-100"></div>'
                       // );
                       // if ($(this).hasClass('pull-bs-canvas-right'))
                       //     $('.bs-canvas-right').addClass('mr-0');
                       // else
                       //     $('.bs-canvas-left').addClass('ml-0');
                       // return false;

                   }
               });
           })

           view.when(() => {
               // get the first layer in the collection of operational layers in the WebMap
               // when the resources in the MapView have loaded.
               //const featureLayer = map.layers.getItemAt(0);

               const legend = new Legend({
                   view: view,
                   layerInfos: [{
                           layer: District_General_Hospital,
                           title: "District General Hospital"
                       },
                       {
                           layer: Divisional_Hospital,
                           title: "Divisional Hospital"
                       },
                       {
                           layer: Base_Hospital,
                           title: "Base Hospital"
                       }, {
                           layer: MOH,
                           title: "MOH"
                       },
                       {
                           layer: PMCU,
                           title: "PMCU"
                       },
                       {
                           layer: Specialized_Hospital,
                           title: "Specialized Hospital"
                       },
                       {
                           layer: Teaching_Hospital,
                           title: "Teaching Hospital"
                       },
                       {
                           layer: Other_Organization,
                           title: "Other Organizations"
                       },
                       {
                           layer: Provincial_General_Hospital,
                           title: "Provincial General Hospital"
                       }

                   ]
               });

               // Add widget to the bottom right corner of the view
               view.ui.add(legend, "bottom-right");
           });

           view.popup.on("trigger-action", function(event) {
               // Execute the measureThis() function if the measure-this action is clicked
               if (event.action.id === "measure-this") {

                   // var lati = event.target.location.latitude;
                   //var langi = event.target.location.longitude;
                   const institute_id = view.popup.selectedFeature.attributes.hospital_i;
                   var url = "{{ route('map.overview', 'd=id') }}";
                   url = url.replace('id', institute_id);
                   window.open(url);

               }

           });



           //    const PickPoint =  new Expand({
           // 	expandIconClass: "esri-widget--button esri-interactive esri-icon-plus-circled",
           // 	expandTooltip: "Point Pick",
           // 	content: document.getElementById("sketch"),
           // 	view: view,
           // 	group: "top-left"
           // });			
           view.ui.add(document.getElementById("sketch"), "top-right");



       });

       jQuery(document).ready(function($) {

           $('.institute').prop('checked', true);
           //   $(document).on('click', '#viewDiv', function() {
           //     $('body').prepend('<div class="bs-canvas-overlay bg-dark position-fixed w-100 h-100"></div>');
           //     if ($(this).hasClass('pull-bs-canvas-right'))
           //       $('.bs-canvas-right').addClass('mr-0');
           //     else
           //       $('.bs-canvas-left').addClass('ml-0');
           //     return false;
           //   });

           $(document).on('click', '.bs-canvas-close, .bs-canvas-overlay', function() {
               // var elm = $(this).hasClass('bs-canvas-close') ? $(this).closest('.bs-canvas') : $(
               //     '.bs-canvas');
               // elm.removeClass('mr-0 ml-0');
               // $('.bs-canvas-overlay').remove();
               // return false;
           });

// $('#toggleButton').on('click', function() {
//     if ($(this).hasClass('pull-bs-canvas-right')) {
//         $('.bs-canvas-right').removeClass('mr-0');
//         $('.bs-canvas-left').addClass('ml-0').removeClass('d-none');
//         $(this).removeClass('pull-bs-canvas-right');
//     } else {
//         $('.bs-canvas-left').removeClass('ml-0');
//         $('.bs-canvas-right').addClass('mr-0').removeClass('d-none');
//         $(this).addClass('pull-bs-canvas-right');
//     }
//     return false;
// });

$('#toggleButton').on('click', function() {
    $('.bs-canvas-left, .bs-canvas-right').toggleClass('ml-0 mr-0');
    $(this).toggleClass('pull-bs-canvas-right');
    return false;
});




        //    $('#toggleButton').on('click', function() {
        //     // $('body').prepend(
        //         // '<div class="bs-canvas-overlay bg-dark position-fixed w-100 h-100"></div>'
        //     // );
        //     if ($(this).hasClass('pull-bs-canvas-right'))
        //         $('.bs-canvas-right').addClass('mr-0');
        //     else
        //         $('.bs-canvas-left').addClass('ml-0');
        //     return false;
        // });

//         $('#toggleButton').on('click', function() {
//     if ($(this).hasClass('pull-bs-canvas-right')) {
//         $('.bs-canvas-right').removeClass('mr-0').addClass('ml-0');
//         $(this).removeClass('pull-bs-canvas-right');
//     } else {
//         $('.bs-canvas-left').removeClass('ml-0').addClass('mr-0');
//         $(this).addClass('pull-bs-canvas-right');
//     }
//     return false;
// });
    
       });
   </script>

   </html>
