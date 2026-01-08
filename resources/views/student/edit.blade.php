<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Page</title>
</head>
<body>
    <h1>Edit Student</h1>

<form method='post' action="{{route('student.update', ['student'=> $student])}}">
    @csrf
    @method('put')
  <label>Full Name:</label><br>
  <input type="name" name="name" placeholder='Enter Student Full Name' value="{{$student -> name}}"><br>

  <label>Address:</label><br>
  <input type="text" name="address" placeholder='Enter Student Address' value="{{$student -> address}}"><br>

  <label>Mobile No:</label><br>
  <input type="text" name="mobile" placeholder='Enter Student Mobile No' value="{{$student -> mobile}}"><br><br>

  <input type="submit" value="Submit">
</form> 

</body>
</html>