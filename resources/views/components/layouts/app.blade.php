@props(['title' => null])

<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
    <head>
        @include('partials.head', ['title' => $title])
    </head>
    <body class="flex min-h-full flex-col bg-slate-50 text-slate-800">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <x-app-logo />

                <nav class="hidden items-center gap-1 md:flex" aria-label="Navegação principal">
                    <a
                        href="{{ route('turmas.index') }}"
                        class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('turmas.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        Turmas
                    </a>
                </nav>

                <div class="flex items-center gap-2">
                    {{-- Na listagem de turmas o botão do painel já cumpre esse papel --}}
                    @unless (request()->routeIs('turmas.index'))
                        <a href="{{ route('turmas.create') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Nova turma
                        </a>
                    @endunless

                    <button
                        type="button"
                        data-mobile-menu-toggle
                        aria-expanded="false"
                        aria-label="Abrir menu"
                        class="inline-flex size-10 items-center justify-center rounded-lg text-slate-600 transition hover:bg-slate-100 md:hidden"
                    >
                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
            </div>

            <div data-mobile-menu class="hidden border-t border-slate-200 bg-white md:hidden">
                <nav class="mx-auto flex w-full max-w-6xl flex-col gap-1 px-4 py-3 sm:px-6" aria-label="Navegação móvel">
                    <a
                        href="{{ route('turmas.index') }}"
                        class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('turmas.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}"
                    >
                        Turmas
                    </a>
                    @unless (request()->routeIs('turmas.index'))
                        <a href="{{ route('turmas.create') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">
                            Nova turma
                        </a>
                    @endunless
                </nav>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
            @if (session('success'))
                <div data-auto-dismiss class="alert-success mb-6 flex items-start justify-between gap-4">
                    <p class="flex items-start gap-2">
                        <svg class="mt-0.5 size-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </p>
                    <button type="button" onclick="this.closest('[data-auto-dismiss]').remove()" class="text-emerald-600 transition hover:text-emerald-800" aria-label="Fechar aviso">
                        &times;
                    </button>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="border-t border-slate-200 bg-white pb-[env(safe-area-inset-bottom)]">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-1 px-4 py-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <p><span class="font-semibold text-slate-700">EducaGestor</span> &mdash; Gestão de turmas e alunos</p>
                <p>{{ date('Y') }}</p>
            </div>
        </footer>
    </body>
</html>
