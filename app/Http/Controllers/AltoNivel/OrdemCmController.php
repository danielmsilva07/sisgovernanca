<?php

namespace App\Http\Controllers\AltoNivel;

use App\Http\Controllers\Controller;
use App\Models\HistoricoOrdemCm;
use App\Models\OmOrigem;
use App\Models\OmResponsavel;
use App\Models\OrdemCm;
use App\Models\StatusOrdem;
use App\Models\SubchefiaApoio;
use App\Models\SubchefiaLider;
use App\Models\SubsidioOrdemCm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrdemCmController extends Controller
{
    /**
     * Exibe a listagem principal das Ordens do CM com dados para modais
     */
    public function index(Request $request)
    {
        $ordens = OrdemCm::with([
            'omOrigem',
            'subchefiaLider',
            'statusOrdem',
            'subsidios',
            'historicos',
        ])
            ->when($request->filled('nr_ordem_cm'), function ($query) use ($request) {
                $nrOrdem = trim((string) $request->input('nr_ordem_cm'));
                $query->whereRaw('CAST(nr_ordem_cm AS TEXT) LIKE ?', ["%{$nrOrdem}%"]);
            })
            ->when($request->filled('docum_origem'), function ($query) use ($request) {
                $docum = mb_strtolower(trim((string) $request->input('docum_origem')));
                $query->whereRaw('LOWER(docum_origem) LIKE ?', ["%{$docum}%"]);
            })
            ->when($request->filled('id_om_resp'), function ($query) use ($request) {
                $idOmResp = (int) $request->input('id_om_resp');
                $colType = Schema::getColumnType('ordens_cm', 'id_om_resp');

                if (in_array($colType, ['json', 'jsonb'], true)) {
                    $query->whereJsonContains('id_om_resp', $idOmResp);
                } else {
                    $query->where('id_om_resp', $idOmResp);
                }
            })
            ->when($request->filled('id_status_ordem'), function ($query) use ($request) {
                $query->where('id_status_ordem', (int) $request->input('id_status_ordem'));
            })
            ->orderBy('nr_ordem_cm', 'asc')
            ->get();

        $omsOrigem = OmOrigem::orderBy('sigla_om_origem')->get();
        $omsResp = OmResponsavel::orderBy('sigla_om_resp')->get();
        $omsRespSiglas = $omsResp->pluck('sigla_om_resp', 'id_om_resp');

        $ordens->each(function (OrdemCm $ordem) use ($omsRespSiglas) {
            $siglas = collect($ordem->getOmRespIds())
                ->map(fn (int $id) => $omsRespSiglas->get($id))
                ->filter()
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->all();

            $ordem->setOmsResponsaveisSiglas(!empty($siglas) ? implode(', ', $siglas) : '-');
        });
        $subchefiasLider = SubchefiaLider::orderBy('sigla_sub_lider')->get();
        $subchefiasApoio = SubchefiaApoio::orderBy('sigla_sub_apoio')->get();
        $statusOrdem = StatusOrdem::orderBy('nome_status_ordem')->get();

        $ultimoNumeroOrdem = OrdemCm::getUltimoNumeroOrdem();
        $proximoNumeroOrdem = OrdemCm::getProximoNumeroOrdem();

        return view('alto-nivel.ordens_cm.index', [
            'title' => 'Ordens do CM — SisGovernança',
            'ordens' => $ordens,
            'omsOrigem' => $omsOrigem,
            'omsResp' => $omsResp,
            'subchefiasLider' => $subchefiasLider,
            'subchefiasApoio' => $subchefiasApoio,
            'statusOrdem' => $statusOrdem,
            'ultimoNumeroOrdem' => $ultimoNumeroOrdem,
            'proximoNumeroOrdem' => $proximoNumeroOrdem,
        ]);
    }

    /**
     * Exibe ou retorna os dados completos de uma Ordem do CM específica
     */
    public function show(Request $request, $id)
    {
        try {
            $ordem = OrdemCm::with([
                'omOrigem',
                'subchefiaLider',
                'statusOrdem',
                'subsidios.user',
                'historicos.user',
            ])->findOrFail($id);

            $subApoioSiglas = [];
            if (!empty($ordem->id_sub_apoio) && is_array($ordem->id_sub_apoio)) {
                $subApoioSiglas = SubchefiaApoio::whereIn('id_sub_apoio', $ordem->id_sub_apoio)
                    ->pluck('sigla_sub_apoio')
                    ->toArray();
            }

            return response()->json([
                'success' => true,
                'ordem' => [
                    'id_ordens_cm' => $ordem->id_ordens_cm,
                    'nr_ordem_cm' => $ordem->nr_ordem_cm,
                    'docum_origem' => $ordem->docum_origem ?? '-',
                    'data_docum' => $ordem->data_docum ? date('d/m/Y', strtotime($ordem->data_docum)) : '-',
                    'data_docum_raw' => $ordem->data_docum ? date('Y-m-d', strtotime($ordem->data_docum)) : '',
                    'id_om_origem' => $ordem->id_om_origem,
                    'om_origem' => $ordem->omOrigem->sigla_om_origem ?? '-',
                    'id_om_resp' => $ordem->id_om_resp,
                    'om_resp' => $ordem->oms_responsaveis_siglas,
                    'id_sub_lider' => $ordem->id_sub_lider,
                    'sub_lider' => $ordem->subchefiaLider->sigla_sub_lider ?? '-',
                    'id_sub_apoio' => $ordem->id_sub_apoio ?? [],
                    'sub_apoio' => !empty($subApoioSiglas) ? implode(', ', $subApoioSiglas) : '-',
                    'id_status_ordem' => $ordem->id_status_ordem,
                    'status' => $ordem->statusOrdem->nome_status_ordem ?? '-',
                    'prazo' => $ordem->prazo ? date('d/m/Y', strtotime($ordem->prazo)) : '-',
                    'prazo_raw' => $ordem->prazo ? date('Y-m-d', strtotime($ordem->prazo)) : '',
                    'data_cumpr' => $ordem->data_cumpr ? date('d/m/Y', strtotime($ordem->data_cumpr)) : '-',
                    'data_cumpr_raw' => $ordem->data_cumpr ? date('Y-m-d', strtotime($ordem->data_cumpr)) : '',
                    'tema_pauta' => $ordem->tema_pauta ?? '-',
                    'resumo_ordem' => $ordem->resumo_ordem ?? '-',
                    'determinacao' => $ordem->determinacao ?? '-',
                    'evento' => $ordem->evento ?? '-',
                    'observacao' => $ordem->observacao ?? '-',
                    'created_at' => $ordem->created_at ? $ordem->created_at->format('d/m/Y H:i:s') : '-',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar dados da ordem: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Salva uma nova Ordem do CM no banco de dados
     */
    public function store(Request $request)
    {
        $request->validate([
            'nr_ordem_cm' => ['required', 'integer', 'min:1', 'unique:ordens_cm,nr_ordem_cm'],
            'docum_origem' => ['nullable', 'string', 'max:255'],
            'data_docum' => ['nullable', 'date'],
            'id_om_origem' => ['nullable', 'integer', 'exists:om_origem,id_om_origem'],
            'id_om_resp' => ['nullable', 'integer', 'exists:om_responsavel,id_om_resp'],
            'id_sub_lider' => ['nullable', 'integer', 'exists:subchefia_lider,id_sub_lider'],
            'id_sub_apoio' => ['nullable', 'array'],
            'id_sub_apoio.*' => ['integer', 'exists:subchefia_apoio,id_sub_apoio'],
            'id_status_ordem' => ['nullable', 'integer', 'exists:status_ordem,id_status_ordem'],
            'prazo' => ['nullable', 'date'],
            'data_cumpr' => ['nullable', 'date'],
            'tema_pauta' => ['nullable', 'string'],
            'resumo_ordem' => ['nullable', 'string'],
            'determinacao' => ['nullable', 'string'],
            'evento' => ['nullable', 'string'],
            'observacao' => ['nullable', 'string'],
        ], [
            'nr_ordem_cm.required' => 'O número da ordem é obrigatório.',
            'nr_ordem_cm.min' => 'O número da ordem não pode ser zero ou negativo.',
            'nr_ordem_cm.unique' => 'Já existe uma Ordem do CM cadastrada com esse número.',
        ]);

        DB::beginTransaction();
        try {
            $subApoio = $request->has('id_sub_apoio') && is_array($request->id_sub_apoio)
                ? array_values(array_map('intval', $request->id_sub_apoio))
                : [];

            $ordem = OrdemCm::create([
                'nr_ordem_cm' => (int) $request->nr_ordem_cm,
                'docum_origem' => $request->input('docum_origem'),
                'data_docum' => $request->input('data_docum'),
                'id_om_origem' => $request->filled('id_om_origem') ? (int) $request->id_om_origem : null,
                'id_om_resp' => $request->filled('id_om_resp') ? (int) $request->id_om_resp : null,
                'id_sub_lider' => $request->filled('id_sub_lider') ? (int) $request->id_sub_lider : null,
                'id_sub_apoio' => $subApoio,
                'id_status_ordem' => $request->filled('id_status_ordem') ? (int) $request->id_status_ordem : null,
                'prazo' => $request->input('prazo'),
                'data_cumpr' => $request->input('data_cumpr'),
                'tema_pauta' => $request->input('tema_pauta'),
                'resumo_ordem' => $request->input('resumo_ordem'),
                'determinacao' => $request->input('determinacao'),
                'evento' => $request->input('evento'),
                'observacao' => $request->input('observacao'),
            ]);

            HistoricoOrdemCm::create([
                'id_ordens_cm' => $ordem->id_ordens_cm,
                'id_user' => Auth::id() ?? 1,
                'tipo_acao' => 'Criação',
                'dados_anteriores' => null,
                'dados_novos' => $ordem->toArray(),
                'created_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('alto-nivel.ordens-cm')
                ->with('success', "Ordem do CM nº {$ordem->nr_ordem_cm} cadastrada com sucesso!");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('alto-nivel.ordens-cm')
                ->with('error', 'Erro ao cadastrar a Ordem do CM: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Atualiza os dados de uma Ordem do CM existente
     */
    public function update(Request $request, $id)
    {
        $ordem = OrdemCm::findOrFail($id);

        $request->validate([
            'nr_ordem_cm' => ['required', 'integer', 'min:1', 'unique:ordens_cm,nr_ordem_cm,'.$id.',id_ordens_cm'],
            'docum_origem' => ['nullable', 'string', 'max:255'],
            'data_docum' => ['nullable', 'date'],
            'id_om_origem' => ['nullable', 'integer', 'exists:om_origem,id_om_origem'],
            'id_om_resp' => ['nullable', 'integer', 'exists:om_responsavel,id_om_resp'],
            'id_sub_lider' => ['nullable', 'integer', 'exists:subchefia_lider,id_sub_lider'],
            'id_sub_apoio' => ['nullable', 'array'],
            'id_sub_apoio.*' => ['integer', 'exists:subchefia_apoio,id_sub_apoio'],
            'id_status_ordem' => ['nullable', 'integer', 'exists:status_ordem,id_status_ordem'],
            'prazo' => ['nullable', 'date'],
            'data_cumpr' => ['nullable', 'date'],
            'tema_pauta' => ['nullable', 'string'],
            'resumo_ordem' => ['nullable', 'string'],
            'determinacao' => ['nullable', 'string'],
            'evento' => ['nullable', 'string'],
            'observacao' => ['nullable', 'string'],
        ], [
            'nr_ordem_cm.required' => 'O número da ordem é obrigatório.',
            'nr_ordem_cm.min' => 'O número da ordem não pode ser zero ou negativo.',
            'nr_ordem_cm.unique' => 'Já existe outra Ordem do CM cadastrada com esse número.',
        ]);

        DB::beginTransaction();
        try {
            $dadosAnteriores = $ordem->toArray();

            $subApoio = $request->has('id_sub_apoio') && is_array($request->id_sub_apoio)
                ? array_values(array_map('intval', $request->id_sub_apoio))
                : [];

            $ordem->update([
                'nr_ordem_cm' => (int) $request->nr_ordem_cm,
                'docum_origem' => $request->input('docum_origem'),
                'data_docum' => $request->input('data_docum'),
                'id_om_origem' => $request->filled('id_om_origem') ? (int) $request->id_om_origem : null,
                'id_om_resp' => $request->filled('id_om_resp') ? (int) $request->id_om_resp : null,
                'id_sub_lider' => $request->filled('id_sub_lider') ? (int) $request->id_sub_lider : null,
                'id_sub_apoio' => $subApoio,
                'id_status_ordem' => $request->filled('id_status_ordem') ? (int) $request->id_status_ordem : null,
                'prazo' => $request->input('prazo'),
                'data_cumpr' => $request->input('data_cumpr'),
                'tema_pauta' => $request->input('tema_pauta'),
                'resumo_ordem' => $request->input('resumo_ordem'),
                'determinacao' => $request->has('determinacao') ? $request->input('determinacao') : $ordem->determinacao,
                'evento' => $request->input('evento'),
                'observacao' => $request->input('observacao'),
            ]);

            $dadosNovos = $ordem->fresh() ? $ordem->fresh()->toArray() : $ordem->toArray();

            HistoricoOrdemCm::create([
                'id_ordens_cm' => $ordem->id_ordens_cm,
                'id_user' => Auth::id() ?? 1,
                'tipo_acao' => 'Edição',
                'dados_anteriores' => $dadosAnteriores,
                'dados_novos' => $dadosNovos,
                'created_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('alto-nivel.ordens-cm')
                ->with('success', "Ordem do CM nº {$ordem->nr_ordem_cm} atualizada com sucesso!");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('alto-nivel.ordens-cm')
                ->with('error', 'Erro ao atualizar a Ordem do CM: '.$e->getMessage());
        }
    }

    /**
     * Registra um novo subsídio
     */
    public function storeSubsidio(Request $request, $id)
    {
        $ordem = OrdemCm::findOrFail($id);

        $request->validate([
            'docum_subsidio' => ['nullable', 'string', 'max:255'],
            'medida_adotada' => ['required', 'string', 'min:3'],
        ], [
            'medida_adotada.required' => 'A medida adotada deve ser preenchida.',
            'medida_adotada.min' => 'A medida adotada deve conter pelo menos 3 caracteres.',
        ]);

        DB::beginTransaction();
        try {
            $subsidio = SubsidioOrdemCm::create([
                'id_ordens_cm' => $ordem->id_ordens_cm,
                'id_user' => Auth::id() ?? 1,
                'docum_subsidio' => $request->filled('docum_subsidio') ? trim($request->docum_subsidio) : null,
                'medida_adotada' => trim($request->medida_adotada),
            ]);

            $dataSubsidio = $subsidio->created_at ? $subsidio->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i');

            HistoricoOrdemCm::create([
                'id_ordens_cm' => $ordem->id_ordens_cm,
                'id_user' => Auth::id() ?? 1,
                'tipo_acao' => 'Atualização de Subsídio',
                'dados_anteriores' => null,
                'dados_novos' => [
                    'id_subsidios_ordens_cm' => $subsidio->id_subsidios_ordens_cm,
                    'docum_subsidio' => $subsidio->docum_subsidio,
                    'medida_adotada' => $subsidio->medida_adotada,
                    'created_at' => $dataSubsidio,
                ],
                'created_at' => now(),
            ]);

            DB::commit();

            /** @var User|null $currentUser */
            $currentUser = Auth::user();
            $nomeUsuario = $currentUser ? $currentUser->name : 'Usuário';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Subsídio registrado com sucesso!',
                    'subsidio' => [
                        'id' => $subsidio->id_subsidios_ordens_cm,
                        'docum_subsidio' => $subsidio->docum_subsidio,
                        'medida_adotada' => $subsidio->medida_adotada,
                        'usuario' => $nomeUsuario,
                        'data' => $dataSubsidio,
                    ],
                ]);
            }

            return redirect()->route('alto-nivel.ordens-cm')
                ->with('success', "Subsídio registrado com sucesso para a Ordem nº {$ordem->nr_ordem_cm}!");

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }

            return redirect()->route('alto-nivel.ordens-cm')
                ->with('error', 'Erro ao registrar subsídio: '.$e->getMessage());
        }
    }

    /**
     * Retorna subsídios em JSON
     */
    public function getSubsidios($id)
    {
        try {
            $ordem = OrdemCm::with(['subsidios.user'])->findOrFail($id);

            $subsidios = $ordem->subsidios ? $ordem->subsidios->map(function ($s) {
                return [
                    'id' => $s->id_subsidios_ordens_cm ?? $s->id,
                    'docum_subsidio' => $s->docum_subsidio ?? null,
                    'medida_adotada' => $s->medida_adotada ?? '-',
                    'usuario' => optional($s->user)->name ?? 'Usuário',
                    'data' => $s->created_at ? $s->created_at->format('d/m/Y H:i') : '-',
                ];
            }) : collect([]);

            return response()->json([
                'success' => true,
                'ordem' => [
                    'id_ordens_cm' => $ordem->id_ordens_cm,
                    'nr_ordem_cm' => $ordem->nr_ordem_cm,
                    'resumo_ordem' => $ordem->resumo_ordem,
                    'determinacao' => $ordem->determinacao,
                ],
                'subsidios' => $subsidios,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar subsídios: ' . $e->getMessage(),
                'subsidios' => []
            ], 500);
        }
    }

    /**
     * Retorna histórico em JSON
     */
    public function getHistorico($id)
    {
        try {
            $ordem = OrdemCm::with(['historicos.user'])->findOrFail($id);

            $historicos = $ordem->historicos ? $ordem->historicos->map(function ($h) {
                return [
                    'id' => $h->id_historico_ordens_cm ?? $h->id,
                    'tipo_acao' => $h->tipo_acao ?? 'Ação',
                    'usuario' => optional($h->user)->name ?? 'Sistema',
                    'data' => $h->created_at ? $h->created_at->format('d/m/Y H:i:s') : '-',
                    'dados_anteriores' => $h->dados_anteriores,
                    'dados_novos' => $h->dados_novos,
                ];
            }) : collect([]);

            return response()->json([
                'success' => true,
                'ordem' => [
                    'id_ordens_cm' => $ordem->id_ordens_cm,
                    'nr_ordem_cm' => $ordem->nr_ordem_cm,
                    'resumo_ordem' => $ordem->resumo_ordem,
                    'determinacao' => $ordem->determinacao,
                ],
                'historicos' => $historicos,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar histórico: ' . $e->getMessage(),
                'historicos' => []
            ], 500);
        }
    }
}