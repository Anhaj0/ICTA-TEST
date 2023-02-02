<!DOCTYPE html>
<head>
    <title>SLDHA</title>
</head>
<body>

      <h1>{{ $details['title'] }}</h1>

     <p>{{ $details['user'] }}</p>
    <p>{{ $details['body'] }}</p>
    <p>{{ $details['body2'] }}</p>
    <a href="{{ URL::to('/reset_password/'.$details['token']) }}">Reset Password</a>
   
  <p>Thank you,</p>
  <p>Sri Lanka Digital Health Atlas Team.</p> 
</body>
</html>