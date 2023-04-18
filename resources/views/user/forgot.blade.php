 @include('web_layout.header')
  <body style="background-color: #9EDDFF;" class="center">

   <div class="container h-custom">

    <div class="container p-5 center">
      <div class="card shadow-2-strong" style="border-radius: 1rem;">
        <div class="card-header p-4 " style="border-radius: 1rem 1rem 0 0; background-color: white;">
   <h1><span class="badge ">Sri Lanka Digital Health Atlas Password Reset</span></h1>
  </div>

      <div class="card-body p-5 text-center">
          <div class="p-2">
              @if(Session::has('success'))
                  <div class="alert alert-success">
                      {{ Session::get('success') }}
                      @php
                          Session::forget('success');
                          header("refresh:5;url=/");
                      @endphp
                  </div>
              @endif
              @if(Session::has('error'))
                  <div class="alert alert-danger">
                      {{ Session::get('error') }}
                      @php
                          Session::forget('error');
                          header("refresh:5;url=/");
                      @endphp
                  </div>
              @endif
              @if(Session::has('fail'))
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                      {{ Session::get('fail') }}
                      @php
                          Session::forget('fail');
                      @endphp
                  </div>
              @endif
          </div>

  <form action="{{ route('user.forgot') }}" method="POST">
   @csrf
  <div class="form-group row p-2 center">
    <div class="col-10">
      <input type="email" name="email" class="form-control form-control" placeholder="Email address">
       @if ($errors->has('email'))
          <span class="text-danger">{{ $errors->first('email') }}</span>
      @endif
    </div>
  </div>


  <div class="form-group row p-2 center">
    <div class="col-10 text-center">
      <button type="submit" class="btn btn-info btn-block p-2">Send Password Reset Mail</button>
    </div>
  </div>
  </form>
    <div class="form-group row p-2 center">
    <div class="col-10 text-center">
       <button type="button" onclick="window.location='{{ URL::to('/') }}'" class="btn btn-secondary btn-block p-2">Back</button>
    </div>
  </div>

  <p>Need to try again ? <a href="{{ URL::to('/login') }}" class="link-info">Login here</a></p>


</div>
</div>
</div>

    <!-- <div id="viewDiv">
    </div> -->


  </div>

  </body>

  <script>
      require(["esri/Map", "esri/views/MapView" , "esri/layers/FeatureLayer"], (Map, MapView, FeatureLayer) => {
        const map = new Map({
         // basemap: "streets-vector"
          basemap: "topo-vector"

        });

        const view = new MapView({
          container: "viewDiv",
          map: map,
          zoom: 8,
          center: [80.767102,7.874093] // longitude, latitude
        });


		const template = {
          // autocasts as new PopupTemplate()
          title: "{hospital_n}",
          content: [
            {
              // It is also possible to set the fieldInfos outside of the content
              // directly in the popupTemplate. If no fieldInfos is specifically set
              // in the content, it defaults to whatever may be set within the popupTemplate.
              type: "fields",
              fieldInfos: [
                {
                  fieldName: "hospital_c",
                  label: "Category"
                },
                {
                  fieldName: "B12001_calc_numMarriedE",
                  label: "People Married",
                  format: {
                    digitSeparator: true,
                    places: 0
                  }
                },
                {
                  fieldName: "hospital_i",
                  label: "Hospital ID",
                  format: {
                    digitSeparator: true,
                    places: 0
                  }
                },
                {
                  fieldName: "district_n",
                  label: "District",
                  format: {
                    digitSeparator: true,
                    places: 0
                  }
                },
                {
                  fieldName: "address",
                  label: "Address",
                  format: {
                    digitSeparator: true,
                    places: 0
                  }
                },
                {
                  fieldName: "telephone",
                  label: "Telephone ",
                  format: {
                    digitSeparator: true,
                    places: 0
                  }
                }
                // ,
                // {
                //   fieldName: "institute",
                //   label: "Institute ",
                //   format: {
                //     digitSeparator: true,
                //     places: 0
                //   }
                // }
              ]
            }
          ]
        };



		const labelClass = {
          // autocasts as new LabelClass()
          symbol: {
            type: "text", // autocasts as new TextSymbol()
            color: "red",
            font: {
              // autocast as new Font()
              family: "Merriweather",
              size: 9,
              // weight: "bold"
            }
          },
          labelPlacement: "above-center",
          labelExpressionInfo: {
            expression: "$feature.hospital_n"
          }
        };


        const District_General_Hospital = new FeatureLayer({
          url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/2",
		  popupTemplate: template,
		  labelingInfo: [labelClass],
        });

         const Divisional_Hospital = new FeatureLayer({
          url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/1",
		  popupTemplate: template,
		  labelingInfo: [labelClass],
        });

           const Base_Hospital = new FeatureLayer({
          url: "https://gisapps.nsdi.gov.lk/server/rest/services/Projects/Hospital/MapServer/0",
		  popupTemplate: template,
		  labelingInfo: [labelClass],
        });




        map.add(District_General_Hospital);
        map.add(Divisional_Hospital);
        map.add(Base_Hospital);

      });

      jQuery(document).ready(function($){
  $(document).on('click', '#viewDiv', function(){
    $('body').prepend('<div class="bs-canvas-overlay bg-dark position-fixed w-100 h-100"></div>');
    if($(this).hasClass('pull-bs-canvas-right'))
      $('.bs-canvas-right').addClass('mr-0');
    else
      $('.bs-canvas-left').addClass('ml-0');
    return false;
  });

  $(document).on('click', '.bs-canvas-close, .bs-canvas-overlay', function(){
    var elm = $(this).hasClass('bs-canvas-close') ? $(this).closest('.bs-canvas') : $('.bs-canvas');
    elm.removeClass('mr-0 ml-0');
    $('.bs-canvas-overlay').remove();
    return false;
  });
});
    </script>

</html>
