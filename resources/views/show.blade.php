<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $teacher->fullname }} - профіль викладача</title>
     <!-- Підключаємо CSS через Vite -->
    @vite(['resources/css/style.css', 'resources/css/teacher.css'])
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1 class="teacher-name">
                {{ $teacher->fullname }}
            </h1>
            <a href="{{ route('teachers.index') }}" class="return-btn">
                На головну
            </a>
        </div>
        
        <div class="courses-section">
            <h2 class="section-title">📚 Курси, які викладає</h2>
            
            @if(count($courses) > 0)
                <div class="table-container">
                    <table class="courses-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Назва курсу</th>
                                <th>Годин</th>
                                <th>Семестр</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courses as $course)
                            <tr>
                                <td>{{ $course->id }}</td>
                                <td class="course-name">{{ $course->course_name }}</td>
                                <td>
                                    <span class="course-hours">{{ $course->hours }} год</span>
                                </td>
                                <td class="course-semester">{{ $course->semester }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            <!-- @endif -->
        </div>
    </div>
</body>
</html>