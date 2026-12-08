<x-layouts.app title="Página não encontrada">
    <div class="card mx-auto flex max-w-2xl flex-col items-center justify-center px-6 py-16 text-center">
        <div class="flex size-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
            <svg class="size-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
        </div>
        <p class="mt-6 text-sm font-semibold uppercase tracking-wide text-indigo-600">Erro 404</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Página não encontrada</h1>
        <p class="mt-2 max-w-md text-sm text-slate-500">O endereço que você tentou acessar não existe ou foi movido.</p>
        <a href="{{ route('turmas.index') }}" class="btn btn-primary mt-8">Voltar para as turmas</a>
    </div>
</x-layouts.app>
