<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>わたしの時間割づくり | POSSE大学</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8">

    <h2 class="text-xl font-bold mb-2">月曜日の授業</h2>
    <table class="border mb-8">
        <tr>
            <th class="border px-4 py-2">時限</th>
            <th class="border px-4 py-2">科目名</th>
            <th class="border px-4 py-2">担当教員</th>
            <th class="border px-4 py-2">教室</th>
        </tr>
        @foreach ($mondayCourses as $course)
            <tr>
                <td class="border px-4 py-2">{{ $course->period }}限</td>
                <td class="border px-4 py-2">{{ $course->name }}</td>
                <td class="border px-4 py-2">{{ $course->teacher }}</td>
                <td class="border px-4 py-2">{{ $course->room }}</td>
            </tr>
        @endforeach
    </table>

    <h2 class="text-xl font-bold mb-2">必修科目</h2>
    <table class="border">
        <tr>
            <th class="border px-4 py-2">科目名</th>
            <th class="border px-4 py-2">単位数</th>
        </tr>
        @foreach ($requiredCourses as $course)
            <tr>
                <td class="border px-4 py-2">{{ $course->name }}</td>
                <td class="border px-4 py-2">{{ $course->credits }}</td>
            </tr>
        @endforeach
    </table>

</body>
</html>