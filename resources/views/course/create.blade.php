<!DOCTYPE html>
<html>
<head><title>Create Course</title></head>
<body>
<h1>Create Course</h1>
@include('course._form', ['action' => '/courses', 'method' => 'POST', 'course' => null, 'button' => 'Create Course'])
</body>
</html>
