@extends('layouts.app')
@section('title', $view . ' — Deadline.')

@section('content')
@php
    $user = auth()->user();
    $nameParts = preg_split('/\s+/', trim($user->name));
    $firstName = $nameParts[0] ?? 'Kamu';
    $initials = collect($nameParts)->filter()->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');

    $percent = $totalCount ? (int) round(($doneCount / $totalCount) * 100) : 0;
    $soon = \Carbon\Carbon::today()->addDays(3);

    $priorityBadge = [
        'High' => 'bg-[#ffc1d9] text-[#6c2743]',
        'Medium' => 'bg-[#fff2b3] text-[#5e461b]',
        'Low' => 'bg-[#cde7ff] text-[#234b68]',
    ];
    $priorityDot = [
        'High' => 'bg-[#ad4269]',
        'Medium' => 'bg-[#927026]',
        'Low' => 'bg-[#48769a]',
    ];
    $barColors = ['#a7cdb0', '#b6d8bc', '#d4e5bb', '#efe1a9', '#ecc4d2'];

    $subtitle = match ($view) {
        'Selesai' => 'Tugas yang sudah kamu tuntaskan.',
        'Mendatang' => 'Tugas yang belum selesai dengan deadline mulai hari ini.',
        default => 'Atur kuliah, lamaran, dan hal-hal penting lainnya.',
    };
@endphp

<div class="mx-auto grid min-h-dvh max-w-[1680px] gap-5 p-3 sm:p-4 lg:grid-cols-[224px_minmax(0,1fr)] lg:gap-8">
    <aside class="flex flex-col rounded-[24px] bg-ink p-4 text-paper lg:sticky lg:top-4 lg:h-[calc(100dvh-32px)] lg:p-[18px]">
        <div class="flex items-center gap-3 px-1 lg:px-2 lg:pt-3">
            <span class="grid size-10 shrink-0 -rotate-6 place-items-center rounded-[12px] bg-sage text-[#23372d]">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 7h14v13H5zM9 4v5m6-5v5"/><path d="m9 14 2 2 4-4"/>
                </svg>
            </span>
            <div class="min-w-0">
                <div class="font-display text-[23px] leading-none font-bold tracking-[-0.05em]">Deadline<span class="text-[#a8c8ae]">.</span></div>
                <p class="mt-1 text-xs text-[#bfbcb4]">Task & Study Tracker</p>
            </div>
        </div>

        <p class="mt-10 mb-3 hidden px-2 font-mono text-xs tracking-[0.12em] text-[#bfbcb4] lg:block">WORKSPACE</p>
        <nav aria-label="Workspace" class="mt-4 flex flex-wrap gap-1 lg:mt-0 lg:flex-col lg:gap-1.5">
            <a href="{{ route('tasks.index', ['view' => 'Semua Tugas']) }}"
               class="flex min-h-11 items-center gap-3 rounded-[11px] px-3 text-sm font-semibold transition-colors {{ $view === 'Semua Tugas' ? 'bg-[#353537] text-paper' : 'text-[#d0ccc5] hover:bg-[#2a2a2c]' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3.5" y="3.5" width="6" height="6" rx="1.2"/><rect x="14.5" y="3.5" width="6" height="6" rx="1.2"/><rect x="3.5" y="14.5" width="6" height="6" rx="1.2"/><rect x="14.5" y="14.5" width="6" height="6" rx="1.2"/>
                </svg>
                <span>Semua Tugas</span>
                @if ($view === 'Semua Tugas')<span class="ml-auto hidden size-1.5 rounded-full bg-[#b6d4bb] lg:block"></span>@endif
            </a>
            <a href="{{ route('tasks.index', ['view' => 'Mendatang']) }}"
               class="flex min-h-11 items-center gap-3 rounded-[11px] px-3 text-sm font-semibold transition-colors {{ $view === 'Mendatang' ? 'bg-[#353537] text-paper' : 'text-[#d0ccc5] hover:bg-[#2a2a2c]' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3.5" y="6" width="17" height="15" rx="2"/><path d="M7.5 3v5m9-5v5M4 11h16"/>
                </svg>
                <span>Mendatang</span>
                @if ($view === 'Mendatang')<span class="ml-auto hidden size-1.5 rounded-full bg-[#b6d4bb] lg:block"></span>@endif
            </a>
            <a href="{{ route('tasks.index', ['view' => 'Selesai']) }}"
               class="flex min-h-11 items-center gap-3 rounded-[11px] px-3 text-sm font-semibold transition-colors {{ $view === 'Selesai' ? 'bg-[#353537] text-paper' : 'text-[#d0ccc5] hover:bg-[#2a2a2c]' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="8.5"/><path d="m8.5 12 2.4 2.4 4.7-4.9"/>
                </svg>
                <span>Selesai</span>
                @if ($view === 'Selesai')<span class="ml-auto hidden size-1.5 rounded-full bg-[#b6d4bb] lg:block"></span>@endif
            </a>
        </nav>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-[#3d3d40] pt-3 lg:mt-auto lg:block lg:pt-4">
            <div class="flex items-center gap-3 rounded-[13px] lg:bg-[#2b2b2d] lg:p-2.5">
                <div class="grid size-9 shrink-0 place-items-center rounded-full bg-[#efdcc8] font-display text-sm font-bold text-[#49382d]">{{ $initials }}</div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                    <p class="text-xs text-[#c5c0b7]">Mahasiswa</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="lg:mt-2">
                @csrf
                <button type="submit" class="flex min-h-11 items-center gap-2.5 rounded-[11px] px-3 text-sm font-semibold text-[#d0ccc5] hover:bg-[#353537] lg:w-full">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5m4-12 4 4-4 4m4-4H9"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex min-w-0 flex-col pb-5 lg:pr-2">
        <header class="flex min-h-[56px] flex-wrap items-center justify-between gap-2 border-b border-line pb-2">
            <div class="flex items-center gap-2.5 text-sm text-muted">
                <span>Workspace</span>
                <span aria-hidden="true" class="text-[#847e70]">/</span>
                <span class="font-bold text-ink">{{ $view }}</span>
            </div>
            <time datetime="{{ \Carbon\Carbon::today()->toDateString() }}" class="flex items-center gap-2 font-mono text-sm text-muted">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3.5" y="6" width="17" height="15" rx="2"/><path d="M7.5 3v5m9-5v5M4 11h16"/>
                </svg>
                {{ \Carbon\Carbon::today()->locale('id')->translatedFormat('l, d F Y') }}
            </time>
        </header>

        @if (session('success'))
            <div class="mt-4 rounded-xl border border-[#c3d9c2] bg-[#e7efe3] px-4 py-2.5 text-sm font-medium text-[#355040]">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-[#efc2cd] bg-[#fdecee] px-4 py-2.5 text-sm font-medium text-[#8e354d]">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mt-5 grid min-w-0 gap-3.5 lg:grid-cols-[minmax(0,1fr)_260px] xl:grid-cols-[minmax(0,1fr)_280px]">
            <section class="relative isolate flex min-h-[200px] min-w-0 flex-col justify-center overflow-hidden rounded-[22px] border border-[#cadfce] bg-[#dcecdf] px-6 py-6 sm:px-8">
                <svg aria-hidden="true" viewBox="0 0 310 208" class="pointer-events-none absolute right-[-2%] bottom-[-8px] hidden h-[196px] w-[276px] sm:block lg:hidden xl:block" fill="none">
                    <path d="M18 146c19 32 80 39 146 24 72-16 124-51 117-77-5-19-42-26-77-20M34 92c20-21 52-37 90-45" stroke="#72917d" stroke-width="1.2" stroke-dasharray="4 5" stroke-linecap="round"/>
                    <path d="M44 57v22m-11-11h22m200-31v23m-11-11h22M284 110v13m-7-7h14M74 135v12m-6-6h12" stroke="#476453" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="m55 43 4 4m-4 0 4-4m184 109 5 5m-5 0 5-5" stroke="#476453" stroke-width="1.4" stroke-linecap="round"/>
                    <g transform="rotate(-13 155 102)">
                        <rect x="100" y="35" width="111" height="142" rx="8" fill="#799887" stroke="#2a4337" stroke-width="1.5"/>
                        <rect x="94" y="28" width="111" height="142" rx="8" fill="#f9f7e9" stroke="#2a4337" stroke-width="1.5"/>
                        <path d="M111 29v140" stroke="#cbd2ba" stroke-width="1.2"/>
                        <path d="M89 46h13M89 65h13M89 84h13M89 103h13M89 122h13M89 141h13M89 157h13" stroke="#2a4337" stroke-width="2.7" stroke-linecap="round"/>
                        <g stroke="#789185" stroke-width="1.2" stroke-linecap="round">
                            <rect x="123" y="60" width="10" height="10" rx="2"/><path d="M142 65h45"/><path d="m125 65 3 3 7-8" stroke="#395848" stroke-width="1.8"/>
                            <rect x="123" y="79" width="10" height="10" rx="2"/><path d="M142 84h32"/><path d="m125 84 3 3 7-8" stroke="#395848" stroke-width="1.8"/>
                            <rect x="123" y="98" width="10" height="10" rx="2"/><path d="M142 103h45"/><path d="m125 103 3 3 7-8" stroke="#395848" stroke-width="1.8"/>
                            <rect x="123" y="117" width="10" height="10" rx="2"/><path d="M142 122h32"/>
                        </g>
                        <path d="M172 28h15v36l-7.5-5-7.5 5z" fill="#f2b7ca" stroke="#343c32" stroke-width="1.3"/>
                    </g>
                    <g transform="rotate(28 222 119)" stroke="#344a3d" stroke-width="1.4" stroke-linejoin="round">
                        <path d="M218 84a4 4 0 0 1 8 0v61l-4 11-4-11z" fill="#f7dc8b"/>
                        <path d="M218 90h8m-8 55h8m-6 6h4"/>
                        <path d="M218 84a4 4 0 0 1 8 0v6h-8z" fill="#ecb6c5"/>
                    </g>
                </svg>

                <div class="relative sm:max-w-[calc(100%-225px)] lg:max-w-full xl:max-w-[calc(100%-225px)]">
                    <p class="flex items-center gap-2 font-mono text-xs font-medium tracking-[0.13em] text-[#395c48]">
                        <span aria-hidden="true" class="size-2 rounded-full bg-[#50785e]"></span> RUANG BELAJAR
                    </p>
                    <h1 class="mt-2 font-display text-[clamp(2rem,4vw,3.15rem)] leading-[1.05] font-bold tracking-[-0.06em]">
                        Halo, {{ $firstName }}<span class="text-[#537961]">.</span>
                    </h1>
                    <p class="mt-2.5 text-[15px] leading-6 text-[#355040]">
                        @if ($weeklyCount > 0)
                            <strong class="font-bold">{{ $weeklyCount }} tugas</strong> perlu beres dalam 7 hari ke depan.
                        @else
                            Tidak ada tenggat dalam 7 hari ke depan.
                        @endif
                        <br>Satu langkah kecil tetap berarti.
                    </p>
                </div>
            </section>

            <section aria-label="Progres tugas" class="flex min-h-[200px] min-w-0 flex-col rounded-[22px] border border-line bg-[#fdfbf6] p-5 sm:px-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-display text-base font-bold">Progres Tugas</h2>
                    <span class="grid size-9 place-items-center rounded-[11px] bg-[#eeeae1] text-[#5c5a50]">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 19V12m7 7V8m7 11V4"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-2 flex items-baseline gap-2.5">
                    <span class="font-mono text-[36px] leading-tight font-semibold tracking-[-0.08em]">{{ $percent }}%</span>
                    <span class="text-sm font-semibold text-muted">Selesai</span>
                </div>
                <div role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100" class="mt-3 grid grid-cols-5 gap-1">
                    @foreach ($barColors as $i => $color)
                        <div class="h-2 overflow-hidden rounded-full bg-[#eae5db]">
                            <div class="h-full rounded-full transition-all" style="background-color: {{ $color }}; width: {{ max(0, min(100, $percent * 5 - $i * 100)) }}%"></div>
                        </div>
                    @endforeach
                </div>
                <p class="mt-4 text-sm text-muted">
                    <span class="font-mono font-semibold text-ink">{{ $doneCount }} dari {{ $totalCount }}</span> tugas selesai
                </p>
            </section>
        </div>

        <section class="mt-7 min-w-0">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5">
                        <h2 class="font-display text-[28px] leading-tight font-bold tracking-[-0.05em]">{{ $view }}</h2>
                        <span class="rounded-full border border-line bg-[#eeeae1] px-2.5 py-0.5 font-mono text-xs font-semibold text-muted">{{ $tasks->count() }}</span>
                    </div>
                    <p class="mt-1 text-sm text-muted">{{ $subtitle }}</p>
                </div>
                <button type="button" onclick="openAddModal()" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-full bg-ink px-5 text-sm font-bold text-paper transition-colors hover:bg-[#3a3a3d]">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    Tambah Tugas
                </button>
            </div>

            <div class="mt-4 mb-4 flex flex-wrap items-center justify-between gap-2.5">
                @if ($view === 'Semua Tugas')
                    <div role="group" aria-label="Filter status" class="flex max-w-full flex-wrap gap-0.5 rounded-[24px] border border-line bg-[#f1ede5] p-[3px]">
                        @foreach (['Semua', 'Belum Selesai', 'Selesai'] as $f)
                            <a href="{{ route('tasks.index', ['view' => $view, 'filter' => $f, 'search' => $search, 'sort' => $sort]) }}"
                               class="flex min-h-10 items-center rounded-full px-4 text-sm font-semibold transition-colors {{ $filter === $f ? 'bg-ink text-paper' : 'text-muted hover:bg-[#e8e2d7]' }}">
                                {{ $f }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <form method="GET" action="{{ route('tasks.index') }}" class="flex w-full flex-wrap items-center gap-2 sm:ml-auto sm:w-auto">
                    <input type="hidden" name="view" value="{{ $view }}">
                    <input type="hidden" name="filter" value="{{ $filter }}">

                    <label class="flex min-h-11 min-w-0 flex-1 items-center gap-2 rounded-full border border-line bg-[#fdfbf7] px-3.5 text-muted focus-within:border-ink sm:w-[200px]">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                            <circle cx="10.5" cy="10.5" r="5.8"/><path d="m15 15 4 4"/>
                        </svg>
                        <input type="search" name="search" value="{{ $search }}" placeholder="Cari tugas..."
                               class="w-full min-w-0 bg-transparent text-sm text-ink placeholder:text-muted focus:outline-none">
                    </label>

                    <div class="relative flex min-h-11 items-center rounded-full border border-line bg-[#fdfbf7] text-muted focus-within:border-ink">
                        <span class="pointer-events-none absolute left-3">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M7 20V4m-3 3 3-3 3 3m7-3v16m-3-3 3 3 3-3"/>
                            </svg>
                        </span>
                        <select name="sort" aria-label="Urutkan tugas" onchange="this.form.submit()"
                                class="min-h-11 appearance-none rounded-full bg-transparent pr-8 pl-8 text-sm font-semibold text-ink focus:outline-none">
                            <option value="deadline" @selected($sort === 'deadline')>Deadline</option>
                            <option value="priority" @selected($sort === 'priority')>Prioritas</option>
                            <option value="title" @selected($sort === 'title')>Judul</option>
                        </select>
                        <span class="pointer-events-none absolute right-2.5">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </span>
                    </div>
                </form>
            </div>

            @if ($tasks->isNotEmpty())
                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($tasks as $task)
                        @php
                            $isDone = $task->status === 'Done';
                            $taskData = [
                                'id' => $task->id,
                                'title' => $task->title,
                                'description' => $task->description ?? '',
                                'category' => $task->category ?? 'Kuliah',
                                'deadline' => $task->deadline->format('Y-m-d'),
                                'priority' => $task->priority,
                                'status' => $task->status,
                            ];
                        @endphp
                        <article class="flex min-h-[195px] min-w-0 flex-col rounded-[20px] border border-line px-4 pt-3 pb-2.5 sm:px-[18px] {{ $isDone ? 'bg-[#f2f0e9]' : 'bg-[#fdfbf7]' }}">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold {{ $priorityBadge[$task->priority] }}">
                                    <span class="size-1.5 rounded-full {{ $priorityDot[$task->priority] }}"></span>{{ $task->priority }}
                                </span>
                                <span class="rounded-full border border-[#ddd7cb] px-2.5 py-[3px] text-xs font-semibold text-muted">{{ $task->category }}</span>

                                <details class="task-menu relative ml-auto">
                                    <summary aria-label="Opsi untuk {{ $task->title }}" class="grid size-9 cursor-pointer list-none place-items-center rounded-full text-muted transition-colors hover:bg-[#ede8df] [&::-webkit-details-marker]:hidden">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="5" cy="12" r="1" fill="currentColor"/><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="19" cy="12" r="1" fill="currentColor"/>
                                        </svg>
                                    </summary>
                                    <div class="absolute right-0 top-full z-20 mt-1 min-w-32 rounded-2xl border border-line bg-paper p-1.5 shadow-lg">
                                        <button type="button"
                                                onclick='closeAllMenus(); openEditModal(@json($taskData))'
                                                class="block min-h-10 w-full rounded-xl px-3 text-left text-sm font-medium text-ink hover:bg-[#ede8df]">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block min-h-10 w-full rounded-xl px-3 text-left text-sm font-medium text-[#8e354d] hover:bg-[#fdecee]">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </details>
                            </div>

                            <h3 class="mt-2 font-display text-[19px] leading-tight font-bold tracking-[-0.03em] break-words {{ $isDone ? 'text-[#58574e] line-through decoration-[#858277]' : 'text-ink' }}">
                                {{ $task->title }}
                            </h3>
                            <p class="mt-1.5 mb-3.5 line-clamp-2 text-sm leading-5 break-words text-muted">
                                {{ $task->description ?: 'Tidak ada deskripsi.' }}
                            </p>

                            <div class="mt-auto flex items-center justify-between gap-2 border-t border-dashed border-[#ddd7cb] pt-2">
                                <time datetime="{{ $task->deadline->format('Y-m-d') }}"
                                      class="flex items-center gap-2 font-mono text-sm font-medium {{ !$isDone && $task->deadline->lte($soon) ? ($task->deadline->lt($today) ? 'text-[#8e354d]' : 'text-[#8c4339]') : 'text-muted' }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3.5" y="6" width="17" height="15" rx="2"/><path d="M7.5 3v5m9-5v5M4 11h16"/>
                                    </svg>
                                    {{ $task->deadline->locale('id')->translatedFormat('d M Y') }}
                                </time>

                                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" aria-label="Status selesai: {{ $task->title }}" title="{{ $isDone ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                                            class="grid size-9 place-items-center rounded-full border transition-colors {{ $isDone ? 'border-[#c3d9c2] bg-[#d9ead5] text-[#31563d] hover:bg-[#cbe0c6]' : 'border-[#ded8cc] bg-[#f6f3eb] text-[#675f51] hover:border-[#a8c6ac] hover:bg-sage hover:text-[#31563d]' }}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-[20px] border border-dashed border-[#d5cdbf] bg-[#fdfbf7] p-10 text-center">
                    <p class="font-display text-lg font-bold">Tidak ada tugas</p>
                    <p class="mt-1 text-sm text-muted">{{ $search ? 'Coba kata kunci lain.' : 'Tidak ada tugas dalam tampilan ini.' }}</p>
                </div>
            @endif
        </section>

        <footer class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-line pt-4 text-sm text-muted">
            <span>Deadline. · Task & Study Tracker</span>
        </footer>
    </main>
</div>

<dialog id="task-modal" class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[min(32rem,calc(100%-2rem))] overflow-y-auto rounded-[24px] border border-line bg-paper p-6 text-ink backdrop:bg-[#342c24]/40 backdrop:backdrop-blur-[3px] sm:p-7">
    <div class="mb-4 flex items-center justify-between gap-3">
        <h2 id="modal-title" class="font-display text-2xl font-bold tracking-tight">Tambah Tugas</h2>
        <button type="button" aria-label="Tutup" onclick="document.getElementById('task-modal').close()" class="grid size-10 place-items-center rounded-full hover:bg-[#ede8df]">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
    </div>

    <form id="task-form" method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" id="form-method" name="_method" value="POST">

        <label class="block text-sm font-semibold">Judul Tugas
            <input id="f-title" type="text" name="title" required maxlength="100" placeholder="Contoh: Revisi proposal skripsi"
                   class="mt-1.5 min-h-11 w-full rounded-xl border border-[#d9d2c6] bg-[#fdfbf7] px-3 py-2 text-sm focus:border-ink focus:outline-none">
        </label>

        <label class="block text-sm font-semibold">Deskripsi Singkat
            <textarea id="f-desc" name="description" rows="3" maxlength="240" placeholder="Apa yang perlu dikerjakan?"
                      class="mt-1.5 w-full resize-y rounded-xl border border-[#d9d2c6] bg-[#fdfbf7] px-3 py-2 text-sm focus:border-ink focus:outline-none"></textarea>
        </label>

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block text-sm font-semibold">Kategori
                <select id="f-category" name="category"
                        class="mt-1.5 min-h-11 w-full rounded-xl border border-[#d9d2c6] bg-[#fdfbf7] px-3 py-2 text-sm focus:border-ink focus:outline-none">
                    <option value="Kuliah">Kuliah</option>
                    <option value="Lamaran">Lamaran</option>
                    <option value="Pribadi">Pribadi</option>
                </select>
            </label>

            <label class="block text-sm font-semibold">Deadline
                <input id="f-deadline" type="date" name="deadline" required
                       class="mt-1.5 min-h-11 w-full rounded-xl border border-[#d9d2c6] bg-[#fdfbf7] px-3 py-2 font-mono text-sm focus:border-ink focus:outline-none">
            </label>
        </div>

        <fieldset>
            <legend class="text-sm font-semibold">Prioritas</legend>
            <div class="mt-2 flex flex-wrap gap-2">
                <label class="cursor-pointer">
                    <input type="radio" name="priority" value="Low" class="peer sr-only">
                    <span class="flex min-h-10 items-center rounded-full border border-line bg-[#fdfbf7] px-4 text-sm font-semibold transition-colors peer-checked:border-[#234b68] peer-checked:bg-[#cde7ff] peer-checked:text-[#234b68]">Low</span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="priority" value="Medium" class="peer sr-only" checked>
                    <span class="flex min-h-10 items-center rounded-full border border-line bg-[#fdfbf7] px-4 text-sm font-semibold transition-colors peer-checked:border-[#5e461b] peer-checked:bg-[#fff2b3] peer-checked:text-[#5e461b]">Medium</span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="priority" value="High" class="peer sr-only">
                    <span class="flex min-h-10 items-center rounded-full border border-line bg-[#fdfbf7] px-4 text-sm font-semibold transition-colors peer-checked:border-[#6c2743] peer-checked:bg-[#ffc1d9] peer-checked:text-[#6c2743]">High</span>
                </label>
            </div>
        </fieldset>

        <fieldset>
            <legend class="text-sm font-semibold">Status</legend>
            <div class="mt-2 flex gap-2">
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="Todo" class="peer sr-only" checked>
                    <span class="flex min-h-10 items-center rounded-full border border-line bg-[#fdfbf7] px-4 text-sm font-semibold transition-colors peer-checked:border-ink peer-checked:bg-ink peer-checked:text-paper">Todo</span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="Done" class="peer sr-only">
                    <span class="flex min-h-10 items-center rounded-full border border-line bg-[#fdfbf7] px-4 text-sm font-semibold transition-colors peer-checked:border-ink peer-checked:bg-ink peer-checked:text-paper">Done</span>
                </label>
            </div>
        </fieldset>

        <div class="flex justify-end gap-2 border-t border-line pt-4">
            <button type="button" onclick="document.getElementById('task-modal').close()" class="min-h-11 rounded-full px-4 text-sm font-semibold hover:bg-[#ede8df]">Batal</button>
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full bg-ink px-5 text-sm font-bold text-paper transition-colors hover:bg-[#3a3a3d]">Simpan Tugas</button>
        </div>
    </form>
</dialog>

<script>
const modal = document.getElementById('task-modal');
const form = document.getElementById('task-form');

function closeAllMenus() {
    document.querySelectorAll('details.task-menu[open]').forEach(el => el.removeAttribute('open'));
}

document.addEventListener('click', (e) => {
    document.querySelectorAll('details.task-menu[open]').forEach(el => {
        if (!el.contains(e.target)) el.removeAttribute('open');
    });
});

function openAddModal() {
    document.getElementById('modal-title').textContent = 'Tambah Tugas';
    form.action = "{{ route('tasks.store') }}";
    document.getElementById('form-method').value = 'POST';
    form.reset();
    document.getElementById('f-category').value = 'Kuliah';
    document.getElementById('f-deadline').value = new Date().toISOString().split('T')[0];
    form.querySelector('input[name="priority"][value="Medium"]').checked = true;
    form.querySelector('input[name="status"][value="Todo"]').checked = true;
    modal.showModal();
}

function openEditModal(task) {
    document.getElementById('modal-title').textContent = 'Edit Tugas';
    form.action = `/tasks/${task.id}`;
    document.getElementById('form-method').value = 'PUT';
    document.getElementById('f-title').value = task.title;
    document.getElementById('f-desc').value = task.description || '';
    document.getElementById('f-category').value = task.category || 'Kuliah';
    document.getElementById('f-deadline').value = task.deadline;

    const pRadio = form.querySelector(`input[name="priority"][value="${task.priority}"]`);
    if (pRadio) pRadio.checked = true;

    const sRadio = form.querySelector(`input[name="status"][value="${task.status}"]`);
    if (sRadio) sRadio.checked = true;

    modal.showModal();
}
</script>
@endsection