# Auditoria Pré-Deploy — procseletivos (GLM-5.3)

**Data:** 28/12/2026
**Engine responsável:** GLM-5.3 (ollama/glm-5.3-flash:cloud via OpenCode)
**Status:** Levantamento apenas — nenhuma correção implementada
**Alcance:** análise estática de rotas, controllers, services, models, helpers, views, seeds, migrations, filtros, testes e artefatos de deploy

---

## Resumo Executivo

| Verificação | Resultado |
|---|---|
| Suite de testes | `OK (291 tests, 1311 assertions)` |
| `php spark routes` | Carrega (243 rotas com handler) |
| Rotas válidas | 195 rotas resolvem para classes/métodos existentes |
| **Inconsistências de rota** | **48 itens quebrados** |
| Migrations | 4 arquivos, sem conflito de nome de classe |
| Seeds | 1 arquivo (`ServicosSeed.php`) |
| Entry point `adm/` | **Ausente no filesystem** |
| Arquivos de debug em `public/` | 3 encontrados |

---

## 1. Rotas Críticas — Controllers Ausentes (Crítico)

Sete controllers registrados em `app/Config/Routes.php` **não existem** em `app/Controllers/Admin/`:

- [x] Registrado em Routes
- [ ] Arquivo `app/Controllers/Admin/Editais.php` — rotas `adm/Editais`, `adm/Editais/encerrados`, `adm/Editais/registrar`, `adm/Editais/obterEdital/(:any)`, etc.
- [ ] Arquivo `app/Controllers/Admin/Ferias.php` — rotas `adm/Ferias`, `adm/Ferias/registrar`, `adm/Ferias/deletar`
- [ ] Arquivo `app/Controllers/Admin/Instituicoes.php` — rotas `adm/Instituicoes`, `adm/Instituicoes/registrar`
- [ ] Arquivo `app/Controllers/Admin/Perguntas.php` — rotas `adm/Perguntas`, `adm/Perguntas/registrar`
- [ ] Arquivo `app/Controllers/Admin/Respostas.php` — rotas `adm/Respostas`, `adm/Respostas/gerarResposta/(:num)`, `adm/Respostas/registrarResposta`
- [ ] Arquivo `app/Controllers/Admin/Seguros.php` — rotas `adm/Seguros`, `adm/Seguros/registrar`
- [ ] Arquivo `app/Controllers/Admin/Migrador.php` — rotas `adm/Migrador/migrar` e `adm/Migrador/adequarContratos` (protegidas por `adminauth:superadmin`)

Nota: existem `Services/Admin/Editais/*` e `Models/Admin/EditaisModel.php`, mas nenhum controller expositor.

## 2. Rotas Críticas — Métodos Inexistentes em Controllers Existentes (Crítico/Alto)

| # | Rota declarada | Handler chamado | Situação encontrada |
|---|---|---|---|
| 1 | `GET /ProcessosSeletivos/autenticarEdital/(:any)` | `App\Controllers\Publica\ProcessosSeletivos::autenticarEdital` | método não existe |
| 2 | `GET adm/Candidatos/formularioCadastro` | `Admin\Candidatos::formularioCadastro` | método não existe |
| 3 | `GET adm/Candidatos/formularioAlteracao/(:num)` | `Admin\Candidatos::formularioAlteracao` | método não existe |
| 4 | `GET adm/Candidatos/atualizarInteresse/(:num)/(:num)/(:num)` | `Admin\Candidatos::atualizarInteresse` | método não existe |
| 5 | `POST adm/Candidatos/registrar` | `Admin\Candidatos::registrar` | método não existe |
| 6 | `POST adm/Candidatos/deletar` | `Admin\Candidatos::deletar` | método não existe |
| 7 | `POST adm/Vagas/getSetoresByCargo` | `Admin\Vagas::getSetoresByCargo` | não existe — há apenas `getSetoresByCurso()` (Vagas.php:158) |
| 8 | `POST adm/Contratos/contratar/` | `Admin\Contratos::contratar` | não existe — há apenas `formContratar()` |
| 9 | `GET adm/Relatorios` | `Admin\Relatorios::index` | método não existe (só `formCandidatosPorCurso/Abrangencia`) |

## 3. Services Quebrados — Referências a Classes Inexistentes (Crítico/Alto)

**Local:** `app/Config/Services.php`

| Linha | Service declarado | Problema |
|---|---|---|
| 886 | `relatoriosService` | Chama `service('candidatosModel')` — service não registrado; quebra `adm/Relatorios/relatorioCandidatosPorCurso` e `...PorAbrangencia` em runtime |
| 612 | `vagasModel` | Tipo de retorno `\App\Models\Admin\VagasModel` — arquivo não existe |
| 729 | `dadosAditivosModel` | Tipo de retorno `\App\Models\Admin\DadosAditivosModel` — arquivo não existe |
| 850 | `academicosModel` | Tipo de retorno `\App\Models\Admin\AcademicosModel` — classe existe somente em `App\Models\Common\AcademicosModel` |

Verificação complementar: nenhum outro `service('...')` chamado está sem registro (apenas `curlrequest`, nativo do CI4 — OK).

## 4. Helpers — Registro Inconsistente em Autoload (Alto)

**Local:** `app/Config/Autoload.php` linhas 96-98.

- `classificatorios` está registrado no autoload, mas **`app/Helpers/classificatorios_helper.php` não existe em lugar nenhum do projeto** (nem helpers locais, nem vendor). Qualquer código que invoque funções desse helper vai fatalar; o registro morto gera overhead e risco.
- `MyHelper_helper.php` existe **duplicado** em `app/Helpers/MyHelper_helper.php` e `app/Helpers/Admin/MyHelper_helper.php`, com as mesmas funções (`sendMeAuth`, `sendMeProtocol`…). O `Admin/MyHelper` não é registrado nem chamado → código morto/duplicado.
- Os demais (`auth`, `edital`, `Admin/admin_permissao`, `form`, `url`) resolvem corretamente.

## 5. Referências no Frontend para Rotas/Funcionalidades Inexistentes (Alto)

Verificação cruzada `base_url_adm()` em views × rotas registradas — alvos sem controller/rota real:

- `Manifestacoes/gerenciarManifestos`, `Manifestacoes/registrarResposta`, `Manifestacoes/encerrarManifesto` — **sem rota e sem controller** (`SucessoTramite_view`, `VisualizarHistorico_view`, `VisualizarManifesto_view`)
- `Tramites/imprimirFormularioEncaminhamento`, `Tramites/alterarTramite`, `Tramites/gerarTramite` — **sem rota e sem controller** (`SucessoTramite_view`, `VisualizarManifesto_view`)
- `Respostas/alterarResposta`, `Respostas/gerarResposta` — rota registrada, porém **controller ausente**
- `Ferias/*`, `Instituicoes/*`, `Perguntas/*`, `Seguros/*`, `Editais/*` — rotas registradas, porém **controllers ausentes**

Impacto: funcionalidade de Ouvidoria/Trâmite e formulários relacionados vão gerar 404/500 em produção.

## 6. Deploy e Infraestrutura (Alto)

- `adm/` não existe. Conforme `AGENTS.md` deveria ser o entry point legado de deploy (`adm/public/index.php` → aplicação unificada, `adm/app/Config/Paths.php`). Painel em `http://localhost/servicos/procseletivos/adm` não subirá.
- Arquivos expostos no document root:
  - `public/tmp_check_convocacao.php` — script de diagnóstico com `SHOW TABLES`/`SELECT COUNT(*)` acessível via HTTP
  - `public/debug_request.log` — ≈297 KB de log de requisições servido publicamente
  - `public/index.php.bak` — backup do front controller (presente em disco, apesar de `*.bak` estar no `.gitignore`)
- Rota de diagnóstico registrada: `GET adm/tempcheck` → `App\Controllers\Admin\TempCheck::index` (Routes.php:80; protegida por `adminauth`, mas é resto de debug que não deve ir para produção)

## 7. Segurança — XSS Potencial em Views Admin (Médio/Alto)

Saídas dinâmicas de banco sem `esc()` em `app/Views/Admin/pages/` (amostra confirmada):

- `Aperfeicoamentos_view.php:92` — `data-id="<?= $item->pk_id_curso . '|' . $item->ds_nome_curso ?>"`
- `Cargos_view.php:77` — idem para cargos
- `Contratados_view.php:109-126` — `pk_id_contrato`, `fk_id_candidato`
- `Contratos_view.php:77-97` — `ds_situacao`, `pk_id_contrato`
- `Expirando_view.php:74-97` — `ds_nome`, `ds_email` e afins
- `Ferias_view.php:70-104`
- `VisualizarManifesto_view.php` / `VisualizarHistorico_view.php` — texto de manifestações/respostas (`ds_texto`, `ds_assunto`) ecoado sem escape

## 8. Soft Delete e Integridade de Dados (Alto/Médio)

- `app/Models/Common/ContratosModel.php` — declara soft delete (`tb_contratos` / `dt_deletado`), mas mantém métodos `@deprecated` (`getContratosPorId`, `getContratosPorEditalCurso`, `getContratosPorCandidatoCurso`) queryando via `$this->db->table('tb_dados_contratos ...')` **sem filtro `dt_deletado`** e apontando para tabela legada divergente do `$table` declarado.
- `SecretariasModel` usa `deletedField = 'ds_deletado'`, divergindo do padrão `dt_deletado` de todo o sistema.

## 9. Namespaces / Arquitetura (Médio/Baixo)

- Services públicos fora de `App\Services\Publica` (estão na raiz de `App\Services`): `CandidatoService`, `ClassificatorioService`, `HomeService`, `ProtocoloService`, `PdfService`, `GovBrService`, `ComprovanteService`, `CandidatoRecursoService`, entre outros (~20).
- Repositories públicos fora de `App\Repositories\Publico` (estão na raiz de `App\Repositories`): `ProtocoloRepository`, `RecursoRepository`, `TransparenciaRepository`, `ConvocacoesRepository` etc. (6 de 8).
- Controllers e Models públicos corretos em `Publica` — consistência parcial.
- Nomenclatura admin não uniforme: parte com prefixo `admin*` (`adminCandidatoRepository`, `adminExperienciaService`), parte sem (`candidatosService`, `cursosModel`).
- DTOs em `App\DTOs` sem split público/admin por domínio conforme AGENTS.md.

## 10. Rotas Públicas — Duplicidade (Baixo)

- `GET /loginGovBr` e `GET /Home/acessarGovBr` declarados **duas vezes** no mesmo escopo (Routes.php linhas 31-32 e 35-36).
- `GET /` no escopo público + `GET /` dentro do group `adm` — intencional, mas convém revisar para não confundir auditorias futuras.

## 11. Configuração Global de Filtros (Observação)

`app/Config/Filters.php` globals inclui `csrf` em **before** global — qualquer POST precisa de token; o endpoint `adm/seguranca/csrf` está nas exceções (OK por design). Nenhum problema encontrado, mas registre-se que APIs em `api/*` estão liberadas de CSRF.

## 12. Views Órfãs / Código Morto (Médio)

Views admin sem controller correspondente (módulo removido ou não migrado):

- `VisualizarManifesto_view.php`, `VisualizarHistorico_view.php`, `SucessoTramite_view.php` (Ouvidoria/Trâmite)
- `Contratados_view.php`, `Expirando_view.php`, `Ferias_view.php`, `Seguros_view.php`, `Instituicoes_view.php`, `Perguntas_view.php`, `Editais_view.php`, `formEditais_view.php`

JavaScript: `cargoAssociacaoCrud.js` adotado corretamente pelas 4 views de associação de cargo, sem DataTable duplicado inline (OK).

## 13. Testes — Lacunas de Cobertura (Médio)

Suite verde, porém sem testes para: rotas dos controllers ausentes; métodos inexistentes (`Candidatos::registrar/deletar`, `Contratos::contratar`, `Relatorios::index`, `Vagas::getSetoresByCargo`); `RelatoriosService` / service `candidatosModel`; helper `classificatorios`.

## 14. Estado do Git (Contexto)

Último commit: `134966f2 situacao candidato alterada`.
Trabalho **não commitado** em andamento (Recursos/Candidatos):

- `app/Controllers/Admin/Recursos.php`
- `app/Models/Admin/CandidatosModel.php`
- `app/Services/Admin/Candidatos/CandidatosService.php`
- `app/Services/Admin/Candidatos/RecursosService.php`
- `app/Views/Admin/pages/candidatos/RecursosDetalhes_view.php`
- `app/Views/Admin/pages/candidatos/RecursosHistorico_view.php`
- `build/logs/logfile.xml`, `.phpunit.result.cache` (artefatos)

---

# Recomendações Prioritárias

## Bloqueadores de Deploy

1. **Criar/remover rotas dos 7 controllers ausentes** (Editais, Ferias, Instituicoes, Perguntas, Respostas, Seguros, Migrador) — hoje produzem 500/404 garantidos.
2. **Implementar ou descomentar métodos** dos 9 handlers inexistentes (item 2).
3. **Corrigir `relatoriosService`** — registrar/instanciar `CandidatosModel` corretamente (Services.php:886).
4. **Recriar entry point `adm/public/index.php`** conforme AGENTS.md ou atualizar documentação para deploy somente pela raiz.
5. **Remover `public/tmp_check_convocacao.php`, `public/debug_request.log`, `public/index.php.bak`** do document root.
6. **Resolver helper `classificatorios`** — criar `app/Helpers/classificatorios_helper.php` ou remover do Autoload.
7. **Consolidar `AcademicosModel`** — apontar `academicosModel` para `App\Models\Common\AcademicosModel` e remover services de models inexistentes (`vagasModel`, `dadosAditivosModel`).

## Pós-Deploy Imediato

8. Adicionar `esc()` nas views listadas no item 7 (XSS).
9. Migrar métodos deprecated de `ContratosModel` (unificar `tb_contratos` × `tb_dados_contratos`, filtro `dt_deletado`).
10. Unificar campo de soft delete da `SecretariasModel` (`ds_deletado` → `dt_deletado`, com migration).
11. Limpar view `Manifestacoes/Tramites` órfãs ou restaurar módulo de Ouvidoria.
12. Remover duplicatas de rotas públicas e do `MyHelper_helper.php`.

## Backlog Estrutural

13. Normalizar namespaces públicos (`Services\Publica`, `Repositories\Publico`) conforme AGENTS.md.
14. Uniformizar prefixo `admin*` nos services compartilhados.
15. Complementar testes de integração de rotas críticas (smoke test por rota).

---

*Relatório gerado por análise estática automatizada (scripts de verificação de rotas, services, helpers e referências cruzadas views→rotas) + inspeção manual. Nenhuma alteração foi aplicada ao codebase.*

---

# IMPLEMENTAÇÃO EXECUTADA — 2026-12-28 (Fechamento Pré-Deploy)

## Status: CONCLUÍDA ✅ (com achados adicionais de decisão pendente abaixo)

Validação final: **293 testes, 1315 assertions OK** · **195 rotas, 0 inconsistências** (check_routes) · `php -l` OK em todos os arquivos alterados.

## Blocos 1–12: execução

| Item | Ação executada |
|------|----------------|
| 1 — 7 controllers ausentes | Rotas mortas REMOVIDAS de `app/Config/Routes.php`: GovBr duplicado (31-32/35-36), `adm/tempcheck`, `Editais/editaisAtivos`+`editaisTodos`, público `autenticarEdital`, blocos admin de Instituicoes/Editais, Candidatos (`formularioCadastro`, `registrar`, `atualizarInteresse`, `formularioAlteracao`, `deletar` — mantido `registrarSituacao`), `Vagas/getSetoresByCargo`, blocos Ferias/Seguros/Respostas/Perguntas/Migrador, `Contratos/contratar`. Rotas de impressão/manutenção de Contratos MANTIDAS (stubs 501 intencionais, sem callers que fatalariam). |
| 2 — 9 handlers inexistentes | `Relatorios::index()` implementado (redirect Dashboard + `use` para `RelatoriosFormService` que faltava); demais handlers eliminados junto com as rotas mortas. |
| 3 — relatoriosService | `candidatosModel` registrado (→ `App\Models\Admin\CandidatosModel`); `academicosModel` retarget para `App\Models\Common\AcademicosModel` (import do RelatoriosService corrigido); `vagasModel`/`dadosAditivosModel` removidos (zero callers). |
| 4 — entry point adm | `adm/public/index.php` restaurado do histórico (`f99882e~1`); ele requer `app/Config/Paths.php` da RAIZ (aplicação unificada) — `adm/app/` confirmado desnecessário e NÃO recriado (regra AGENTS 7). |
| 5 — debug artifacts | `public/tmp_check_convocacao.php`, `public/debug_request.log`, `public/index.php.bak`, `app/Controllers/Admin/TempCheck.php` e o registro `tempcheck` no Routes removidos. |
| 6 — helper classificatorios | Removido do `Autoload.php`; `app/Helpers/Admin/MyHelper_helper.php` (duplicado) deletado. |
| 7 — AcademicosModel/services | Feito no item 3. |
| 9 — ContratosModel deprecated | Verificação read-only: tabelas legadas NÃO existem no banco atual (`tb_dados_contratos`, `tb_dados_pessoais`, `tb_dados_academicos`, `tb_cursos`, `tb_editais`, `tb_editais_candidatos`, `tb_bairros`, `tb_verificador_contratos`). Nenhum fluxo vivo as usa. Removidos: `getContratosPorId`, `getContratosPorEditalCurso`, `getContratosPorCandidatoCurso` (model), `buscarDetalhadoPorId`/`buscarPorEditalCurso`/`buscarPorCandidatoCurso` (interface+impl Admin repo), classe órfã `ContratoDocumentoService` (zero instanciações). MÉTODOS VIVOS PRESERVADOS: `getDadosContrato`, `getDadoContrato`, `getContratosExpirando`, `getContratosAtivos`, `getContratosPorCandidato`, `getContratosPorProcesso` — todos 100% em `tb_contratos`/`consultarGrid()`. |
| 10 — SecretariasModel | Correção SEM migration: `useSoftDeletes = false` torna `$deletedField = 'ds_deletado'` INERTE; linha removida. Nenhuma query SQL referencia `ds_deletado` (grep em todo `app/`). Sem alteração de dados ou estrutura. |
| 11 — views órfãs | 12 views removidas (Editais, Contratados, Expirando, Ferias, Seguros, Instituicoes, Perguntas, VisualizarManifesto, VisualizarHistorico, SucessoTramite, 2× formEditais). Zero referências restantes (grep). |
| 12 — duplicatas | Feito nos itens 1 e 6. |
| 8/15 — esc + testes de rotas | `esc()` aplicado em `Aperfeicoamentos_view` (data-id), `Cargos_view` (data-id) e `Contratos_view` (3 hrefs + data-id); views XSS listadas no item 7 que eram órfãs foram deletadas (item 11). Novo `tests/Admin/RoutesConsistencyTest.php` (2 testes: arquivo + método de cada handler, via `spark routes` — protege contra regressão das 48 inconsistências). Testes que usavam `adm/tempcheck` migrados para `adm/seguranca/csrf` (rota real, sem filtro, sem DB). |

## Achados ADICIONAIS → RESOLVIDOS (remoção aprovada pelo usuário em 2026-12-28)

Verificação read-only do banco (`php spark db:table`, 47 tabelas) revelou que parte do código remanescente consultava o **schema antigo**, inexistente no banco atual. Confirmado por grep que **ninguém vivo** executava essas queries; com autorização do usuário, o dead-code foi removido:

- **Deletados (13 arquivos + 1 método):** `app/Repositories/{CandidatoRepository, ContratoRepository, ConvocadoRepository}.php` + `app/Repositories/Interfaces/{ICandidatoRepository, IContratoRepository, IConvocadoRepository}.php`; `app/Services/{DadosContratadoService, VerificarContratosService}.php` + `app/Services/Interfaces/{IDadosContratadoService, IVerificarContratosService}.php`; `app/Models/Publica/{EditaisModel, EditaisCandidatosModel, VerificadorModel}.php`; método `listarCadastradoId` de `app/Models/Publica/CandidatosModel.php` (classe mantida — `HomeService` a injeta e usa Query Builder próprio).
- **Services.php:** factories `dadosContratadoService`, `verificarContratosService`, `candidatoRepository`, `contratoRepository`, `convocadoRepository` removidas (todas com zero callers).

**Pendências verificadas e MANTIDAS (não mortas ou fora de decisão):**
- `HomeService` — VIVO (usado por `Controllers\Publica\Home`); usa `CandidatosModel` via Query Builder.
- `SetorService` (root, `Services.php`) + `Publica\SetoresModel` — sem callers hoje, mas apontam para tabela existente; manter até decisão de domínio.
- `App\Models\Admin\EditaisCandidatosModel` — tabela `tb_editais_candidatos` ausente, porém usado por `RelatoriosFormService` e `VinculoCandidatoService` (fluxos possivelmente vivos): **requer migração de query**, não remoção. Backlog.
- `Common\VerificadorModel` (`tb_verificador_contratos` ausente) — service `verificadorModel` (Services.php:745, Admin) sem callers confirmados: backlog para migração/remoção.
- `App\Services\Admin\Candidatos\RecursosConsultaService` → `getEdital()`/`findAll()` delegam a Admin `EditaisModel` — revisar fonte de dados do módulo de recursos.
- `App\Models\Admin\EditaisModel` — revisar o domínio admin de editais (sem rotas vivas após limpeza).

## Arquivos modificados/deletados

- Editados: `app/Config/{Routes,Services,Autoload}.php`, `app/Controllers/Admin/Relatorios.php`, `app/Models/Admin/SecretariasModel.php`, `app/Models/Common/ContratosModel.php`, `app/Repositories/Admin/{ContratoRepository.php, Interfaces/IContratoRepository.php}`, `app/Services/Admin/Relatorios/RelatoriosService.php`, `app/Views/Admin/pages/{Aperfeicoamentos,Cargos,Contratos}_view.php`, `tests/Admin/Integration/PermissaoRotasAdminTest.php`
- Criados: `tests/Admin/RoutesConsistencyTest.php`, `adm/public/index.php`
- Deletados: `app/Controllers/Admin/TempCheck.php`, `app/Services/Admin/Contratos/ContratoDocumentoService.php`, `app/Helpers/Admin/MyHelper_helper.php`, 12 views órfãs, 3 artefatos de debug em `public/`
