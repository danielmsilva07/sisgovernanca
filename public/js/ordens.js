/**
 * Visualização e Gerenciamento de Ordens do CM
 * Arquivo: public/js/ordens.js ou resources/js/ordens.js
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Inicializa o Modal do Bootstrap se o elemento existir no DOM
    const modalElement = document.getElementById('modalVisualizarOrdem');
    
    if (!modalElement) {
        // Se o modal não existe nesta página, ignora a execução para não causar erros no console
        return;
    }

    const modalVisualizar = new bootstrap.Modal(modalElement);

    // 2. Event Delegation: Escuta cliques em qualquer lugar do documento (evita problemas com paginação AJAX ou DataTables)
    document.addEventListener('click', function (event) {
        // Verifica se o elemento clicado ou seu ancestral possui a classe .btn-visualizar-ordem
        const button = event.target.closest('.btn-visualizar-ordem');

        if (button) {
            event.preventDefault();

            // Obtém o ID da ordem através do atributo data-id
            const ordemId = button.getAttribute('data-id');

            if (!ordemId) {
                console.error('ID da ordem não informado no atributo data-id do botão.');
                return;
            }

            // Exibe o spinner de carregamento e oculta os dados anteriores
            const loadingSpinner = document.getElementById('modal_loading');
            const modalContent = document.getElementById('modal_content');

            if (loadingSpinner) loadingSpinner.classList.remove('d-none');
            if (modalContent) modalContent.classList.add('d-none');

            // Abre o Modal imediatamente
            modalVisualizar.show();

            // 3. Faz a requisição AJAX para buscar os dados completos da ordem
            fetch(`/alto-nivel/ordens-cm/${ordemId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erro na requisição HTTP (Status: ${response.status})`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.ordem) {
                    const o = data.ordem;

                    // 4. Preenche os campos do Modal com os valores retornados pelo Controller
                    setElementText('view_nr_ordem', '#' + o.nr_ordem_cm);
                    setElementText('view_nr_ordem_val', o.nr_ordem_cm);
                    setElementText('view_docum_origem', o.docum_origem);
                    setElementText('view_data_docum', o.data_docum);
                    setElementText('view_om_origem', o.om_origem);
                    setElementText('view_om_resp', o.om_resp);
                    setElementText('view_sub_lider', o.sub_lider);
                    setElementText('view_sub_apoio', o.sub_apoio);
                    setElementText('view_status', o.status);
                    setElementText('view_prazo', o.prazo);
                    setElementText('view_data_cumpr', o.data_cumpr);
                    setElementText('view_tema_pauta', o.tema_pauta);
                    setElementText('view_resumo_ordem', o.resumo_ordem);
                    setElementText('view_determinacao', o.determinacao);
                    setElementText('view_evento', o.evento);
                    setElementText('view_observacao', o.observacao);

                    // Alterna a exibição: esconde o spinner e exibe o conteúdo preenchido
                    if (loadingSpinner) loadingSpinner.classList.add('d-none');
                    if (modalContent) modalContent.classList.remove('d-none');
                } else {
                    alert(data.message || 'Erro ao carregar os dados da ordem.');
                    modalVisualizar.hide();
                }
            })
            .catch(error => {
                console.error('Erro ao buscar dados da Ordem do CM:', error);
                alert('Erro ao carregar as informações da Ordem. Verifique o console para mais detalhes.');
                modalVisualizar.hide();
            });
        }
    });

    /**
     * Função auxiliar para preencher texto de um elemento com segurança
     */
    function setElementText(elementId, text) {
        const el = document.getElementById(elementId);
        if (el) {
            el.textContent = text ?? '-';
        }
    }
});