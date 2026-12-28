# Auditoria Pré-Deploy — procseletivos

**Data:** 28/12/2026  
**Responsável:** OpenCode  
**Status:** Não implementado — apenas levantamento de inconsistências

---

## Resumo Executivo

- **Testes:** suite completa passa (291 testes, 1.311 assertions).
- **Rotas:** `php spark routes` carrega, mas várias rotas apontam para controllers ou métodos inexistentes.
- **Deploy:** entry point legado `adm/` não existe no filesystem.
- **Services:** `relatoriosService` e três services de model estão quebrados por referenciar classes inexistentes.
- **Segurança:** arquivos de debug expostos em `public/` e várias views admin com saída sem `esc()`.

---

## 1. Inconsistências Críticas — Rotas e Controllers

### 1.1 Controllers administrativos completamente ausentes

**Local:** `app/Config/Routes.php` (linhas 95-97, 160-172, 217-221, 227-231, 244-255, 256-257).  
**Severidade:** Crítico.

As rotas abaixo apontam para controllers que **não existem** em `app/Controllers/Admin/`:

| Controller | Rotas afetadas (exemplos) |
|---|---|
| `Editais` | `adm/Editais`, `adm/Editais/encerrados`, `adm/Editais/formularioCadastro`, `adm/Editais/registrar`, `adm/Editais/obterEdital/...` |
| `Ferias` | `adm/Ferias`, `adm/Ferias/formularioCadastro/...`, `adm/Ferias/registrar` |
| `Instituicoes` | `adm/Instituicoes`, `adm/Instituicoes/formularioCadastro`, `adm/Instituicoes/deletar` |
| `Perguntas` | `adm/Perguntas`, `adm/Perguntas/formularioCadastro`, `adm/Perguntas/deletar` |
| `Respostas` | `adm/Respostas`, `adm/Respostas/gerarResposta/...`, `adm/Respostas/registrarResposta` |
| `Seguros` | `adm/Seguros`, `adm/Seguros/formularioCadastro`, `adm/Seguros/deletar` |
| `Migrador` | `adm/Migrador/migrar`, `adm/Migrador/adequarContratos` |

> Nota: existem services e models para Editais, mas **não há controller** para expor as rotas.

### 1.2 Métodos inexistentes em controllers existentes

**Local:** `app/Config/Routes.php`.  
**Severidade:** Crítico/Alto.

| Rota | Handler faltante |
|---|---|
| `ProcessosSeletivos/autenticarEdital/...` | `App\Controllers\Publica\ProcessosSeletivos::autenticarEdital` |
| `adm/Candidatos/formularioCadastro` | `App\Controllers\Admin\Candidatos::formularioCadastro` |
| `adm/Candidatos/formularioAlteracao/...` | `App\Controllers\Admin\Candidatos::formularioAlteracao` |
| `adm/Candidatos/atualizarInteresse/...` | `App\Controllers\Admin\Candidatos::atualizarInteresse` |
| `adm/Candidatos/registrar` | `App\Controllers\Admin\Candidatos::registrar` |
| `adm/Candidatos/deletar` | `App\Controllers\Admin\Candidatos::deletar` |
| `adm/Vagas/getSetoresByCargo` | `App\Controllers\Admin\Vagas::getSetoresByCargo` — existe apenas `getSetoresByCurso` |
| `adm/Contratos/contratar` | `App\Controllers\Admin\Contratos::contratar` |
| `adm/Relatorios` | `App\Controllers\Admin\Relatorios::index` |

### 1.3 Service inexistente quebrando funcionalidade

**Local:** `app/Config/Services.php` linha 886.  
**Severidade:** Crítico.

`relatoriosService` chama `service('candidatosModel')`, mas **não existe service `candidatosModel`** registrado. Isso faz com que as rotas `adm/Relatorios/relatorioCandidatosPorCurso` e `...PorAbrangencia` quebrem em runtime.

### 1.4 Models inexistentes em services

**Local:** `app/Config/Services.php` linhas 612, 729, 850.  
**Severidade:** Alto.

- `vagasModel` retorna `App\Models\Admin\VagasModel` — arquivo não existe.
- `dadosAditivosModel` retorna `App\Models\Admin\DadosAditivosModel` — arquivo não existe.
- `academicosModel` retorna `App\Models\Admin\AcademicosModel` — o model existe, mas em `App\Models\Common\AcademicosModel`, não em `Admin`.

---

## 2. Inconsistências de Deploy e Infraestrutura

### 2.1 Entry point legado `adm/` não existe

**Local:** raiz do projeto.  
**Severidade:** Alto.

Conforme `AGENTS.md`, a pasta `adm/` deveria permanecer como entry point de deploy (`adm/public/index.php` apontando para a aplicação unificada). Ela **não existe no filesystem**, impedindo o deploy do painel administrativo em `http://localhost/servicos/procseletivos/adm`.

### 2.2 Arquivos de debug expostos em `public/`

**Local:** `public/tmp_check_convocacao.php`, `public/debug_request.log`, `public/index.php.bak`.  
**Severidade:** Alto.

- `tmp_check_convocacao.php`: script de diagnóstico acessível publicamente, executa `SHOW TABLES` e `SELECT COUNT(*)`.
- `debug_request.log`: log de requisições exposto (≈297 KB).
- `index.php.bak`: backup do front controller no document root.

> `*.bak` está no `.gitignore`, mas o arquivo está presente no working tree.

---

## 3. Inconsistências de Segurança

### 3.1 Saídas sem `esc()` em views administrativas

**Local:** várias views em `app/Views/Admin/pages/`.  
**Severidade:** Médio/Alto.

Diversas views imprimem propriedades de objetos do banco sem escapar com `esc()`, criando risco de XSS. Exemplos encontrados:

- `Aperfeicoamentos_view.php:92` — `echo $item->pk_id_curso . '|' . $item->ds_nome_curso`
- `Cargos_view.php:77` — `echo $valueCargos->pk_id_cargo . '|' . $valueCargos->ds_nome_cargo`
- `Contratados_view.php:109-126` — `echo $valueContratado["pk_id_contrato"]`, etc.
- `Contratos_view.php:77, 82, 87, 97` — `echo $c->ds_situacao`, `echo $c->pk_id_contrato`
- `Expirando_view.php:74-97` — `echo $valueExpirando->ds_nome`, etc.
- `Ferias_view.php:70-104` — `echo $valueFerias->ds_nome`, etc.
- `VisualizarManifesto_view.php` e `VisualizarHistorico_view.php` — campos de texto de manifestação/respostas exibidos sem `esc()`.

### 3.2 Rotas de manifestações apontam para controllers removidos

**Local:** `app/Views/Admin/pages/VisualizarManifesto_view.php` e `VisualizarHistorico_view.php`.  
**Severidade:** Alto.

As views de manifestação fazem POST para `Manifestacoes/registrarResposta` e links para `Respostas/alterarResposta`, `Tramites/gerarTramite`, etc. Esses controllers não existem, deixando a funcionalidade de Ouvidoria quebrada.

---

## 4. Inconsistências Arquiteturais / Namespaces

### 4.1 Services e repositories públicos fora do namespace `Publica`/`Publico`

**Local:** `app/Services/*.php` e `app/Repositories/*.php`.  
**Severidade:** Médio.

`AGENTS.md` define que services públicos devem estar em `App\Services\Publica` e repositories em `App\Repositories\Publico`. Na prática:

- Models públicos estão corretamente em `App\Models\Publica` (25 arquivos).
- Controllers públicos estão corretamente em `App\Controllers\Publica` (8 arquivos).
- **Services públicos** estão misturados na raiz de `App\Services` (`CandidatoService`, `ClassificatorioService`, `HomeService`, etc.).
- **Repositories públicos** estão na raiz de `App\Repositories` (`ProtocoloRepository`, `RecursoRepository`, `TransparenciaRepository`, etc.) em vez de `App\Repositories\Publico`.

Isso não quebra a aplicação (autoload funciona), mas diverge da documentação de arquitetura e dificulta manutenção.

### 4.2 Inconsistência de nomenclatura de services admin

**Local:** `app/Config/Services.php`.  
**Severidade:** Baixo.

Parte dos services admin possui prefixo `admin` para evitar colisão (`adminCandidatoRepository`, `adminExperienciaService`, etc.), mas outros não (`candidatosService`, `cursosModel`, `cargosModel`). A convenção não é uniforme.

---

## 5. Inconsistências de Dados / Soft Delete

### 5.1 Queries legadas em `ContratosModel` sem soft delete e tabela divergente

**Local:** `app/Models/Common/ContratosModel.php`.  
**Severidade:** Alto.

- O model define `$table = 'tb_contratos'` e `$deletedField = 'dt_deletado'`.
- Métodos deprecated (`getContratosPorId`, `getContratosPorEditalCurso`, `getContratosPorCandidatoCurso`) fazem joins diretamente em `tb_dados_contratos` e **não filtram `dt_deletado`**.
- Os métodos `getDadosContrato`/`consultarGrid` não filtram explicitamente `dt_deletado`, mas como usam `findAll()` do Model do CI4 com soft delete ativado, o CI4 adiciona o filtro automaticamente. Já os métodos com `$this->db->table(...)` não.

### 5.2 `SecretariasModel` usa campo de deleted divergente

**Severidade:** Médio.

`SecretariasModel` usa `ds_deletado` como `deletedField`, enquanto todo o restante do sistema usa `dt_deletado`. Queries manuais em repositories/services podem não tratar esse campo corretamente.

---

## 6. Inconsistências de Rotas e Configuração

### 6.1 Rotas duplicadas na área pública

**Local:** `app/Config/Routes.php` linhas 31-36.  
**Severidade:** Baixo.

`loginGovBr` e `Home/acessarGovBr` estão declarados duas vezes no mesmo contexto.

### 6.2 Rota raiz duplicada por contexto

**Severidade:** Baixo (intencional, mas detectado).

A rota `/` é declarada no escopo público e novamente dentro do grupo `adm` (`$routes->get('/', 'Home::index')`). Não gera erro, mas vale revisão de intenção.

### 6.3 Rotas do grupo `adm` sem barra inicial

**Severidade:** — (OK).

Verificado: todas as rotas dentro do grupo `adm` usam caminho relativo, conforme a convenção do `AGENTS.md`.

---

## 7. Inconsistências de Frontend / Views

### 7.1 Views órfãs de funcionalidades removidas

**Local:** `app/Views/Admin/pages/`.  
**Severidade:** Médio.

Existem views que não são referenciadas por controllers existentes e/ou apontam para funcionalidades antigas:

- `VisualizarManifesto_view.php`
- `VisualizarHistorico_view.php`
- `SucessoTramite_view.php`
- `Contratados_view.php` (referencia `Ferias`, `Contratos/formAlterarContrato`, etc.)
- `Expirando_view.php`

### 7.2 JavaScript de associação de cargo adotado corretamente

**Severidade:** — (OK).

As views `formCargosExperiencia_view.php`, `formCargosEscolaridade_view.php`, `formCargosCursos_view.php` e `formCargosCriterios_view.php` carregam `cargoAssociacaoCrud.js` e não possuem inicialização inline de DataTable. Não há duplicação nesse grupo.

---

## 8. Testes

### 8.1 Cobertura não alcança as inconsistências encontradas

**Severidade:** Médio.

A suite passa (OK), mas não há testes para:

- Rotas dos controllers ausentes (`Editais`, `Ferias`, `Instituicoes`, `Perguntas`, `Respostas`, `Seguros`, `Migrador`).
- Rotas com métodos inexistentes (`Candidatos::formularioCadastro`, `Contratos::contratar`, `Relatorios::index`, etc.).
- `RelatoriosService` e o service `candidatosModel` inexistente.

---

## Recomendações Prioritárias para o Deploy

1. **Corrigir ou desativar rotas quebradas** antes de publicar. Controllers faltantes ou métodos inexistentes vão gerar 500/404.
2. **Recriar o entry point `adm/public/index.php`** conforme `AGENTS.md` se o deploy do admin depender dele.
3. **Remover arquivos de debug** de `public/` (`tmp_check_convocacao.php`, `debug_request.log`, `index.php.bak`).
4. **Revisar `relatoriosService`** — adicionar service `candidatosModel` ou apontar para o model correto.
5. **Revisar services com models inexistentes**: `vagasModel`, `dadosAditivosModel`, `academicosModel`.
6. **Aplicar `esc()` nas saídas dinâmicas das views admin**, principalmente em tabelas e botões com `data-id`.
7. **Revisar queries manuais** em `ContratosModel` para garantir filtro de `dt_deletado` e unificação entre `tb_contratos` e `tb_dados_contratos`.
8. **Adicionar testes de integração** que acessem as rotas críticas do admin para evitar regressões.

---

*Gerado automaticamente pela auditoria pré-deploy do OpenCode.*
