<!DOCTYPE html>
<html>
<title>Student Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<body>
<style>
table, th, td {
  border: 1px solid black;
}
</style>
<!-- Sidebar -->
<div class="w3-sidebar w3-light-grey w3-bar-block" style="width:20%">
  <h3 class="w3-bar-item">Menu</h3>
  <a href="#" class="w3-bar-item w3-button">Home</a>
  <a href="{{route('student.create')}}" class="w3-bar-item w3-button">Add Student</a>
</div>

<!-- Page Content -->
<div style="margin-left:20%">

<div class="w3-container w3-teal">
  <h1>Student Management System</h1>
</div>


<div class="w3-container">
<h2>Students</h2>
</div>
<table>
  <tr>
    <th>Name</th>
    <th>Address</th>
    <th>Mobile</th>
    <th>Update</th>
    <th>Delete</th>
  </tr>
  <tr>
    @foreach($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->address }}</td>
            <td>{{ $student->mobile }}</td>
            <td>
                <a href="{{route('student.edit', ['student' => $student])}}">Update</a>
            </td>

            <td>
                <form method="post" action="{{route('student.delete', ['student' => $student ])}}">
                @csrf
                @method('delete')
                    <input type=submit value='Delete' />

                </form>
            </td>
    @endforeach
  </tr>
</table>
</div>
      
</body>
</html>
