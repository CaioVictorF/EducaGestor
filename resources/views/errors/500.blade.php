<x-layouts.app title="Erro interno">
    <div class="card mx-auto flex max-w-2xl flex-col items-center justify-center px-6 py-16 text-center">
        <div class="flex size-16 items-center justify-center rounded-2xl bg-red-50 text-red-600">
            <svg class="size-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>
        <p class="mt-6 text-sm font-semibold uppercase tracking-wide text-red-600">Erro 500</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Algo deu errado</h1>
        <p class="mt-2 max-w-md text-sm text-slate-500">Não foi possível concluir esta ação. Tente novamente em instantes.</p>
        <a href="{{ route('turmas.index') }}" class="btn btn-primary mt-8">Voltar para as turmas</a>
    </div>
</x-layouts.app>
