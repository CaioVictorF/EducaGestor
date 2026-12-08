@php
    $totalAlunos = $turmas->sum('alunos_count');
    $mediaAlunos = $turmas->count() > 0 ? round($totalAlunos / $turmas->count(), 1) : 0;
@endphp

<x-layouts.app title="Turmas">
    <section class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 px-5 py-7 text-white shadow-xl shadow-indigo-600/20 sm:px-8 sm:py-8">
        <div class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-24 size-48 rounded-full bg-violet-300/20 blur-2xl"></div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-50 ring-1 ring-inset ring-white/20">
                    Painel de gestão
                </span>
                <h1 class="mt-4 text-2xl font-bold tracking-tight sm:text-4xl">Suas turmas</h1>
                <p class="mt-2 text-sm text-indigo-100 sm:text-base">Organize turmas, acompanhe alunos e controle as mensalidades em um só lugar.</p>
            </div>

            <a href="{{ route('turmas.create') }}" class="btn w-full bg-white text-indigo-700 shadow-sm hover:bg-indigo-50 lg:w-auto">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Nova turma
            </a>
        </div>

        <dl class="relative mt-7 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-inset ring-white/15 backdrop-blur">
                <dt class="text-xs font-medium uppercase tracking-wide text-indigo-100">Turmas</dt>
                <dd class="mt-1 text-2xl font-bold">{{ $turmas->count() }}</dd>
            </div>
            <div class="rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-inset ring-white/15 backdrop-blur">
                <dt class="text-xs font-medium uppercase tracking-wide text-indigo-100">Alunos matriculados</dt>
                <dd class="mt-1 text-2xl font-bold">{{ $totalAlunos }}</dd>
            </div>
            <div class="rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-inset ring-white/15 backdrop-blur">
                <dt class="text-xs font-medium uppercase tracking-wide text-indigo-100">Média por turma</dt>
                <dd class="mt-1 text-2xl font-bold">{{ number_format($mediaAlunos, 1, ',', '.') }}</dd>
            </div>
        </dl>
    </section>

    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">Lista de turmas</h2>
            <p class="text-sm text-slate-500">{{ $turmas->count() }} turma(s) cadastrada(s)</p>
        </div>
    </div>

    @if ($turmas->isEmpty())
        <div class="card flex flex-col items-center justify-center px-6 py-14 text-center">
            <div class="flex size-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                <svg class="size-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.09 9.09 0 0 0 3.74-.34c.11-.55.18-1.12.2-1.7A11.98 11.98 0 0 0 12 5.25c-3.4 0-6.46 1.41-8.66 3.68" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h.008v.008H7.5V8.25Zm0 6h.008v.008H7.5v-.008Zm0 6h.008v.008H7.5v-.008Zm3 0h.008v.008H10.5v-.008Zm0-6h.008v.008H10.5v-.008Zm3 0h.008v.008H13.5v-.008Zm0-6h.008v.008H13.5v-.008Z" />
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-slate-900">Nenhuma turma cadastrada</h3>
            <p class="mt-1 max-w-sm text-sm text-slate-500">Crie sua primeira turma para começar a matricular alunos.</p>
            <a href="{{ route('turmas.create') }}" class="btn btn-primary mt-6">Criar primeira turma</a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 xl:grid-cols-3">
            @foreach ($turmas as $turma)
                <article class="card flex flex-col overflow-hidden transition hover:border-indigo-200 hover:shadow-md">
                    <div class="flex items-start gap-4 p-5">
                        <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-lg font-bold text-indigo-600 ring-1 ring-inset ring-indigo-100">
                            {{ mb_strtoupper(mb_substr($turma->nome, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="truncate text-base font-semibold text-slate-900 sm:text-lg">{{ $turma->nome }}</h3>
                            <p class="mt-1 flex items-center gap-1.5 text-sm text-slate-500">
                                <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                {{ substr($turma->horario, 0, 5) }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/60 px-5 py-3">
                        <span class="text-sm text-slate-500">
                            <strong class="font-semibold text-slate-900">{{ $turma->alunos_count }}</strong>
                            {{ $turma->alunos_count === 1 ? 'aluno' : 'alunos' }}
                        </span>

                        <div class="flex flex-wrap items-center gap-1">
                            <a href="{{ route('turmas.show', $turma) }}" class="btn btn-primary btn-sm">Abrir</a>
                            <a href="{{ route('turmas.edit', $turma) }}" class="btn btn-ghost btn-sm">Editar</a>
                            <form
                                action="{{ route('turmas.destroy', $turma) }}"
                                method="POST"
                                data-confirm="A turma {{ $turma->nome }} e todos os seus alunos serão removidos. Esta ação não pode ser desfeita."
                                data-confirm-title="Excluir turma?"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50 hover:text-red-700">Excluir</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-layouts.app>
