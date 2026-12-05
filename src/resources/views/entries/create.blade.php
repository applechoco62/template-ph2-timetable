<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>授業の登録 | POSSE大学</title>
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
    <section class="bg-white border border-slate-200 rounded-lg max-w-xl">
      <div class="px-5 pt-4 pb-3 border-b border-slate-200">
        <h2 class="text-base font-bold text-slate-800">授業の登録</h2>
        <p class="mt-1 text-xs text-slate-500">曜日・時限・授業名を入力してください。教室は空欄でも登録できます。</p>
      </div>

      <form action="/entries" method="POST" class="px-5 py-5 space-y-4">
        @csrf

        <div>
          <label for="day" class="block text-sm font-medium text-slate-700 mb-1">曜日</label>
          <select id="day" name="day" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            @foreach ($dayNames as $value => $name)
              <option value="{{ $value }}">{{ $name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="period" class="block text-sm font-medium text-slate-700 mb-1">時限</label>
          <select id="period" name="period" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
            @for ($i = 1; $i <= 6; $i++)
              <option value="{{ $i }}">{{ $i }}限</option>
            @endfor
          </select>
        </div>

        <div>
          <label for="title" class="block text-sm font-medium text-slate-700 mb-1">授業名</label>
          <input id="title" name="title" type="text" required
                 class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
        </div>

        <div>
          <label for="room" class="block text-sm font-medium text-slate-700 mb-1">教室（任意）</label>
          <input id="room" name="room" type="text" placeholder="例：J201"
                 class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
        </div>

        <div class="flex items-center gap-3 pt-2">
          <button type="submit" class="bg-blue-900 text-white text-sm font-medium px-5 py-2 rounded-md hover:bg-blue-800">
            登録する
          </button>
          <a href="/entries" class="text-sm text-slate-500 hover:underline">一覧に戻る</a>
        </div>
      </form>
    </section>
  </main>

  <footer class="max-w-5xl mx-auto px-4 pb-8 text-xs text-slate-500">
    POSSE大学 学務課
  </footer>
</body>
</html>