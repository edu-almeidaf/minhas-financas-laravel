# Minhas Finanças

Aplicação web de gerenciamento de finanças pessoais construída com Laravel 12. Permite registrar receitas e despesas, categorizar transações, anexar comprovantes e acompanhar o saldo em tempo real através de um dashboard analítico.

## Stack

| Camada | Tecnologia |
|---|---|
| Backend | PHP 8.4 + Laravel 12 |
| Banco de dados | SQLite (padrão) |
| Frontend | Blade + Tailwind CSS v4 |
| Bundler | Vite 7 |
| Testes | PHPUnit 11 |
| Code style | Laravel Pint |

## Funcionalidades

- **Autenticação** — registro, login e logout com sessão via banco de dados
- **Dashboard** — saldo geral acumulado, receitas e despesas filtradas pelo mês corrente
- **Transações** — CRUD completo com paginação (15 por página)
- **Categorias** — 12 categorias pré-definidas (receitas e despesas), vinculadas por tipo
- **Filtro dinâmico** — select de categorias filtra automaticamente conforme o tipo selecionado (Entrada / Saída)
- **Comprovantes** — upload de arquivos (JPG, PNG, PDF, máx. 2 MB); exclusão automática do disco ao deletar a transação
- **Autorização** — política de acesso garante que cada usuário só edita e exclui suas próprias transações
- **Formatação monetária** — máscara de input em Real Brasileiro (R$ 1.234,56) com conversão automática antes do envio

## Arquitetura

```
app/
├── Enums/
│   └── CategoryType.php          # Backed Enum: Income | Expense
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php    # Login, registro e logout
│   │   ├── DashboardController.php  # Invokable — agrega saldos via Eloquent
│   │   └── TransactionController.php  # Resource controller (exceto show)
│   └── Requests/
│       └── StoreTransactionRequest.php  # Validação e labels em PT-BR
├── Models/
│   ├── Category.php              # hasMany(Transaction)
│   ├── Transaction.php           # belongsTo(User), belongsTo(Category)
│   └── User.php                  # hasMany(Transaction)
├── Observers/
│   └── TransactionObserver.php   # Limpa arquivo do disco ao deletar
├── Policies/
│   └── TransactionPolicy.php     # Garante ownership em update/delete
└── Providers/
    └── AppServiceProvider.php
```

### Decisões de design

**Backed Enum para tipos** — `CategoryType::Income` e `CategoryType::Expense` são usados em validações (`Rule::enum`), queries Eloquent e cast automático nos modelos. Evita strings espalhadas pelo código.

**Form Request centralizado** — `StoreTransactionRequest` serve tanto para `store` quanto para `update`. O método `attributes()` fornece os rótulos em português usados nas mensagens de erro.

**Observer via atributo PHP 8** — `#[ObservedBy(TransactionObserver::class)]` declarado diretamente no modelo elimina registro manual no `AppServiceProvider`.

**DashboardController invokable** — controller de propósito único, sem necessidade de nomear métodos. Calcula saldos via três queries Eloquent separadas: receitas do mês, despesas do mês e saldo total histórico.

**Autorização explícita** — `$this->authorize()` chamado manualmente em `edit`, `update` e `destroy`. A policy compara `$transaction->user_id === $user->id` sem dependência de roles.

## Banco de dados

### Diagrama de entidades

```
users
├── id
├── name
├── email (unique)
├── password
└── timestamps

categories
├── id
├── name
├── type  (income | expense)
└── timestamps

transactions
├── id
├── user_id        → users.id (cascade delete)
├── category_id    → categories.id (cascade delete)
├── description
├── amount         (decimal 10,2)
├── date           (date)
├── type           (income | expense)
├── file           (nullable — hash do arquivo)
└── timestamps
```

### Relacionamentos

- `User` → `hasMany(Transaction)`
- `Category` → `hasMany(Transaction)`
- `Transaction` → `belongsTo(User)`, `belongsTo(Category)`

### Categorias padrão

| Receitas | Despesas |
|---|---|
| Salário | Alimentação |
| Freelance | Transporte |
| Investimentos | Moradia |
| Outras receitas | Saúde |
| | Educação |
| | Lazer |
| | Vestuário |
| | Outras despesas |

## Rotas

```
GET  /                                    → Página inicial (pública)
GET  /login                               → Formulário de login
POST /login                               → Autenticar
GET  /register                            → Formulário de cadastro
POST /register                            → Registrar usuário
POST /logout                              → Encerrar sessão

# Grupo /app (middleware: auth)
GET  /app/dashboard                       → Dashboard
GET  /app/transactions                    → Listagem de transações
GET  /app/transactions/create             → Formulário de criação
POST /app/transactions                    → Salvar transação
GET  /app/transactions/{transaction}/edit → Formulário de edição
PUT  /app/transactions/{transaction}      → Atualizar transação
DEL  /app/transactions/{transaction}      → Excluir transação
```

## Módulos da disciplina aplicados


- **Aula 04 — Roteamento, Controllers e o Ciclo de Vida da Requisição**
  Rotas organizadas em grupos com prefixo e middleware (`Route::prefix('app')->middleware('auth')`). Uso de `Route::resource` para gerar as 6 rotas do CRUD com uma única linha. Aplicação de Route Model Binding (`Transaction $transaction`) para resolução automática de modelos. `DashboardController` implementado como controller invokable de propósito único.

- **Aula 05 — Server-Side Rendering e Templates com Blade**
  Layout base com `@extends`, `@yield('content')` e `@stack('scripts')`. Componentes Blade anônimos (`<x-admin.header />`, `<x-flash />`). Diretivas `@forelse`/`@empty` na listagem de transações. Exibição condicional de botões com `@can('update', $transaction)`. Scripts por página injetados com `@push('scripts')`.

- **Aula 07 — Validação de Requisições e Manipulação de Formulários**
  Classe `StoreTransactionRequest` com método `rules()` usando `Rule::enum(CategoryType::class)` e `Rule::exists('categories', 'id')`. Método `attributes()` com rótulos em português para mensagens de erro legíveis. Validação de upload com `mimes` e `max`. Diretiva `@error` exibindo mensagens abaixo de cada campo no formulário.

- **Aula 08 — Autenticação de Usuários, Middleware e Sessões**
  Autenticação manual implementada do zero em `AuthController`, sem pacotes de scaffolding. Uso de `Auth::attempt()`, `session()->regenerate()` após login e `Auth::logout()` com invalidação e regeneração de token CSRF. Middleware `auth` protegendo todas as rotas da área privada; middleware `guest` bloqueando acesso às rotas públicas por usuários já autenticados.

- **Aula 09 — Banco de Dados, Migrations e Relacionamentos (Eloquent ORM)**
  Três migrations criadas manualmente definindo tabelas `categories` e `transactions` com chaves estrangeiras (`foreignId()->constrained()->cascadeOnDelete()`). Models com relacionamentos `hasMany` e `belongsTo`. Método `casts()` convertendo `type` para `CategoryType` enum, `amount` para `decimal:2` e `date` para objeto `Carbon`. Eager loading com `->with('category')` e paginação via `->paginate(15)`.

- **Aula 11 — Autorização e Controle de Acesso (Policies e Feature Tests)**
  `TransactionPolicy` com métodos `update()` e `delete()` verificando ownership (`$transaction->user_id === $user->id`). Autorização explícita com `$this->authorize()` nos métodos `edit`, `update` e `destroy` do controller. Botões de ação ocultados via `@can` na view. Cobertura de testes de policy verificando resposta 403 para acessos indevidos entre usuários.

- **Aula 12 — Upload de Arquivos, Storage e Observers**
  Upload de comprovantes com validação de tipo (`jpg`, `jpeg`, `png`, `pdf`) e tamanho (máx. 2 MB). Arquivo salvo com nome hash via `hashName()` e `storeAs('receipts', $hash, 'public')`. `TransactionObserver` registrado com o atributo PHP 8 `#[ObservedBy]` diretamente no model, executando exclusão automática do arquivo do disco no evento `deleted`. Troca de comprovante no `update` remove o arquivo anterior antes de salvar o novo.

## Instalação

**Pré-requisitos:** PHP 8.4, Composer, Node.js 20+

```bash
git clone <url-do-repositorio>
cd minhas-financas
```

**Setup automatizado** (recomendado):

```bash
composer run setup
```

Este comando executa em sequência: `composer install`, cópia do `.env`, geração de chave, `php artisan migrate`, `npm install` e `npm run build`.

**Setup manual:**

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
```

**Dados de exemplo**:

```bash
php artisan db:seed
```

Cria as 12 categorias padrão e um usuário de teste (`test@example.com` / `password`).

**Storage público** (necessário para exibir comprovantes):

```bash
php artisan storage:link
```

## Executando

```bash
composer run dev
```

Sobe simultaneamente: servidor Laravel, queue worker, Pail (log viewer) e Vite dev server.

Ou apenas o servidor:

```bash
php artisan serve
```

Acesse em `http://localhost:8000`.

## Testes

```bash
php artisan test
```

A suite cobre 61 testes e 120+ assertions distribuídos em:

```
tests/Feature/
├── Auth/
│   ├── LoginTest.php              # 9 testes — login, validação, redirect
│   └── RegisterTest.php           # 8 testes — cadastro, validação, unicidade
├── DashboardTest.php              # 5 testes — acesso, cálculos mensais, isolamento
└── Transaction/
    ├── TransactionCrudTest.php    # 14 testes — CRUD completo, autenticação
    ├── TransactionPolicyTest.php  # 3 testes — acesso negado entre usuários
    ├── TransactionUploadTest.php  # 7 testes — upload, substituição, exclusão automática
    └── TransactionValidationTest.php  # 11 testes — campos obrigatórios, tipos, existência
```

**Ambiente de testes:** SQLite in-memory (`:memory:`) com `RefreshDatabase` em cada classe. Uploads utilizam `Storage::fake('public')` para isolar o filesystem.

Filtrar testes por arquivo ou nome:

```bash
php artisan test --compact tests/Feature/Transaction/TransactionCrudTest.php
php artisan test --compact --filter=test_user_can_store_transaction
```

## Variáveis de ambiente relevantes

```dotenv
APP_NAME="Minhas Finanças"
APP_URL=http://localhost

DB_CONNECTION=sqlite
# DB_DATABASE=/caminho/absoluto/para/database.sqlite

FILESYSTEM_DISK=local
```

O banco SQLite é criado automaticamente em `database/database.sqlite` ao rodar `php artisan migrate`. Para usar MySQL ou PostgreSQL, configure `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` normalmente.

## Code style

O projeto usa [Laravel Pint](https://laravel.com/docs/pint) com preset `laravel`. Para formatar arquivos modificados:

```bash
vendor/bin/pint --dirty
```

## Licença

MIT
