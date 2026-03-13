<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Викладачі кафедри</title>
    <!-- Підключаємо CSS через Vite -->
    @vite(['resources/css/style.css', 'resources/css/teachers.css'])
</head>

<body>
    <div class="container">
        <h1>Список викладачів кафедри</h1>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ПІБ</th>
                        <th>Посада</th>
                        <th>Науковий Ступінь</th>
                        <th>Аудиторія</th>
                        <th>Опис</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>{{ $teacher->id }}</td>
                        <td class="name-column">
                            <a href="{{ route('teachers.show', $teacher->id) }}">
                                {{ $teacher->fullname }}
                            </a>
                        </td>
                        <td>
                            <span class="position-badge">
                                {{ $teacher->position }}
                            </span>
                        </td>
                     <td class="degree-cell">
                            @if($teacher->degree)
                                {{ $teacher->degree }}
                            @else
                                <span class="degree-empty">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="room-badge">{{ $teacher->room_number }}</span>
                        </td>
                        <td>
                            <span class="description">{{ $teacher->description }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    
    </div>
</body>
</html>