<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登録授業一覧</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    @php
        $dayNames = [1 => '月', 2 => '火', 3 => '水', 4 => '木', 5 => '金'];
    @endphp

    <header class="bg-blue-900 text-white">
    <div class="max-w-5xl mx-auto px-4 py-4">
        <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
        <h1 class="mt-1 text-xl font-bold">わたしの時間割づくり</h1>
    </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-6">
    <section class="min-w-0 bg-white border border-slate-200 rounded-lg">
        <div class="px-5 pt-4 pb-3 border-b border-slate-200 flex items-start justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-800">登録した授業の一覧</h2>
            <p class="mt-1 text-xs text-slate-500">曜日、時限の順に並べています。</p>
        </div>
        <a href="/entries/create" class="shrink-0 bg-blue-900 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-blue-800">
            ＋ 授業を登録
        </a>
        </div>
        <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-700">
            <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="px-4 py-2 font-medium whitespace-nowrap">曜日</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">時限</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">授業名</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">教室</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($entries as $entry)
                <tr class="border-t border-slate-200">
                    <td class="px-4 py-2 whitespace-nowrap">{{ $dayNames[$entry->day] ?? $entry->day }}</td>
                    <td class="px-4 py-2 whitespace-nowrap">{{ $entry->period }}</td>
                    <td class="px-4 py-2 whitespace-nowrap">{{ $entry->title }}</td>
                    <td class="px-4 py-2 whitespace-nowrap">{{ $entry->room }}</td>
                </tr>
            @empty
                <tr>
                    <td class="px-4 py-2 whitespace-nowrap" colspan="4">登録した授業がありません。</td>
                </tr>
            @endforelse
        </tbody>
        </table>
        </div>
    </section>
    </main>
