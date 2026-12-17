document.addEventListener('DOMContentLoaded', function () {
    const elVis = document.getElementById('modalVisualizarOrdem');
    const elEdit = document.getElementById('modalEditarOrdem');
    const elSub = document.getElementById('modalSubsidiosOrdem');
    const elHist = document.getElementById('modalHistoricoOrdem');

    const modalVisualizar = elVis ? new bootstrap.Modal(elVis) : null;
    const modalEditar = elEdit ? new bootstrap.Modal(elEdit) : null;
    const modalSubsidios = elSub ? new bootstrap.Modal(elSub) : null;
    const modalHistorico = elHist ? new bootstrap.Modal(elHist) : null;

    const BASE_URL = '/alto-nivel/ordens-cm';

    document.addEventListener('click', function (e) {

        // 1. VISUALIZAR TODOS OS DADOS
        const btnVis = e.target.closest('.btn-visualizar-ordem');
        if (btnVis) {
            e.preventDefault();
            const ordemId = btnVis.getAttribute('data-id');

            if (modalVisualizar) modalVisualizar.show();

            const loading = document.getElementById('modal_view_loading');
            const content = document.getElementById('modal_view_content');
            if (loading) loading.classList.remove('d-none');
            if (content) content.classList.add('d-none');

            fetch(`${BASE_URL}/${ordemId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.ordem) {
                    const o = data.ordem;
                    
                    const setTxt = (id, val) => {
                        const el = document.getElementById(id);
                        if (el) el.textContent = (val !== null && val !== undefined && val !== '') ? val : '-';
                    };

                    setTxt('view_nr_ordem', '#' + (o.nr_ordem_cm || '-'));
                    setTxt('view_nr_ordem_val', o.nr_ordem_cm);
                    setTxt('view_docum_origem', o.docum_origem);
                    setTxt('view_data_docum', o.data_docum);
                    setTxt('view_om_origem', o.om_origem);
                    setTxt('view_om_resp', o.om_resp);
                    setTxt('view_sub_lider', o.sub_lider);
                    setTxt('view_sub_apoio', o.sub_apoio);
                    setTxt('view_status', o.status);
                    setTxt('view_prazo', o.prazo);
                    setTxt('view_data_cumpr', o.data_cumpr);
                    setTxt('view_tema_pauta', o.tema_pauta);
                    setTxt('view_resumo_ordem', o.resumo_ordem);
                    setTxt('view_determinacao', o.determinacao);
                    setTxt('view_evento', o.evento);
                    setTxt('view_observacao', o.observacao);
                    setTxt('view_created_at', o.created_at);

                    if (loading) loading.classList.add('d-none');
                    if (content) content.classList.remove('d-none');
                }
            })
            .catch(err => console.error('Erro ao carregar visualização:', err));
            return;
        }

        // 2. EDITAR DADOS DA ORDEM
        const btnEdit = e.target.closest('.btn-editar-ordem');
        if (btnEdit) {
            e.preventDefault();
            const ordemId = btnEdit.getAttribute('data-id');

            if (modalEditar) modalEditar.show();

            const formEdit = document.getElementById('formEditarOrdem');
            if (formEdit) formEdit.action = `${BASE_URL}/atualizar/${ordemId}`;

            const loading = document.getElementById('modal_edit_loading');
            const content = document.getElementById('modal_edit_content');
            if (loading) loading.classList.remove('d-none');
            if (content) content.classList.add('d-none');

            fetch(`${BASE_URL}/${ordemId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.ordem) {
                    const o = data.ordem;
                    const setVal = (id, val) => {
                        const el = document.getElementById(id);
                        if (el) el.value = (val !== '-' && val !== null && val !== undefined) ? val : '';
                    };

                    const titleEl = document.getElementById('edit_title_nr');
                    if (titleEl) titleEl.textContent = '#' + o.nr_ordem_cm;

                    setVal('edit_nr_ordem_cm', o.nr_ordem_cm);
                    setVal('edit_docum_origem', o.docum_origem);
                    setVal('edit_data_docum', o.data_docum_raw);
                    setVal('edit_id_om_origem', o.id_om_origem);
                    setVal('edit_id_om_resp', o.id_om_resp);
                    setVal('edit_id_sub_lider', o.id_sub_lider);
                    setVal('edit_id_status_ordem', o.id_status_ordem);
                    setVal('edit_prazo', o.prazo_raw);
                    setVal('edit_data_cumpr', o.data_cumpr_raw);
                    setVal('edit_tema_pauta', o.tema_pauta);
                    setVal('edit_resumo_ordem', o.resumo_ordem);
                    setVal('edit_determinacao', o.determinacao);
                    setVal('edit_evento', o.evento);
                    setVal('edit_observacao', o.observacao);

                    document.querySelectorAll('.edit-sub-apoio-check').forEach(chk => chk.checked = false);
                    if (o.id_sub_apoio && Array.isArray(o.id_sub_apoio)) {
                        o.id_sub_apoio.forEach(idSub => {
                            const chk = document.getElementById(`edit_sub_apoio_${idSub}`);
                            if (chk) chk.checked = true;
                        });
                    }

                    if (loading) loading.classList.add('d-none');
                    if (content) content.classList.remove('d-none');
                }
            })
            .catch(err => console.error('Erro ao carregar edição:', err));
            return;
        }

        // 3. SUBSÍDIOS
        const btnSub = e.target.closest('.btn-subsidios-ordem');
        if (btnSub) {
            e.preventDefault();
            const ordemId = btnSub.getAttribute('data-id');
            const hiddenId = document.getElementById('subsidio_ordem_id');
            if (hiddenId) hiddenId.value = ordemId;

            if (modalSubsidios) modalSubsidios.show();
            carregarSubsidios(ordemId);
            return;
        }

        // 4. HISTÓRICO
        const btnHist = e.target.closest('.btn-historico-ordem');
        if (btnHist) {
            e.preventDefault();
            const ordemId = btnHist.getAttribute('data-id');
            if (modalHistorico) modalHistorico.show();
            carregarHistorico(ordemId);
            return;
        }
    });

    function carregarSubsidios(ordemId) {
        const container = document.getElementById('subsidios_list_container');
        if (!container) return;
        container.innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div> Carregando subsídios...</div>';

        fetch(`${BASE_URL}/${ordemId}/subsidios`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            const titleNr = document.getElementById('subsidio_nr_ordem');
            if (titleNr && data.ordem) {
                titleNr.textContent = '#' + (data.ordem.nr_ordem_cm || ordemId);
            }

            const countEl = document.getElementById('subsidios_count');

            if (data.success && data.subsidios && data.subsidios.length > 0) {
                if (countEl) countEl.textContent = data.subsidios.length + ' registro(s)';
                
                let html = '<div class="list-group">';
                data.subsidios.forEach(s => {
                    html += `
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between mb-1">
                                <small class="text-primary fw-bold">${s.docum_subsidio ? 'Doc: ' + s.docum_subsidio : 'Sem doc. referência'}</small>
                                <small class="text-muted">${s.data || '-'} por ${s.usuario || 'Usuário'}</small>
                            </div>
                            <p class="mb-1 text-dark">${s.medida_adotada || '-'}</p>
                        </div>`;
                });
                html += '</div>';
                container.innerHTML = html;
            } else {
                if (countEl) countEl.textContent = '0 registros';
                container.innerHTML = '<p class="text-muted text-center py-3 mb-0">Nenhum subsídio registrado para esta ordem.</p>';
            }
        })
        .catch(err => {
            console.error('Erro ao carregar subsídios:', err);
            container.innerHTML = '<div class="alert alert-danger mb-0 py-2">Não foi possível carregar os subsídios.</div>';
        });
    }

    function carregarHistorico(ordemId) {
        const container = document.getElementById('historico_list_container');
        if (!container) return;
        container.innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-secondary"></div> Carregando histórico...</div>';

        fetch(`${BASE_URL}/${ordemId}/historico`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            const titleNr = document.getElementById('historico_nr_ordem');
            const headerResumo = document.getElementById('historico_resumo_ordem');
            const headerBox = document.getElementById('historico_ordem_header');
            if (headerResumo && data.ordem) {
                headerResumo.textContent = data.ordem.resumo_ordem || data.ordem.determinacao || '-';
                if (headerBox) headerBox.classList.remove('d-none');
            }
            if (titleNr && data.ordem) {
                titleNr.textContent = '#' + (data.ordem.nr_ordem_cm || ordemId);
            }

            if (data.success && data.historicos && data.historicos.length > 0) {
                let html = '<div class="list-group">';
                const labels = {
                    resumo_ordem: 'Resumo da Ordem',
                    determinacao: 'Resumo da Ordem',
                    docum_origem: 'Documento de Origem',
                    data_docum: 'Data do Documento',
                    prazo: 'Prazo Limite',
                    data_cumpr: 'Data de Cumprimento',
                    tema_pauta: 'Tema / Pauta',
                    evento: 'Evento',
                    observacao: 'Observação',
                    id_status_ordem: 'Status da Ordem',
                    id_om_origem: 'OM Origem',
                    id_om_resp: 'OM Responsável',
                    id_sub_lider: 'Subchefia Líder',
                    id_sub_apoio: 'Subchefia(s) Apoio'
                };
                data.historicos.forEach(h => {
                    let detalhesHtml = '';
                    if (h.tipo_acao === 'Edição' && h.dados_anteriores && h.dados_novos) {
                        const mudancas = [];
                        const chaves = new Set([...Object.keys(h.dados_anteriores), ...Object.keys(h.dados_novos)]);
                        chaves.forEach(chave => {
                            if (['updated_at', 'created_at', 'id_ordens_cm'].includes(chave)) return;
                            const vAnt = h.dados_anteriores[chave];
                            const vNov = h.dados_novos[chave];
                            const sAnt = (vAnt === null || vAnt === undefined) ? '' : String(vAnt);
                            const sNov = (vNov === null || vNov === undefined) ? '' : String(vNov);
                            if (sAnt !== sNov) {
                                const rotulo = labels[chave] || chave;
                                mudancas.push(`<li><strong>${rotulo}:</strong> <span class="text-danger text-decoration-line-through">${sAnt || '(vazio)'}</span> <i class="bi bi-arrow-right mx-1 text-muted"></i> <span class="text-success">${sNov || '(vazio)'}</span></li>`);
                            }
                        });
                        if (mudancas.length > 0) {
                            detalhesHtml = `<ul class="small mb-0 mt-2 ps-3 text-secondary">${mudancas.join('')}</ul>`;
                        }
                    } else if (h.tipo_acao === 'Atualização de Subsídio' && h.dados_novos) {
                        const doc = h.dados_novos.docum_subsidio ? `Doc: ${h.dados_novos.docum_subsidio} - ` : '';
                        detalhesHtml = `<p class="small mb-0 mt-1 text-muted">${doc}${h.dados_novos.medida_adotada || ''}</p>`;
                    }
                    html += `
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-primary">${h.tipo_acao || 'Ação'}</span>
                                <small class="text-muted">${h.data || '-'} por ${h.usuario || 'Sistema'}</small>
                            </div>
                            ${detalhesHtml}
                        </div>`;
                });
                html += '</div>';
                container.innerHTML = html;
            } else {
                container.innerHTML = '<p class="text-muted text-center py-3 mb-0">Nenhum histórico registrado para esta ordem.</p>';
            }
        })
        .catch(err => {
            console.error('Erro ao carregar histórico:', err);
            container.innerHTML = '<div class="alert alert-danger mb-0 py-2">Não foi possível carregar o histórico.</div>';
        });
    }

    const formSubsidio = document.getElementById('formAdicionarSubsidio');
    if (formSubsidio) {
        formSubsidio.addEventListener('submit', function (e) {
            e.preventDefault();
            const ordemId = document.getElementById('subsidio_ordem_id').value;
            const formData = new FormData(this);

            fetch(`${BASE_URL}/${ordemId}/subsidios`, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.reset();
                    carregarSubsidios(ordemId);
                } else {
                    alert('Erro ao salvar subsídio: ' + (data.message || 'Erro desconhecido.'));
                }
            })
            .catch(err => console.error('Erro ao salvar subsídio:', err));
        });
    }
});