{{-- MODAL VISUALIZAR DADOS DA ORDEM --}}
<div class="modal fade" id="modalVisualizarOrdem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <div>
                    <h5 class="modal-title d-inline-block me-2">
                        <i class="bi bi-file-earmark-text me-2"></i>Detalhes da Ordem do CM
                    </h5>
                    <span class="badge bg-primary fs-6" id="view_nr_ordem">#--</span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body bg-light">
                {{-- Spinner Loading --}}
                <div id="modal_view_loading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted">Carregando dados da ordem...</p>
                </div>

                {{-- Conteúdo dos Dados --}}
                <div id="modal_view_content" class="d-none">
                    
                    {{-- Bloco 1: Identificação e Origem --}}
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-card-list me-2"></i>Identificação e Origem
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Número da Ordem</small>
                                    <span class="fw-bold" id="view_nr_ordem_val">-</span>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Documento de Origem</small>
                                    <span class="fw-bold" id="view_docum_origem">-</span>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Data do Documento</small>
                                    <span class="fw-bold" id="view_data_docum">-</span>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">OM de Origem</small>
                                    <span class="fw-bold" id="view_om_origem">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bloco 2: Responsabilidades e Subchefias --}}
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-people me-2"></i>Responsabilidades e Subchefias
                            </h6>
                            <div class="row g-3 mb-2">
                                <div class="col-md-4">
                                    <small class="text-muted d-block">OM Responsável</small>
                                    <span class="fw-bold" id="view_om_resp">-</span>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Subchefia Líder</small>
                                    <span class="fw-bold" id="view_sub_lider">-</span>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Status Atual</small>
                                    <span class="fw-bold text-primary" id="view_status">-</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <small class="text-muted d-block">Subchefia(s) de Apoio</small>
                                    <span class="fw-bold" id="view_sub_apoio">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bloco 3: Prazos --}}
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-calendar-event me-2"></i>Prazos
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Prazo Limite</small>
                                    <span class="fw-bold text-danger" id="view_prazo">-</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Data de Cumprimento</small>
                                    <span class="fw-bold text-success" id="view_data_cumpr">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bloco 4: Detalhamento --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-chat-left-text me-2"></i>Detalhamento da Ordem
                            </h6>
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Tema / Pauta</small>
                                <div class="p-2 bg-light rounded border" id="view_tema_pauta">-</div>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Resumo da Ordem</small>
                                <div class="p-2 bg-light rounded border" id="view_resumo_ordem">-</div>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Determinação</small>
                                <div class="p-2 bg-light rounded border" id="view_determinacao">-</div>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Evento / Contexto</small>
                                <div class="p-2 bg-light rounded border" id="view_evento">-</div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted d-block mb-1">Observação</small>
                                <div class="p-2 bg-light rounded border" id="view_observacao">-</div>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">Cadastrado em: <span id="view_created_at">-</span></small>
                            </div>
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