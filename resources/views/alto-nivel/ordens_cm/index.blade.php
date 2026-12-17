@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    {{-- Mensagens de Sucesso ou Erro --}}
    @include('alto-nivel.ordens_cm.partials.alerts')

    {{-- Cabeçalho da Página --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800">Ordens do Comandante da Marinha</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNovaOrdem">
            <i class="bi bi-plus-lg me-1"></i> Nova Ordem do CM
        </button>
    </div>

    {{-- Tabela Principal das Ordens --}}
    @include('alto-nivel.ordens_cm.partials.table')
</div>

{{-- Modais --}}
@include('alto-nivel.ordens_cm.partials.modal_nova_ordem')
@include('alto-nivel.ordens_cm.partials.modal_visualizar_ordem')
@include('alto-nivel.ordens_cm.partials.modal_editar_ordem')
@include('alto-nivel.ordens_cm.partials.modal_subsidios_ordem')
@include('alto-nivel.ordens_cm.partials.modal_historico_ordem')

@endsection

@push('scripts')
    <script src="{{ asset('js/ordens-cm.js') }}"></script>
@endpush