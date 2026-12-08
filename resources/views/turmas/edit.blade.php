<x-layouts.app :title="'Editar '.$turma->nome">
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('turmas.show', $turma) }}" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Voltar para a turma
            </a>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 bg-gradient-to-r from-indigo-50 to-violet-50 px-5 py-6 sm:px-8">
                <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Editar turma</h1>
                <p class="mt-1 text-sm text-slate-600">Atualize o nome ou o horário da turma.</p>
            </div>

            <form action="{{ route('turma-update', $turma) }}" method="POST" class="space-y-6 px-5 py-6 sm:px-8 sm:py-7">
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

                <div>
                    <label for="nome" class="label">Nome da turma</label>
                    <input
                        id="nome"
                        name="nome"
                        type="text"
                        value="{{ old('nome', $turma->nome) }}"
                        class="input @error('nome') input-error @enderror"
                        placeholder="Ex.: Maternal A"
                        autocomplete="off"
                        required
                        autofocus
                    >
                    @error('nome')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="horario" class="label">Horário</label>
                    <input
                        id="horario"
                        name="horario"
                        type="time"
                        value="{{ old('horario', substr($turma->horario, 0, 5)) }}"
                        class="input @error('horario') input-error @enderror"
                        required
                    >
                    @error('horario')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-xs text-slate-500">Horário de início das aulas.</p>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                    <a href="{{ route('turmas.show', $turma) }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
                    <button type="submit" class="btn btn-primary w-full sm:w-auto">Salvar alterações</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
