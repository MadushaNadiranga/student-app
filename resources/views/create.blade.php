<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Page</title>
</head>
<body>
    <h1>Add New Student</h1>

<form method='post' action="{{route('student.store')}}">
    @csrf
    @method('post')
  <label>Full Name:</label><br>
  <input type="name" name="name" placeholder='Enter Student Full Name'><br>

  <label>Address:</label><br>
  <input type="address" name="address" placeholder='Enter Student Address'><br>

  <label>Mobile No:</label><br>
  <input type="mobile" name="mobile" placeholder='Enter Student Mobile No'><br><br>

  <input type="submit" value="Submit">
</form> 

</body>
</html>