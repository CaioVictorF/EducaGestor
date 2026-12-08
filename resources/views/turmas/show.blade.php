@php
    $pendentes = $alunos->filter(fn ($aluno) => $aluno->isPendente())->count();
    $emDia = $alunos->count() - $pendentes;
    $inicialTurma = mb_strtoupper(mb_substr($turma->nome, 0, 1));
@endphp

<x-layouts.app :title="'Turma '.$turma->nome">
    <div class="mb-6">
        <a href="{{ route('turmas.index') }}" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900">
            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Voltar para turmas
        </a>
    </div>

    <section class="card mb-6 overflow-hidden">
        <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex items-center gap-4">
                <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-xl font-bold text-indigo-600 ring-1 ring-inset ring-indigo-100">
                    {{ $inicialTurma }}
                </div>
                <div class="min-w-0">
                    <h1 class="truncate text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">{{ $turma->nome }}</h1>
                    <p class="mt-1 flex items-center gap-1.5 text-sm text-slate-500">
                        <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Horário: {{ substr($turma->horario, 0, 5) }}
                    </p>
                </div>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <a href="{{ route('turmas.edit', $turma) }}" class="btn btn-secondary">Editar turma</a>
                <a href="{{ route('alunos.create', $turma) }}" class="btn btn-primary">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Novo aluno
                </a>
            </div>
        </div>

        <dl class="grid grid-cols-3 divide-x divide-slate-100 border-t border-slate-100 bg-slate-50/60">
            <div class="px-4 py-4 sm:px-6">
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Alunos</dt>
                <dd class="mt-1 text-xl font-bold text-slate-900 sm:text-2xl">{{ $alunos->count() }}</dd>
            </div>
            <div class="px-4 py-4 sm:px-6">
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Em dia</dt>
                <dd class="mt-1 text-xl font-bold text-emerald-600 sm:text-2xl">{{ $emDia }}</dd>
            </div>
            <div class="px-4 py-4 sm:px-6">
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Pendentes</dt>
                <dd class="mt-1 text-xl font-bold text-red-600 sm:text-2xl">{{ $pendentes }}</dd>
            </div>
        </dl>
    </section>

    <section class="card overflow-hidden">
        <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Alunos matriculados</h2>
                <p class="text-sm text-slate-500">Mensalidades e dados de contato</p>
            </div>
        </div>

        @if ($alunos->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                <div class="flex size-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="size-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-slate-900">Nenhum aluno nesta turma</h3>
                <p class="mt-1 max-w-sm text-sm text-slate-500">Use o botão <strong class="font-semibold text-slate-700">Novo aluno</strong> acima para matricular o primeiro aluno.</p>
            </div>
        @else
            {{-- Celular: cartões empilhados, fáceis de tocar --}}
            <div class="divide-y divide-slate-100 md:hidden">
                @foreach ($alunos as $aluno)
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-sm font-semibold text-indigo-600">
                                    {{ mb_strtoupper(mb_substr($aluno->nome, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-slate-900">{{ $aluno->nome }}</p>
                                    <p class="text-xs text-slate-500">Matrícula {{ $aluno->matricula->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            <x-status-badge :pendente="$aluno->isPendente()" class="shrink-0" />
                        </div>

                        <dl class="mt-3 grid grid-cols-2 gap-x-3 gap-y-2 text-xs">
                            <div>
                                <dt class="font-medium uppercase tracking-wide text-slate-400">Responsável</dt>
                                <dd class="mt-0.5 truncate text-slate-700">{{ $aluno->nome_responsavel }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium uppercase tracking-wide text-slate-400">Mensalidade</dt>
                                <dd class="mt-0.5 font-semibold text-slate-900">R$ {{ number_format($aluno->mensalidade, 2, ',', '.') }}</dd>
                            </div>
                            <div class="col-span-2">
                                <dt class="font-medium uppercase tracking-wide text-slate-400">Próxima cobrança</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $aluno->proxima_cobranca->format('d/m/Y') }}</dd>
                            </div>
                        </dl>

                        <div class="mt-3 flex flex-wrap gap-2">
                            @if ($aluno->isPendente())
                                <form
                                    action="{{ route('alunos.pagar', $aluno) }}"
                                    method="POST"
                                    class="flex-1"
                                    data-confirm="A próxima cobrança de {{ $aluno->nome }} será adiada em um mês."
                                    data-confirm-title="Registrar pagamento?"
                                    data-confirm-button="Sim, registrar"
                                    data-confirm-color="#059669"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn w-full bg-emerald-600 px-3 py-2 text-xs text-white hover:bg-emerald-700">Pagar</button>
                                </form>
                            @endif
                            <a href="{{ route('alunos.show', $aluno) }}" class="btn btn-secondary flex-1 px-3 py-2 text-xs">Ver</a>
                            <a href="{{ route('alunos.edit', $aluno) }}" class="btn btn-secondary flex-1 px-3 py-2 text-xs">Editar</a>
                            <form
                                action="{{ route('alunos.destroy', $aluno) }}"
                                method="POST"
                                class="flex-1"
                                data-confirm="O cadastro de {{ $aluno->nome }} será removido. Esta ação não pode ser desfeita."
                                data-confirm-title="Excluir aluno?"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn w-full border border-red-200 bg-white px-3 py-2 text-xs text-red-600 hover:bg-red-50">Excluir</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tablet/desktop: tabela --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="table-th">Aluno</th>
                            <th class="table-th">Matrícula</th>
                            <th class="table-th">Responsável</th>
                            <th class="table-th">Mensalidade</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($alunos as $aluno)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="table-td">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-sm font-semibold text-indigo-600">
                                            {{ mb_strtoupper(mb_substr($aluno->nome, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-slate-900">{{ $aluno->nome }}</p>
                                            <p class="text-xs text-slate-500">Próxima cobrança: {{ $aluno->proxima_cobranca->format('d/m/Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-td whitespace-nowrap">{{ $aluno->matricula->format('d/m/Y') }}</td>
                                <td class="table-td">
                                    <p class="font-medium text-slate-700">{{ $aluno->nome_responsavel }}</p>
                                    <p class="text-xs text-slate-500">{{ $aluno->numero_responsavel }}</p>
                                </td>
                                <td class="table-td whitespace-nowrap font-medium">R$ {{ number_format($aluno->mensalidade, 2, ',', '.') }}</td>
                                <td class="table-td"><x-status-badge :pendente="$aluno->isPendente()" /></td>
                                <td class="table-td">
                                    <div class="flex items-center justify-end gap-1">
                                        @if ($aluno->isPendente())
                                            <form
                                                action="{{ route('alunos.pagar', $aluno) }}"
                                                method="POST"
                                                data-confirm="A próxima cobrança de {{ $aluno->nome }} será adiada em um mês."
                                                data-confirm-title="Registrar pagamento?"
                                                data-confirm-button="Sim, registrar"
                                                data-confirm-color="#059669"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm bg-emerald-600 text-white hover:bg-emerald-700">Pagar</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('alunos.show', $aluno) }}" class="btn btn-ghost btn-sm">Ver</a>
                                        <a href="{{ route('alunos.edit', $aluno) }}" class="btn btn-ghost btn-sm">Editar</a>
                                        <form
                                            action="{{ route('alunos.destroy', $aluno) }}"
                                            method="POST"
                                            data-confirm="O cadastro de {{ $aluno->nome }} será removido. Esta ação não pode ser desfeita."
                                            data-confirm-title="Excluir aluno?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50 hover:text-red-700">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-layouts.app>
