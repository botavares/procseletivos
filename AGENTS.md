# AGENTS.md — Processo Seletivo (procseletivos)

## Visão Geral

Este repositório abriga **uma única aplicação CodeIgniter 4 unificada** que serve tanto o site público quanto o painel administrativo. O código do admin foi migrado de `adm/app/` para a estrutura principal (`app/`) sob namespaces segmentados `Admin/`.

- **Site Público** (`/`) — Candidatos se inscrevem, consultam editais e acompanham processos seletivos.
- **Painel Administrativo** (`/adm`) — Gerência de editais, cargos, candidatos, classificações, convocações e contratos.

Após o **Sprint 8**, todo o código-fonte do admin reside em `app/` (Models, Controllers, Services, Views, Repositories, Enums, Exceptions, Traits). A pasta `adm/` permanece apenas como **entry point de deploy** (`adm/public/index.php` aponta para a aplicação unificada da raiz).

# Regras de Economia de Tokens — Projeto CodeIgniter 4

## Estrutura Padrão (Vá direto ao ponto, não explore o projeto)
- Rotas: `app/Config/Routes.php`
- Controllers: `app/Controllers/`
- Models: `app/Models/`
- Views: `app/Views/`
- Filtros / Middlewares: `app/Filters/`
- Migrations / Seeds: `app/Database/Migrations/` e `app/Database/Seeds/`
- Configurações e Ambiente: `app/Config/` e `.env` (nunca leia o `.env` sem permissão explícita)

## Leitura e Busca Cirúrgica
- **Nunca leia arquivos inteiros** se tiverem mais de 100 linhas; use `grep` para achar o método/rota e leia apenas o trecho com `offset` e `limit`.
- **Pastas estritamente proibidas:** nunca liste, busque ou leia arquivos dentro de `vendor/`, `writable/logs/`, `writable/cache/`, `writable/session/`, `writable/debugbar/`, `node_modules/` ou `.git/`.
- Ao investigar erros, leia apenas as últimas 30 linhas do arquivo de log mais recente em `writable/logs/` usando `offset` e `limit` (ou `Get-Content -Tail 30` no PowerShell).

## Comandos e Banco de Dados
- Use o CLI nativo do framework (`php spark`) com flags silenciosas ou saídas filtradas (ex: `php spark routes | Select-String "termo"` no PowerShell).
- Não rode `composer install` ou `composer update` sem solicitação explícita.

## Estilo de Código e Resposta
- Siga o padrão PSR-12 e as convenções nativas do CodeIgniter 4 (`Query Builder`, `Validation`, `Services`).
- Seja objetivo: mostre apenas os métodos alterados ou criados, sem reescrever arquivos inteiros no chat.

---

## Estrutura de Diretórios (pós-Sprint 8 — Unificada)

```
procseletivos/
├── app/                         # Aplicação Unificada (CI4)
│   ├── Common/                  # Código compartilhado entre público e admin
│   ├── Config/
│   │   ├── Routes.php           # Rotas públicas + rotas do admin (group 'adm')
│   │   ├── Services.php         # Services públicos + services do admin (prefixados)
│   │   └── Autoload.php         # Autoload unificado (inclui helpers do admin)
│   ├── Controllers/
│   │   ├── Publica/             # Controllers do site público
│   │   │   └── Home.php
│   │   └── Admin/               # Controllers do painel administrativo
│   │       ├── Login.php
│   │       └── Cadastros/
│   ├── Database/
│   │   ├── Migrations/          # Schema do banco (compartilhado)
│   │   └── Seeds/               # Dados iniciais e de teste
│   ├── Filters/                 # Middlewares e filtros CI4
│   ├── Helpers/
│   │   └── Admin/               # Helpers específicos do admin
│   ├── Models/
│   │   ├── Publico/             # Models do site público
│   │   └── Admin/               # Models do painel administrativo
│   ├── Repositories/
│   │   ├── Publico/             # Repositories do site público
│   │   └── Admin/               # Repositories do painel administrativo
│   ├── Services/
│   │   ├── Publica/             # Services do site público
│   │   └── Admin/               # Services do painel administrativo
│   │       └── Classificacao/   # Sub-namespace para domínios específicos
│   ├── Enums/
│   │   └── Admin/               # Enums do admin
│   ├── Exceptions/
│   │   └── Admin/               # Exceções de domínio do admin
│   ├── Traits/
│   │   └── Admin/               # Traits do admin
│   └── Views/
│       ├── Publica/             # Views do site público
│       └── Admin/               # Views do painel administrativo
│           ├── partialviews/    # Header, footer, sidebar, etc.
│           └── pages/           # Páginas do admin
├── system/                      # Framework CI4 (compartilhado)
├── vendor/                      # Dependências Composer (compartilhados)
├── public/                      # Document root do site público
│   └── admin/                   # Assets do admin (CSS, JS, imagens)
├── writable/                    # Cache, logs, uploads do site público
├── tests/                       # Testes unificados
│   ├── unit/                    # Testes do site público
│   └── Admin/                   # Testes do painel administrativo
│       ├── Repositories/
│       └── Services/
├── composer.json                # Dependências unificadas
├── phpunit.xml.dist             # Configuração unificada do PHPUnit
├── adm/                         # Entry point legado do admin (deploy)
│   ├── public/                  # Document root do admin (index.php → raiz)
│   ├── writable/                # Logs/uploads do admin (runtime)
│   └── app/Config/Paths.php     # Aponta $appDirectory para app/ da raiz
├── SPRINTS_PUBLICO_2.md         # Planejamento de sprints
├── AUDITORIA_PROCSEL_20261019.md # Auditoria arquitetural
└── AGENTS.md                    # Este arquivo
```

### 1. Namespaces Segmentados

Todo o código do admin foi migrado para sub-namespaces `Admin/` dentro de `app/`. O site público usa o namespace `Publica` para controllers e services, e `Publico` para models e repositories:

| Tipo | Namespace Público | Namespace Admin |
|------|-------------------|-----------------|
| Controllers | `App\Controllers\Publica` | `App\Controllers\Admin` |
| Models | `App\Models\Publico` | `App\Models\Admin` |
| Services | `App\Services\Publica` | `App\Services\Admin` |
| Repositories | `App\Repositories\Publico` | `App\Repositories\Admin` |
| Enums | — | `App\Enums\Admin` |
| Exceptions | — | `App\Exceptions\Admin` |
| Traits | — | `App\Traits\Admin` |

---

## Convenções Importantes

### 1. Namespaces Segmentados

Os namespaces seguem a estrutura real do projeto. O site público usa `Publica` para controllers e services, e `Publico` para models e repositories:

| Tipo | Namespace Público | Namespace Admin |
|------|-------------------|-----------------|
| Controllers | `App\Controllers\Publica` | `App\Controllers\Admin` |
| Models | `App\Models\Publico` | `App\Models\Admin` |
| Services | `App\Services\Publica` | `App\Services\Admin` |
| Repositories | `App\Repositories\Publico` | `App\Repositories\Admin` |
| Enums | — | `App\Enums\Admin` |
| Exceptions | — | `App\Exceptions\Admin` |
| Traits | — | `App\Traits\Admin` |

### 2. Rotas Unificadas

As rotas do admin estão integradas em `app/Config/Routes.php` dentro do grupo:

```php
$routes->group('adm', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('login', 'Login::index', ['as'=>'login']);
    // ... demais rotas sem barra inicial
});
```

**Atenção:** dentro do grupo, nunca use barra inicial nas rotas (ex: `login`, não `/login`), para evitar `adm//login`.

### 3. Services Unificados

O arquivo `app/Config/Services.php` contém os services de ambas as camadas. Oito métodos que colidiam foram renomeados com prefixo `admin` no admin (ex: `adminCriarInstanciaXxx`).

### 4. Dependências

Todas as dependências Composer são gerenciadas **apenas na raiz**:

- `composer update` → execute sempre na raiz (`procseletivos/`)
- `composer.json` da raiz já inclui dependências exclusivas do admin (`phpmailer/phpmailer`, `phpoffice/phpspreadsheet`)

### 5. Testes Unificados

**Localização dos testes:**
- Site público: `tests/unit/`
- Admin: `tests/Admin/` — Services (`tests/Admin/Services/`) e Repositories (`tests/Admin/Repositories/`)

**Comandos:**

```bash
# Testes unificados (raiz)
cd C:\laragon\www\servicos\procseletivos
php vendor\bin\phpunit

# Com cobertura de código (requer xdebug)
php vendor\bin\phpunit --coverage-text
```

**Suites criadas no Sprint 7 / migradas no Sprint 8:**
- `Tests\Admin\Services\Classificacao\OrdenacaoDinamicaServiceTest`
- `Tests\Admin\Services\Classificacao\PontuacaoCalculatorServiceTest`
- `Tests\Admin\Services\Classificacao\DesempateConfigDTOTest`
- `Tests\Admin\Repositories\CandidatoRepositoryTest`
- `Tests\Admin\Repositories\ClassificacaoRepositoryTest`
- `Tests\Admin\Repositories\ContratoRepositoryTest`

### 6. Padrões de Testes

- Crie testes para services, repositories e lógicas de negócio; evite testar controllers de forma acoplada.
- Nomeie testes como `{Classe}Test.php` e coloque-os no namespace `Tests\unit` (público) ou `Tests\Admin` (admin).
- Para rodar um teste específico:
  ```bash
  php vendor\bin\phpunit tests\Admin\Services\Classificacao\PontuacaoCalculatorServiceTest.php
  ```
- Use banco SQLite em memória para testes de integração quando possível.
- Prefira mocks de models e repositories para isolar a lógica do service.
- Sempre execute a suite completa antes de finalizar:
  ```bash
  php vendor\bin\phpunit
  ```

### 7. CLI (spark)

Agora há apenas um ponto de entrada `spark` na raiz. O `adm/` carrega a aplicação da raiz via `Paths.php`:

```bash
cd C:\laragon\www\servicos\procseletivos
php spark routes
php spark list
```

---

## Ambiente de Desenvolvimento

- **SO**: Windows (Laragon)
- **PHP**: 8.3+
- **Banco**: MySQL (via MySQLi)
- **Servidor local**: Apache via Laragon; vhost `servicos.test` (docroot `C:/laragon/www/servicos`, topologia idêntica à de produção). Público em `http://servicos.test/procseletivos/` e admin em `http://servicos.test/procseletivos/adm`; `app.baseURL` deve conter o subcaminho `/procseletivos/`

**Comandos úteis do ambiente:**

```bash
# Limpar cache do CodeIgniter 4
php spark cache:clear

# Rodar migrations (em SQLite para testes ou MySQL local)
php spark migrate

# Popular dados iniciais
php spark db:seed NomeDoSeed

# Verificar rotas registradas
php spark routes
```

**Cache e artefatos de runtime**: nunca commite o conteúdo de `writable/`, `adm/writable/` ou arquivos `.env`. Verifique `.gitignore` antes de adicionar novos arquivos ao repositório.

---

## Regras para Agentes de IA

1. **Evite over-engineering** — Prefira soluções simples que mantenham o sistema operacional.
2. **Sempre verifique paths** — O `adm/` é apenas entry point; todo código-fonte está em `app/`.
3. **Não duplique código** — Use `app/Common/` para compartilhar Models, Services ou Utils entre público e admin.
4. **Nunca rode `composer install/update` dentro de `adm/`** — Execute sempre na raiz.
5. **Mantenha backups** — Ao modificar configs críticas (`Paths.php`, `Constants.php`), preserve `.bak`.
6. **Teste ambas as camadas** — Uma mudança em `app/` pode afetar tanto o público quanto o admin.
7. **Não recrie `adm/app/`, `adm/system/` ou `adm/vendor/`** — Essas pastas foram consolidadas na raiz.
8. **Não commite arquivos sensíveis** — Nunca envie `.env`, logs, cache, sessões ou uploads. Verifique `git status` e `.gitignore` antes de cada commit.
9. **Mensagens de commit** — Seja objetivo e em português, refletindo a mudança realizada. Ex.: `fix: corrige dupla inicialização do DataTable em telas de associação de cargo`.

---

## Regras de Segurança

### 1. Saída HTML

- Sempre escape saídas dinâmicas nas views usando o helper `esc()`.
- Nunca concatene variáveis diretamente em HTML: `<?= esc($variavel) ?>`.
- Nunca confie em `$_GET`, `$_POST`, `$this->request->getVar()` sem validação.

### 2. CSRF

- Todo formulário deve incluir `<?= csrf_field() ?>`.
- Para requisições AJAX que alteram estado, inclua o token CSRF no cabeçalho ou corpo.
- O CI4 valida automaticamente quando `security.csrfProtection` está habilitado.

### 3. Validação

- Sempre valide entradas do usuário antes de persistir ou usar em queries.
- Prefira Validation classes para fluxos complexos; para campos simples, use `$this->validate()` no controller.
- Regras devem refletir os limites reais do banco (tamanho, tipo, obrigatoriedade).

### 4. IDs e permissões em URLs

- Nunca exponha IDs sensíveis de candidatos ou dados pessoais em URLs sem autorização prévia.
- Sempre verifique se o usuário logado tem permissão para acessar o recurso informado na URL.
- Em endpoints administrativos, valide se o registro pertence à secretaria/escopo do usuário.

### 5. Soft Deletes

- Models que suportam exclusão lógica devem usar:
  ```php
  protected $useSoftDeletes = true;
  protected $deletedField   = 'dt_deletado';
  ```
- Use `$model->delete($id)` para exclusão lógica.
- Nunca execute `DELETE` manual em SQL para tabelas com soft delete.
- Queries manuais (Query Builder ou SQL) devem filtrar explicitamente. Em models:
  ```php
  ->where("{$this->deletedField} IS NULL")
  ```
  Em repositories ou Query Builder direto:
  ```php
  ->where('dt_deletado IS NULL', null, false)
  ```

### 6. SQL Injection

- Sempre use Query Builder ou prepared statements.
- Nunca concatene strings de usuário diretamente em SQL.
- Métodos como `where()` do CI4 já escapam os valores automaticamente.

### 7. Logs e arquivos sensíveis

- Nunca faça commit de `.env`, logs, cache, sessões ou uploads.
- Verifique `.gitignore` antes de adicionar arquivos novos.
- Ao investigar erros em produção, leia apenas as últimas linhas dos logs e nunca exponha stack traces ao usuário final.

### 8. Uploads

- Valide tipo MIME e extensão de arquivos enviados.
- Armazene uploads fora de `public/` quando possível; use controller para servir com autorização.
- Limite tamanho e escaneie arquivos quando houver infraestrutura disponível.

### 9. Sessão e autenticação

- Use as bibliotecas nativas de autenticação do CI4 para novas funcionalidades.
- Regenere ID de sessão após login.
- Armazene apenas dados mínimos e não sensíveis na sessão.

---

## Convenções de Backend

### 1. Slim Controllers

- Controllers devem ser finos: receber requisição, chamar service/repository e retornar view/resposta.
- Evite lógica de negócio, regras complexas ou queries diretas no controller.
- Exemplo:
  ```php
  public function salvar(): RedirectResponse
  {
      $dados = $this->request->getPost();
      if (!$this->validate($this->model->getValidationRules())) {
          return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
      }

      $this->service->salvar($dados);
      return redirect()->to(base_url_adm('Cargos'))->with('success', 'Registro salvo.');
  }
  ```

### 2. Services

- Centralizam a lógica de negócio.
- Não acessam o banco diretamente; usam repositories ou models.
- Nomeie no padrão `{Dominio}Service.php` (ex.: `CandidatoService.php`).
- Para services específicos do domínio de classificação, agrupe em sub-namespaces: `App\Services\Admin\Classificacao`.

### 3. Repositories

- Responsáveis pelo acesso e consulta aos dados.
- Use repositories quando a query for complexa, reutilizada ou envolver múltiplas tabelas.
- Para operações simples de CRUD em um único model, o próprio model pode ser usado diretamente pelo service.
- Nomeie no padrão `{Entidade}Repository.php`.

### 4. Models

- Models representam a entidade e suas regras de validação.
- Use `$allowedFields`, `$validationRules` e callbacks (`beforeInsert`, `beforeUpdate`) quando necessário.
- Para regras que envolvam múltiplos campos ou lógica de negócio, mova para o service.
- Mantenha models enxutos; evite métodos longos com queries acumuladas.

### 5. Enums, Exceptions e Traits

- **Enums** (`app/Enums/Admin/`): use para estados, situações e tipos fixos (ex.: `SituacaoCandidatosEnum`).
- **Exceptions** (`app/Exceptions/Admin/`): crie exceções de domínio para erros de negócio esperados.
- **Traits** (`app/Traits/Admin/`): use para comportamento reutilizável entre models ou controllers.

### 6. Helpers

- Helpers compartilhados entre público e admin ficam em `app/Common/` ou `app/Helpers/`.
- Helpers específicos do admin ficam em `app/Helpers/Admin/`.
- Evite funções globais genéricas; prefira funções com nome descritivo e prefixado quando necessário.

### 7. Migrations e Seeds

- Crie migrations para toda alteração de schema.
- Seeds devem ser usadas para dados iniciais ou de teste.
- Teste migrations em SQLite antes de commitar, quando o projeto já tiver cobertura de testes.

### 8. Retorno de respostas

- Views: use `$this->loadView('caminho/relativo', $dados)` se houver helper padrão, ou `$this->load->view()` conforme convenção do projeto.
- Redirecionamentos: sempre use `base_url_adm()` para rotas administrativas.
- Flash data: prefira `with('success', ...)` e `with('error', ...)` para mensagens ao usuário.

### 9. Tratamento de erros

- Em produção, exiba mensagens genéricas ao usuário e registre detalhes em `writable/logs/`.
- Em desenvolvimento, o debugbar pode permanecer habilitada apenas localmente.
- Nunca exponha queries, paths ou credenciais em mensagens de erro ao usuário final.

### 10. Exemplo prático: Controller → Service → Repository

Controller delegando ao service:
```php
public function index(int $id): string
{
    $dados = $this->service->listarPorCargo($id);
    return $this->loadView('Admin/pages/cadastros/formCargosExperiencia_view', $dados);
}
```

Service aplicando regras e usando repository/model:
```php
public function listarPorCargo(int $cargoId): array
{
    if ($cargoId <= 0) {
        throw new \App\Exceptions\Admin\ValidacaoException('Cargo inválido.');
    }

    return [
        'cargo'              => $this->cargoRepository->buscarPorId($cargoId),
        'experienciasDoCargo' => $this->repository->buscarPorCargo($cargoId),
    ];
}
```

Repository com Query Builder:
```php
public function buscarPorCargo(int $cargoId): array
{
    return $this->db
        ->table('cargos_experiencias ce')
        ->select('ce.*, e.ds_nome_experiencia')
        ->join('experiencias e', 'e.pk_id_experiencia = ce.fk_id_experiencia')
        ->where('ce.fk_id_cargo', $cargoId)
        ->where('ce.dt_deletado IS NULL', null, false)
        ->findAll();
}
```

---

## Padrão Frontend da Área Pública: Design System gov.br

A área pública do site deve seguir o **Design System gov.br (Padrão Digital de Governo)**, versão **3.7.0**, por exigência de auditoria federal. A adoção do padrão é obrigatória para órgãos e entidades do Governo Federal e deve ser verificada por agentes do governo durante auditoria do código enviado.

### Componentes estruturais esperados

Embora o Design System não defina uma lista fechada de componentes obrigatórios para qualquer tela, os seguintes componentes costumam ser exigidos ou são indispensáveis na estrutura das interfaces:

- **Header**: cabeçalho com identidade gov.br e ações globais.
- **Menu**: navegação principal do site.
- **Footer**: rodapé com informações institucionais e legais.
- **Sign-in**: quando o serviço exige login com conta gov.br.
- **CookieBar**: gestão de cookies e conformidade com privacidade, quando aplicável.
- **Skip Link**: navegação por teclado/leitores de tela.
- **Message**: avisos, erros e confirmações ao usuário.

Demais elementos da biblioteca (Button, Input, Select, Table, Card, Breadcrumb etc.) são utilizados conforme a necessidade funcional de cada tela, sempre respeitando os padrões visuais e de acessibilidade do sistema.

### Referência e roteiro

- Guia de início de projeto com o Design System: `https://govbr-ds.gitlab.io/tools/govbr-ds-wiki/desenvolvimento/guias/roteiro/`

---

## Padrão Frontend: Componente Reutilizável por Data-Attributes

Quando **duas ou mais views de admin** implementam o mesmo fluxo de CRUD de associação (cargo × item), prefira extrair o JS genérico para `public/admin/js/` e parametrizar cada view via `data-*` attributes, em vez de duplicar scripts inline.

### Conceitos aplicados

- **JavaScript não-intrusivo** — comportamento no arquivo JS, HTML apenas declara *o quê* precisa.
- **Configuração declarativa via `data-*`** — a view informa seletores e URLs; o JS genérico interpreta e executa.
- **Componente reutilizável** — uma única implementação atende várias telas que respeitem o mesmo contrato.
- **Progressive enhancement** — a página funciona sem JS; com JS, ganha DataTable, modal e AJAX.

### Exemplo existente

O arquivo `public/admin/js/cargoAssociacaoCrud.js` centraliza o CRUD das seguintes telas:

- `app/Views/Admin/pages/cadastros/formCargosEscolaridade_view.php`
- `app/Views/Admin/pages/cadastros/formCargosExperiencia_view.php`
- `app/Views/Admin/pages/cadastros/formCargosCriterios_view.php`
- `app/Views/Admin/pages/cadastros/formCargosCursos_view.php`

Cada view carrega o script e declara no `<form>` os atributos esperados:

```php
<form id="formExperienciasCargo"
      method="POST"
      action="<?= base_url_adm('CargosExperiencias/registrarAssociacaoCargoExperiencia') ?>"
      data-iniciar="associacao-cargo"
      data-table="#tabela-experiencias-cargo"
      data-btn-alterar=".btn-alterar-experiencia"
      data-btn-retirar=".btn-retirar-experiencia"
      data-campo-pk="#pk_id_cargos_experiencia"
      data-campo-item="#fk_id_experiencia"
      data-campo-min="#ds_pontuacao_minima"
      data-campo-max="#ds_pontuacao_maxima"
      data-campo-tipo="input[name='ds_tipo_campo']"
      data-modal-retirar="#modalRetirarExperiencia"
      data-modal-nome="#retirar_nome_experiencia"
      data-url-buscar="<?= base_url_adm('CargosExperiencias/buscarAssociacao') ?>"
      data-nome-entidade="experiência"
      data-valor-input="INPUT"
      data-valor-check="SELECT">
```

A view também deve carregar o script no final da página:

```php
<script src="<?= base_url('admin/js/cargoAssociacaoCrud.js') ?>"></script>
```

O script genérico faz:

1. Inicializa o DataTable na tabela `data-table`.
2. Preenche o modal de retirada ao clicar em `data-btn-retirar`.
3. Busca via AJAX e popula o formulário ao clicar em `data-btn-alterar`.
4. Limpa o formulário ao clicar em `data-btn-limpar`.

### Regras de adoção

1. **Critério de uso**: aplique quando **duas ou mais views** compartilharem um fluxo de CRUD de associação com estrutura semelhante (ex.: cargo × escolaridade, cargo × experiência).
2. **Nome do arquivo**: `public/admin/js/{ControllerOuDominio}AssociacaoCrud.js`.
   - Exemplo: `cargoAssociacaoCrud.js`.
3. **Não duplique inicialização**: remova a chamada `.DataTable()` inline das views; deixe o componente genérico como único responsável.
4. **Manter responsabilidades separadas**: a view continua com scripts inline **apenas** para comportamentos específicos que o componente genérico não cubra.
5. **Evite over-engineering**: se houver apenas uma view com esse fluxo, não crie componente genérico — mantenha o script inline simples.

---

## Stack Tecnológica

- **Framework**: CodeIgniter 4.3.1
- **PHP**: 8.3+
- **Banco**: MySQL (via MySQLi)
- **Frontend**: Bootstrap 4, AdminLTE, jQuery, Select2, Font Awesome 5
- **PDF**: Dompdf, mikehaertl/phpwkhtmltopdf
- **Excel**: PhpSpreadsheet 5.7
- **QRCode**: chillerlan/php-qrcode
- **E-mail**: PHPMailer 6.9

---

## Histórico de Sprints Relevantes

| Sprint | Data | Entrega |
|--------|------|---------|
| Sprint 0 | Concluído | Hotfixes de segurança (backdoor, SQL injection) |
| Sprint 1 | Concluído | Namespace compartilhado `App\Common\`, DI no admin |
| Sprint 2 | Concluído | Services de Exportação (Excel/PDF/QrCode) |
| Sprint 3 | Concluído | Repository Pattern no admin |
| Sprint 4 | Concluído | Slim Controllers (refatoração de gordura) |
| Sprint 5 | Concluído | Enums, Exceções de domínio, namespaces PSR-4 |
| Sprint 6 | Concluído | Consolidação de `system/` e `vendor/` (Estratégia B) |
| Sprint 7 | Concluído | Testes unitários para 6 Services/Repositories + cobertura configurada |
| **Sprint 8** | **Concluído** | **Unificação total da estrutura: código do admin migrado para `app/` sob namespaces `Admin/`** |

---

*Atualizado em: 2026-12-03*