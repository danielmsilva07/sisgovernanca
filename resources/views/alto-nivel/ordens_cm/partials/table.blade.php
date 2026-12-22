<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary">Ordens Cadastradas</h6>
    </div>
    <div class="card-body">
        {{-- Formulário de Filtros --}}
        <form method="GET" action="{{ route('alto-nivel.ordens-cm') }}">
            <div class="row g-3 mb-3 align-items-end">
                <div class="col-sm-6 col-md-4 col-lg-2">
                    <label for="filtro_nr_ordem_cm" class="form-label small fw-semibold mb-1">Número da Ordem</label>
                    <input type="text"
                           class="form-control form-control-sm"
                           id="filtro_nr_ordem_cm"
                           name="nr_ordem_cm"
                           value="{{ request('nr_ordem_cm') }}"
                           placeholder="Ex: 102">
                </div>

                <div class="col-sm-6 col-md-8 col-lg-3">
                    <label for="filtro_docum_origem" class="form-label small fw-semibold mb-1">Documento</label>
                    <input type="text"
                           class="form-control form-control-sm"
                           id="filtro_docum_origem"
                           name="docum_origem"
                           value="{{ request('docum_origem') }}"
                           placeholder="Buscar por documento...">
                </div>

                <div class="col-sm-6 col-md-4 col-lg-2">
                    <label for="filtro_id_om_resp" class="form-label small fw-semibold mb-1">OM Responsável</label>
                    <select class="form-select form-select-sm" id="filtro_id_om_resp" name="id_om_resp">
                        <option value="">Todas</option>
                        @foreach($omsResp ?? [] as $omResp)
                            <option value="{{ $omResp->id_om_resp }}" {{ (string) request('id_om_resp') === (string) $omResp->id_om_resp ? 'selected' : '' }}>
                                {{ $omResp->sigla_om_resp }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-3">
                    <label for="filtro_id_status_ordem" class="form-label small fw-semibold mb-1">Status</label>
                    <select class="form-select form-select-sm" id="filtro_id_status_ordem" name="id_status_ordem">
                        <option value="">Todos</option>
                        @foreach($statusOrdem ?? [] as $st)
                            <option value="{{ $st->id_status_ordem }}" {{ (string) request('id_status_ordem') === (string) $st->id_status_ordem ? 'selected' : '' }}>
                                {{ $st->nome_status_ordem }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-funnel me-1"></i> Filtrar
                    </button>
                    <a href="{{ route('alto-nivel.ordens-cm') }}" class="btn btn-outline-secondary btn-sm flex-fill">
                        <i class="bi bi-x-lg me-1"></i> Limpar
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" id="dataTable" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 60px;">Ordem</th>
                        <th class="text-center" style="width: 360px;">Resumo da Ordem</th>
                        <th class="text-center" style="width: 160px;">Documento</th>
                        <th class="text-center" style="width: 90px;">OM Origem</th>
                        <th class="text-center" style="width: 80px;">OM Resp.</th>
                        <th class="text-center" style="width: 120px;">Subchefia Líder</th>
                        <th class="text-center" style="width: 130px; max-width: 140px;">Status</th>
                        <th class="text-center" style="width: 110px;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ordens as $ordem)
                        <tr>
                            <td class="text-center fw-bold">{{ $ordem->nr_ordem_cm }}</td>
                            <td style="text-align: justify;">{{ $ordem->resumo_ordem ?: ($ordem->determinacao ?: '-') }}</td>
                            <td>{{ $ordem->docum_origem ?? '-' }}</td>
                            <td>{{ $ordem->omOrigem->sigla_om_origem ?? '-' }}</td>
                            <td>{{ $ordem->oms_responsaveis_siglas }}</td>
                            <td>{{ $ordem->subchefiaLider->sigla_sub_lider ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary text-wrap py-1 px-2" style="white-space: normal; line-height: 1.25; display: inline-block;">
                                    {{ $ordem->statusOrdem->nome_status_ordem ?? 'Pendente' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-info text-white btn-visualizar-ordem" data-id="{{ $ordem->id_ordens_cm }}" title="Visualizar Todos os Dados">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <button type="button" class="btn btn-warning text-dark btn-editar-ordem" data-id="{{ $ordem->id_ordens_cm }}" title="Alterar Dados da Ordem">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary btn-subsidios-ordem" data-id="{{ $ordem->id_ordens_cm }}" title="Visualizar e Cadastrar Subsídios">
                                        <i class="bi bi-journal-plus"></i>
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-historico-ordem" data-id="{{ $ordem->id_ordens_cm }}" title="Histórico de Alterações">
                                        <i class="bi bi-clock-history"></i>
                                    </button>
                                </div>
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