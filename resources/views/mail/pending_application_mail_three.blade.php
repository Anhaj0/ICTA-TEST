<!DOCTYPE html>
<head>
    <title>SLDHA</title>
</head>
<body>

      <h1>{{ $details['title'] }}</h1>

     <p>{{ $details['user'] }}</p>
    <p>{{ $details['body'] }}</p>
    <a href="{{ URL::to('/approval_request_three/'.$details['token']) }}">Enlistment Application</a>

      <p>If you are not registered yet, please go through <a href="{{ URL::to('/register') }}">Register</a> link to register. Please choose <span style="font-weight: 700;">{{ $details['institution'] }}</span> as your institute.</p>

      <p>Once you register, MOH Admin will approve your user account.</p>

      <p>After approved, you can login and approve the application using above link.</p>

      <p></p>
  <p>Thank you,</p>
  <p>Sri Lanka Digital Health Atlas Team.</p>
</body>
</html>
