<!DOCTYPE html>
<html>
<head><title>Edit Course</title></head>
<body>
<h1>Edit Course</h1>
@include('course._form', ['action' => '/courses/' . $course->id, 'method' => 'PUT', 'button' => 'Update Course'])
</body>
</html>
