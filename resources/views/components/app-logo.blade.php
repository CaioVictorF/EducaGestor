<a
    {{ $attributes->merge(['class' => 'flex items-center gap-2.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2']) }}
    href="{{ route('turmas.index') }}"
>
    <span class="flex size-9 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm shadow-indigo-600/20">
        <x-app-logo-icon class="size-5" />
    </span>
    <span class="text-lg font-bold tracking-tight text-slate-900">Educa<span class="text-indigo-600">Gestor</span></span>
</a>
