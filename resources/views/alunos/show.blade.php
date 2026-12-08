@php
    $pendente = $aluno->isPendente();
    $inicial = mb_strtoupper(mb_substr($aluno->nome, 0, 1));
@endphp

<x-layouts.app :title="$aluno->nome">
    <div class="mx-auto max-w-4xl">
        <div class="mb-6">
            <a href="{{ route('turmas.show', $turma) }}" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Voltar para {{ $turma->nome }}
            </a>
        </div>

        <article class="card overflow-hidden">
            <div class="flex flex-col gap-5 border-b border-slate-100 bg-gradient-to-r from-indigo-50 to-violet-50 px-5 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex size-16 shrink-0 items-center justify-center rounded-2xl bg-indigo-600 text-2xl font-bold text-white shadow-lg shadow-indigo-600/20">
                        {{ $inicial }}
                    </div>
                    <div class="min-w-0">
                        <h1 class="truncate text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">{{ $aluno->nome }}</h1>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <x-status-badge :pendente="$pendente" />
                            <span class="text-sm text-slate-600">Turma {{ $turma->nome }}</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('alunos.edit', $aluno) }}" class="btn btn-secondary w-full sm:w-auto">Editar dados</a>
            </div>

            <dl class="grid grid-cols-1 gap-x-8 gap-y-6 px-5 py-7 sm:grid-cols-2 sm:px-8">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Matrícula</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $aluno->matricula->format('d/m/Y') }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Mensalidade</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">R$ {{ number_format($aluno->mensalidade, 2, ',', '.') }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Próxima cobrança</dt>
                    <dd class="mt-1 text-sm font-medium {{ $pendente ? 'text-red-600' : 'text-slate-900' }}">
                        {{ $aluno->proxima_cobranca->format('d/m/Y') }}
                        @if ($pendente)
                            <span class="font-normal">(vencida)</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Responsável</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $aluno->nome_responsavel }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Contato do responsável</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">
                        <a href="tel:{{ preg_replace('/\D/', '', $aluno->numero_responsavel) }}" class="text-indigo-600 hover:text-indigo-800">{{ $aluno->numero_responsavel }}</a>
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Endereço</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $aluno->endereco }}</dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Transtornos / observações</dt>
                    <dd class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $aluno->transtornos }}</dd>
                </div>
            </dl>

            <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <a href="{{ route('turmas.show', $turma) }}" class="btn btn-secondary w-full sm:w-auto">Voltar para a turma</a>

                <div class="flex flex-col gap-2 sm:flex-row">
                    @if ($pendente)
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
                            <button type="submit" class="btn w-full bg-emerald-600 text-white hover:bg-emerald-700 sm:w-auto">Registrar pagamento</button>
                        </form>
                    @endif

                    <form
                        action="{{ route('alunos.destroy', $aluno) }}"
                        method="POST"
                        data-confirm="O cadastro de {{ $aluno->nome }} será removido. Esta ação não pode ser desfeita."
                        data-confirm-title="Excluir aluno?"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-full sm:w-auto">Excluir aluno</button>
                    </form>
                </div>
            </div>
        </article>
    </div>
</x-layouts.app>
