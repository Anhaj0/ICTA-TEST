<!DOCTYPE html>
<head>
    <title>SLDHA</title>
</head>
<body>

      <h1>{{ $details['title'] }}</h1>

     <p>{{ $details['user'] }}</p>
    <p>{{ $details['body'] }}</p>
    <a href="{{ URL::to('/approval_request_three/'.$details['token']) }}">Enlistment Application</a>
   
  <p>Thank you,</p>
  <p>Sri Lanka Digital Health Atlas Team.</p> 
</body>
</html>