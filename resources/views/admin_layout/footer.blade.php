  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <!-- <b>Version</b> 3.2.0 -->
    </div>
    <!-- <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved. -->
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
{{--</div>--}}
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{asset('admin/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- bs-custom-file-input -->
<script src="{{asset('admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('admin/dist/js/adminlte.min.js')}}"></script>
<!-- SweetAlert2 -->
<script src="{{asset('admin/plugins/sweetalert2/sweetalert2.min.js')}}"></script>
<!-- Toastr -->
<script src="{{asset('admin/plugins/toastr/toastr.min.js')}}"></script>
<!-- text field hide -->

<!-- Digital Signature -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>
<!-- <script type="text/javascript" src="https://keith-wood.name/js/jquery.signature.js"></script> -->
<script src="{{asset('admin/jquery.signature.js')}}"></script>
<!-- Year picker -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>

<script src="{{asset('admin/plugins/select2/js/select2.full.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>

<!-- AdminLTE for demo purposes -->
<!-- <script src="{{asset('admin/dist/js/demo.js')}}"></script> -->
<!-- Page specific script -->

<script>


  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
  })

$(function () {
  bsCustomFileInput.init();
});

  (function() {
  window.requestAnimFrame = (function(callback) {
    return window.requestAnimationFrame ||
      window.webkitRequestAnimationFrame ||
      window.mozRequestAnimationFrame ||
      window.oRequestAnimationFrame ||
      window.msRequestAnimaitonFrame ||
      function(callback) {
        window.setTimeout(callback, 1000 / 60);
      };
  })();
});

  $('#development_cost').keydown(function(e) {
  setTimeout(() => {
    let parts = $(this).val().split(".");
    let v = parts[0].replace(/\D/g, ""),
      dec = parts[1]
    let calc_num = Number((dec !== undefined ? v + "." + dec : v));
    let n = new Intl.NumberFormat('en-EN').format(v);
    n = dec !== undefined ? n + "." + dec : n;
    $(this).val(n);
  })
});

 //string validation to avoid numbers and spetial characters
 function check_string(id){
     var val = $("#"+id).val();

      var regexname=  /^[A-Za-z\s,.\0-9]+$/;
      if(val != ""){
        if (!val.match(regexname)) {
            $('#span_'+id).show();
            $('#span_'+id).text("This field only may contain characters");
            $('#submitbtn').attr('disabled', true);
            $('#span_submit_btn').show();
            $('#span_submit_btn').text("There are errors in some text fields, please recheck the form..");

        }else{
            $('#span_'+id).hide();
            $('#submitbtn').attr('disabled', false);
            $('#span_submit_btn').hide();

        }
      }else{
        $('#span_'+id).hide();
        $('#submitbtn').attr('disabled', false);
        $('#span_submit_btn').hide();

      }
    }

    //email validation to avoid invalid emails
    function check_email(id){
     var val = $("#"+id).val();

      var regexname=  /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
      if(val != ""){
        if (!val.match(regexname)) {
            $('#span_'+id).show();
            $('#span_'+id).text("Invalid email address");
            $('#submitbtn').attr('disabled', true);
            $('#span_submit_btn').show();
            $('#span_submit_btn').text("There are errors in some text fields, please recheck the form..");

        }else{
            $('#span_'+id).hide();
            $('#submitbtn').attr('disabled', false);
            $('#span_submit_btn').hide();

        }
      }else{
        $('#span_'+id).hide();
        $('#submitbtn').attr('disabled', false);
        $('#span_submit_btn').hide();
      }
    }

     //Url validation to avoid invalid urls
     function check_url(id){
     var val = $("#"+id).val();

      var regexname=  /^(ftp|http|https):\/\/[^ "]+$/;
      if(val != ""){
        if (!val.match(regexname)) {
            $('#span_'+id).show();
            $('#span_'+id).text("Invalid website address");
            $('#submitbtn').attr('disabled', true);
            $('#span_submit_btn').show();
            $('#span_submit_btn').text("There are errors in some text fields, please recheck the form..");

        }else{
            $('#span_'+id).hide();
            $('#submitbtn').attr('disabled', false);
            $('#span_submit_btn').hide();

        }
      }else{
        $('#span_'+id).hide();
        $('#submitbtn').attr('disabled', false);
        $('#span_submit_btn').hide();
      }
    }

    //avoid <> in text
    function check_textarea(id){
     var val = $("#"+id).val();
    //  [$&+:;=?@#|'<>^*()%!-]
    //   var regexname=  /^[^<>;]*$/;
        var regexname = /^[^<>;~!@#$%^&*\[\]+=:]*$/;

        if(val != ""){
        if (!val.match(regexname)) {
            $('#span_'+id).show();
            // $('#span_'+id).text("Can not contain '<' and '>' in your text");
            $('#span_'+id).text("Invalid character");
            $('#submitbtn').attr('disabled', true);
            $('#span_submit_btn').show();
            $('#span_submit_btn').text("There are errors in some text fields, please recheck the form..");

        }else{
            $('#span_'+id).hide();
            $('#submitbtn').attr('disabled', false);
            $('#span_submit_btn').hide();

        }
      }else{
        $('#span_'+id).hide();
        $('#submitbtn').attr('disabled', false);
        $('#span_submit_btn').hide();
      }
    }

    //only accept ., in text
    function check_dataset(id){
     var val = $("#"+id).val();
    //  [$&+:;=?@#|'<>^*()%!-]
      var regexname=  /^[^`$&+:;=?@#|/'<>^*%!-]*$/;
      if(val != ""){
        if (!val.match(regexname)) {
            $('#span_'+id).show();
            $('#span_'+id).text(" You can use '.' and ',' only");
            $('#submitbtn').attr('disabled', true);
            $('#span_submit_btn').show();
            $('#span_submit_btn').text("There are errors in some text fields, please recheck the form..");

        }else{
            $('#span_'+id).hide();
            $('#submitbtn').attr('disabled', false);
            $('#span_submit_btn').hide();

        }
      }else{
        $('#span_'+id).hide();
        $('#submitbtn').attr('disabled', false);
        $('#span_submit_btn').hide();
      }
    }

    //only accept number in text
    function check_number(id){
     var val = $("#"+id).val();
      var regexname=  /^[0-9]*$/;
      if(val != ""){
        if (!val.match(regexname)) {
            $('#span_'+id).show();
            $('#span_'+id).text("This field only may contain numbers");
            $('#submitbtn').attr('disabled', true);
            $('#span_submit_btn').show();
            $('#span_submit_btn').text("There are errors in some text fields, please recheck the form..");

        }else{
            $('#span_'+id).hide();
            $('#submitbtn').attr('disabled', false);
            $('#span_submit_btn').hide();

        }
      }else{
        $('#span_'+id).hide();
        $('#submitbtn').attr('disabled', false);
        $('#span_submit_btn').hide();
      }
    }




</script>
</body>
</html>
