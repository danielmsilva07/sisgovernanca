{{-- MODAL HISTÓRICO DE ALTERAÇÕES --}}
<div class="modal fade" id="modalHistoricoOrdem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-clock-history me-2"></i> Histórico de Alterações - Ordem nº <span id="historico_nr_ordem"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 p-2 bg-light rounded border d-none" id="historico_ordem_header">
                    <small class="text-muted d-block fw-semibold">Resumo da Ordem:</small>
                    <span id="historico_resumo_ordem" class="text-dark fw-medium"></span>
                </div>
                <div id="historico_list_container">
                    <div class="text-center py-4">
                        <div class="spinner-border text-secondary" role="status"></div>
                        <p class="mt-2 text-muted">Carregando histórico de alterações...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
