<x-layouts.app :title="'Editar '.$aluno->nome">
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('alunos.show', $aluno) }}" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Voltar para o aluno
            </a>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 bg-gradient-to-r from-indigo-50 to-violet-50 px-5 py-6 sm:px-8">
                <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Editar aluno</h1>
                <p class="mt-1 text-sm text-slate-600">Atualize os dados de <span class="font-semibold text-slate-800">{{ $aluno->nome }}</span>.</p>
            </div>

            <form action="{{ route('alunos.update', $aluno) }}" method="POST" class="space-y-7 px-5 py-6 sm:px-8 sm:py-7">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert-error">
                        <p class="font-semibold">Não foi possível salvar as alterações.</p>
                        <ul class="mt-1 list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <fieldset class="space-y-5">
                    <legend class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Dados do aluno</legend>

                    <div>
                        <label for="nome" class="label">Nome completo</label>
                        <input
                            id="nome"
                            name="nome"
                            type="text"
                            value="{{ old('nome', $aluno->nome) }}"
                            class="input @error('nome') input-error @enderror"
                            placeholder="Ex.: Maria Silva"
                            autocomplete="name"
                            required
                            autofocus
                        >
                        @error('nome')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="matricula" class="label">Data de matrícula</label>
                            <input
                                id="matricula"
                                name="matricula"
                                type="date"
                                value="{{ old('matricula', $aluno->matricula->format('Y-m-d')) }}"
                                class="input @error('matricula') input-error @enderror"
                                required
                            >
                            @error('matricula')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="mensalidade" class="label">Mensalidade</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-medium text-slate-500">R$</span>
                                <input
                                    id="mensalidade"
                                    name="mensalidade"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    inputmode="decimal"
                                    value="{{ old('mensalidade', $aluno->mensalidade) }}"
                                    class="input pl-10 @error('mensalidade') input-error @enderror"
                                    placeholder="0,00"
                                    required
                                >
                            </div>
                            @error('mensalidade')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="endereco" class="label">Endereço</label>
                        <input
                            id="endereco"
                            name="endereco"
                            type="text"
                            value="{{ old('endereco', $aluno->endereco) }}"
                            class="input @error('endereco') input-error @enderror"
                            placeholder="Rua, número, bairro e cidade"
                            autocomplete="street-address"
                            required
                        >
                        @error('endereco')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="transtornos" class="label">Transtornos / observações importantes</label>
                        <textarea
                            id="transtornos"
                            name="transtornos"
                            rows="3"
                            class="input @error('transtornos') input-error @enderror"
                            placeholder="Ex.: TDAH, autismo, alergias."
                            required
                        >{{ old('transtornos', $aluno->transtornos) }}</textarea>
                        @error('transtornos')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </fieldset>

                <fieldset class="space-y-5 border-t border-slate-100 pt-6">
                    <legend class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Responsável</legend>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="nome_responsavel" class="label">Nome do responsável</label>
                            <input
                                id="nome_responsavel"
                                name="nome_responsavel"
                                type="text"
                                value="{{ old('nome_responsavel', $aluno->nome_responsavel) }}"
                                class="input @error('nome_responsavel') input-error @enderror"
                                placeholder="Ex.: João Silva"
                                autocomplete="name"
                                required
                            >
                            @error('nome_responsavel')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="numero_responsavel" class="label">Contato do responsável</label>
                            <input
                                id="numero_responsavel"
                                name="numero_responsavel"
                                type="tel"
                                inputmode="tel"
                                value="{{ old('numero_responsavel', $aluno->numero_responsavel) }}"
                                class="input @error('numero_responsavel') input-error @enderror"
                                placeholder="(00) 00000-0000"
                                autocomplete="tel"
                                required
                            >
                            @error('numero_responsavel')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                    <a href="{{ route('alunos.show', $aluno) }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
                    <button type="submit" class="btn btn-primary w-full sm:w-auto">Salvar alterações</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
