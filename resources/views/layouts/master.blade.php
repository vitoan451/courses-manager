<!DOCTYPE html>
<html>
<head>
    <title>Course Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 200px; height:100vh;">
        <h4>Menu</h4>
        <ul class="nav flex-column">
            <li><a href="{{ route('courses.index') }}" class="text-white">Courses</a></li>
            <li><a href="#" class="text-white">Lessons</a></li>
            <li><a href="#" class="text-white">Enrollments</a></li>
        </ul>
    </div>

    <!-- Content -->
    <div class="p-4 w-100">
        @include('components.alert')

        @yield('content')
    </div>
</div>

</body>
</html>