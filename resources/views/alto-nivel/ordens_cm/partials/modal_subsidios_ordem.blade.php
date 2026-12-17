{{-- MODAL SUBSÍDIOS / MEDIDAS ADOTADAS --}}
<div class="modal fade" id="modalSubsidiosOrdem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-journal-plus me-2"></i> Subsídios - Ordem nº <span id="subsidio_nr_ordem"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- Formulário de Adição --}}
                <form id="formAdicionarSubsidio" class="mb-4 p-3 bg-light rounded border">
                    @csrf
                    <input type="hidden" id="subsidio_ordem_id" name="ordem_id">
                    
                    <h6 class="fw-bold mb-3 text-primary">
                        <i class="bi bi-plus-circle me-1"></i> Registrar Novo Subsídio / Medida Adotada
                    </h6>
                    
                    <div class="mb-3">
                        <label for="docum_subsidio" class="form-label text-muted small">Documento Formalizador (Opcional)</label>
                        <input type="text" class="form-control" id="docum_subsidio" name="docum_subsidio" placeholder="Ex: Ofício nº 45/2026, CI nº 12/2026, Despacho...">
                    </div>
                    
                    <div class="mb-3">
                        <label for="medida_adotada" class="form-label text-muted small">Descrição da Medida Adotada <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="medida_adotada" name="medida_adotada" rows="3" required placeholder="Descreva a medida adotada ou andamento realizado para cumprimento desta ordem..."></textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i> Adicionar Subsídio
                        </button>
                    </div>
                </form>

                {{-- Título da Lista --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-card-heading me-1"></i> Subsídios Registrados
                    </h6>
                    <span class="badge bg-secondary" id="subsidios_count">0 registros</span>
                </div>

                {{-- Container onde o JS vai injetar os itens e remover o spinner --}}
                <div id="subsidios_list_container">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Carregando histórico de medidas...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
