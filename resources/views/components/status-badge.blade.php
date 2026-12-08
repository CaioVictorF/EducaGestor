@props(['pendente' => false])

@if ($pendente)
    <span {{ $attributes->merge(['class' => 'badge badge-danger']) }}>
        <span class="size-1.5 rounded-full bg-red-500"></span>
        Pendente
    </span>
@else
    <span {{ $attributes->merge(['class' => 'badge badge-success']) }}>
        <span class="size-1.5 rounded-full bg-emerald-500"></span>
        Em dia
    </span>
@endif
