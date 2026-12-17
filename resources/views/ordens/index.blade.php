@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    {{-- Mensagens de Sucesso ou Erro --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800">Ordens do CM</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNovaOrdem">
            <i class="bi bi-plus-lg me-1"></i> Nova Ordem do CM
        </button>
    </div>

    {{-- Tabela Principal das Ordens --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Ordens Cadastradas</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 80px;">Nº CM</th>
                            <th>Documento Origem</th>
                            <th>OM Origem</th>
                            <th>OM Resp.</th>
                            <th>Subchefia Líder</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Prazo</th>
                            <th class="text-center" style="width: 140px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ordens as$ordem)
                            <tr>
                                <td class="text-center fw-bold">{{ $ordem->nr_ordem_cm }}</td>
                                <td>{{ $ordem->docum_origem ?? '-' }}</td>
                                <td>{{ $ordem->omOrigem->sigla_om_origem ?? '-' }}</td>
                                <td>{{ $ordem->omResponsavel->sigla_om_resp ?? '-' }}</td>
                                <td>{{ $ordem->subchefiaLider->sigla_sub_lider ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">
                                        {{ $ordem->statusOrdem->desc_status_ordem ?? 'Pendente' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    {{ $ordem->prazo ? date('d/m/Y', strtotime($ordem->prazo)) : '-' }}
                                </td>
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn btn-sm btn-info text-white btn-visualizar-ordem" 
                                            data-id="{{ $ordem->id_ordens_cm }}"
                                            title="Visualizar Dados Completos">
                                        <i class="bi bi-eye-fill"></i> Visualizar
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Nenhuma Ordem do CM encontrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DE VISUALIZAÇÃO DOS DADOS COMPLETOS --}}
<div class="modal fade" id="modalVisualizarOrdem" tabindex="-1" aria-labelledby="modalVisualizarOrdemLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalVisualizarOrdemLabel">
                    <i class="bi bi-file-text me-2"></i> Detalhes da Ordem do CM <span id="view_nr_ordem"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- Spinner de Carregamento --}}
                <div id="modal_loading" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando dados...</span>
                    </div>
                    <p class="mt-2 text-muted">Carregando informações da ordem...</p>
                </div>

                {{-- Conteúdo dos Dados Preenchidos --}}
                <div id="modal_content" class="d-none">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted mb-0">Nº da Ordem</label>
                            <p class="fw-bold" id="view_nr_ordem_val">-</p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted mb-0">Documento de Origem</label>
                            <p class="fw-bold" id="view_docum_origem">-</p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted mb-0">Data do Documento</label>
                            <p class="fw-bold" id="view_data_docum">-</p>
                        </div>

                        <hr class="my-2">

                        <div class="col-md-3">
                            <label class="form-label text-muted mb-0">OM Origem</label>
                            <p class="fw-bold" id="view_om_origem">-</p>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted mb-0">OM Responsável</label>
                            <p class="fw-bold" id="view_om_resp">-</p>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted mb-0">Subchefia Líder</label>
                            <p class="fw-bold" id="view_sub_lider">-</p>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted mb-0">Subchefia(s) Apoio</label>
                            <p class="fw-bold" id="view_sub_apoio">-</p>
                        </div>

                        <hr class="my-2">

                        <div class="col-md-4">
                            <label class="form-label text-muted mb-0">Status</label>
                            <p><span class="badge bg-info text-dark" id="view_status">-</span></p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted mb-0">Prazo de Cump.</label>
                            <p class="fw-bold text-danger" id="view_prazo">-</p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted mb-0">Data de Cump.</label>
                            <p class="fw-bold text-success" id="view_data_cumpr">-</p>
                        </div>

                        <hr class="my-2">

                        <div class="col-12">
                            <label class="form-label text-muted mb-0">Tema / Pauta</label>
                            <div class="p-2 bg-light rounded border fw-bold" id="view_tema_pauta">-</div>
                        </div>

                        <div class="col-12 mt-2">
                            <label class="form-label text-muted mb-0">Determinação / Despacho</label>
                            <div class="p-2 bg-light rounded border" id="view_determinacao">-</div>
                        </div>

                        <div class="col-12 mt-2">
                            <label class="form-label text-muted mb-0">Evento / Contexto</label>
                            <div class="p-2 bg-light rounded border" id="view_evento">-</div>
                        </div>

                        <div class="col-12 mt-2">
                            <label class="form-label text-muted mb-0">Observação</label>
                            <div class="p-2 bg-light rounded border" id="view_observacao">-</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('modalVisualizarOrdem');
    if (!modalElement) return;

    const modalVisualizar = new bootstrap.Modal(modalElement);

    // Event Delegation: captura cliques mesmo se a tabela for modificada dinamicamente
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-visualizar-ordem');
        if (!btn) return;

        e.preventDefault();
        const ordemId = btn.getAttribute('data-id');

        if (!ordemId) {
            console.error('ID da ordem não encontrado no botão.');
            return;
        }

        // Mostra o modal e ativa o spinner
        document.getElementById('modal_loading').classList.remove('d-none');
        document.getElementById('modal_content').classList.add('d-none');
        modalVisualizar.show();

        // Requisição para a rota show
        fetch(`/alto-nivel/ordens-cm/${ordemId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Falha na resposta do servidor (HTTP ' + response.status + ')');
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.ordem) {
                const o = data.ordem;

                document.getElementById('view_nr_ordem').textContent = '#' + (o.nr_ordem_cm || '-');
                document.getElementById('view_nr_ordem_val').textContent = o.nr_ordem_cm || '-';
                document.getElementById('view_docum_origem').textContent = o.docum_origem || '-';
                document.getElementById('view_data_docum').textContent = o.data_docum || '-';
                document.getElementById('view_om_origem').textContent = o.om_origem || '-';
                document.getElementById('view_om_resp').textContent = o.om_resp || '-';
                document.getElementById('view_sub_lider').textContent = o.sub_lider || '-';
                document.getElementById('view_sub_apoio').textContent = o.sub_apoio || '-';
                document.getElementById('view_status').textContent = o.status || '-';
                document.getElementById('view_prazo').textContent = o.prazo || '-';
                document.getElementById('view_data_cumpr').textContent = o.data_cumpr || '-';
                document.getElementById('view_tema_pauta').textContent = o.tema_pauta || '-';
                document.getElementById('view_determinacao').textContent = o.determinacao || '-';
                document.getElementById('view_evento').textContent = o.evento || '-';
                document.getElementById('view_observacao').textContent = o.observacao || '-';

                document.getElementById('modal_loading').classList.add('d-none');
                document.getElementById('modal_content').classList.remove('d-none');
            } else {
                alert('Não foi possível obter os dados da ordem.');
                modalVisualizar.hide();
            }
        })
        .catch(error => {
            console.error('Erro na requisição:', error);
            alert('Erro ao carregar as informações da ordem.');
            modalVisualizar.hide();
        });
    });
});
</script>
@endpushh