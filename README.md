# EducaGestor

Aplicação web responsiva para **gestão de turmas, alunos e mensalidades**, pensada para uso no celular.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-3-003B57?logo=sqlite&logoColor=white)
![Status](https://img.shields.io/badge/status-prot%C3%B3tipo-yellow)

> Projeto pessoal em fase de protótipo e testes.

---

## Sobre

O **EducaGestor** organiza turmas, alunos e o controle de mensalidades em um só lugar. A proposta é substituir planilhas e anotações soltas por uma interface simples, rápida e fácil de usar no celular.

Você cadastra uma turma, matricula os alunos e acompanha quem está com a mensalidade **em dia** ou **pendente**. O status é calculado automaticamente a partir da data de matrícula.

---

## Funcionalidades

- Cadastro, listagem, edição e exclusão de **turmas** (CRUD).
- Cadastro, listagem, edição e exclusão de **alunos** (CRUD), vinculados a uma turma.
- Controle automático de **mensalidade**:
  - o aluno fica **Pendente** quando a próxima cobrança vence;
  - o botão **Registrar pagamento** adia a próxima cobrança em **1 mês**.
- Painel da turma com total de alunos, alunos em dia e pendentes.
- Interface **mobile-first**, com cards no celular e tabela no desktop.
- Confirmações de ações com **SweetAlert2**.
- Páginas de erro **404** e **500** personalizadas.
- Configuração **PWA**: manifest, ícones e modo standalone.
- Feedback visual de sucesso após criar, editar, pagar ou excluir.

---

## Como funciona a mensalidade

A regra fica no model `App\Models\Alunos`:

1. Ao cadastrar ou editar a matrícula, o sistema define:
   ```text
   proxima_cobranca = data_da_matrícula + 1 mês
   ```
2. Se `proxima_cobranca <= hoje`, o aluno aparece como **Pendente**.
3. Ao clicar em **Registrar pagamento**, o sistema soma **+1 mês** à `proxima_cobranca` e o aluno volta para **Em dia**.

Métodos principais:

- `booted()` → recalcula a primeira cobrança quando a matrícula muda.
- `isPendente()` → compara a próxima cobrança com a data atual.
- `pagarMensalidade()` → adiciona um mês à próxima cobrança.

---

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Backend | PHP 8.2+ e Laravel 12 |
| Frontend | Blade e Tailwind CSS 4 |
| Build | Vite 7 |
| Banco de dados | SQLite |
| Interações | JavaScript e SweetAlert2 |
| PWA | Manifest, ícones e modo standalone |

> O front-end usa **Blade + Tailwind CSS** e JavaScript puro. O projeto **não utiliza Livewire**.

---

## Pré-requisitos

- **PHP 8.2+** com a extensão `pdo_sqlite` habilitada
- **Composer 2**
- **Node.js 20.19+** (ou 22.12+) e **npm**
- **Git** (opcional, para clonar o projeto)

---

## Como rodar o projeto

### 1. Clone o repositório

```bash
git clone https://github.com/CaioVictorF/EducaGestor.git
cd EducaGestor
```

### 2. Instale as dependências

```bash
composer install
npm install
```

### 3. Configure o ambiente

```bash
cp .env.example .env
php artisan key:generate
```

No **Windows (Prompt/PowerShell)**, use:

```powershell
copy .env.example .env
php artisan key:generate
```

Se quiser, ajuste no `.env`:

```env
APP_NAME=EducaGestor
APP_LOCALE=pt-BR
```

### 4. Crie o banco SQLite

O projeto usa SQLite. O caminho padrão do Laravel é `database/database.sqlite`.

```bash
# Linux/macOS
touch database/database.sqlite

# Windows (PowerShell)
New-Item database/database.sqlite -ItemType File
```

Depois rode as migrations:

```bash
php artisan migrate
```

> Se preferir usar o mesmo nome do banco local do projeto, crie `database/EducaGestor.sqlite` e ajuste no `.env`:
>
> ```env
> DB_DATABASE=database/EducaGestor.sqlite
> ```

O arquivo do banco **não é versionado** — cada ambiente cria o seu.

### 5. Compile os assets

```bash
npm run build
```

Para desenvolvimento, use:

```bash
npm run dev
```

### 6. Suba o servidor

```bash
php artisan serve
```

Acesse: **http://127.0.0.1:8000**

---

## Acessar pelo celular

Na mesma rede Wi‑Fi do computador:

```bash
php artisan serve --host=0.0.0.0 --port=8080
```

1. Descubra o IP do computador:
   - Windows: `ipconfig`
   - Linux/macOS: `ip a` ou `ifconfig`
2. No celular, acesse:
   ```text
   http://SEU_IP:8080
   ```
3. Se não abrir, libere a porta **8080** no firewall do computador.

> Não use `localhost` ou `127.0.0.1` no celular — esses endereços apontam para o próprio aparelho.

---

## PWA (adicionar à tela inicial)

O projeto inclui `manifest.json`, ícones e metas para instalação na tela inicial.

- **Android (Chrome):** menu ⋮ → **Instalar aplicativo** ou **Adicionar à tela inicial**.
- **iOS (Safari):** botão **Compartilhar** → **Adicionar à Tela de Início**.

> Esta versão cobre manifest, ícones e modo standalone. **Suporte offline (service worker) ainda não foi implementado.** Para uma instalação PWA completa e uso offline, o próximo passo é adicionar um service worker e servir o app via **HTTPS**.

---

## Rotas principais

| Método | Rota | Descrição |
|---|---|---|
| GET | `/` | Redireciona para `/turmas` |
| GET | `/turmas` | Lista de turmas |
| GET | `/criar-turma` | Formulário de nova turma |
| POST | `/store-turma` | Cria uma turma |
| GET | `/show-turma/{turma}` | Detalhes da turma e alunos |
| GET | `/edit-turma/{turma}` | Formulário de edição da turma |
| PUT | `/update-turma/{turma}` | Salva alterações da turma |
| DELETE | `/destroy-turma/{turma}` | Exclui a turma e seus alunos |
| GET | `/turmas/{turma}/criar-alunos` | Formulário de novo aluno |
| POST | `/turmas/{turma}/alunos` | Cria um aluno na turma |
| GET | `/alunos/{aluno}` | Perfil do aluno |
| GET | `/alunos/{aluno}/edit` | Formulário de edição do aluno |
| PUT | `/alunos/{aluno}` | Salva alterações do aluno |
| DELETE | `/destroy-aluno/{aluno}` | Exclui o aluno |
| PATCH | `/alunos/{aluno}/pagar` | Registra o pagamento da mensalidade |

---

## Estrutura do projeto

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AlunosController.php
│   │   └── TurmasController.php
│   └── Requests/
│       ├── AlunosRequest.php
│       └── TurmasRequest.php
└── Models/
    ├── Alunos.php
    └── Turmas.php

database/
├── migrations/
└── EducaGestor.sqlite   # banco local (não versionado)

public/
├── icons/               # ícones do PWA
├── manifest.json
└── build/               # assets gerados (não versionado)

resources/
├── css/app.css
├── js/app.js
└── views/
    ├── alunos/
    ├── turmas/
    └── components/

routes/
└── web.php
```

---

## Modelo de dados

```mermaid
erDiagram
    TURMAS ||--o{ ALUNOS : possui

    TURMAS {
        int id PK
        string nome
        time horario
        datetime created_at
        datetime updated_at
    }

    ALUNOS {
        int id PK
        string nome
        date matricula
        string endereco
        string transtornos
        string nome_responsavel
        string numero_responsavel
        decimal mensalidade
        datetime proxima_cobranca
        int turma_id FK
        datetime created_at
        datetime updated_at
    }
```

> A relação usa `ON DELETE CASCADE`: ao excluir uma turma, os alunos dela também são removidos.

---

## Status e próximos passos

O projeto está em fase de **protótipo/testes**. Ideias para as próximas versões:

- autenticação e controle de usuários;
- testes automatizados para a regra de mensalidade;
- deploy com disco persistente para o SQLite;
- service worker e suporte offline;
- relatórios e exportação de dados;
- lembretes de vencimento.

---

## Segurança e escopo

Esta versão foi pensada para **uso pessoal/local** e **não possui autenticação nem controle de permissões**. Não exponha a aplicação publicamente sem adicionar proteção antes.

---

## Licença

Projeto pessoal desenvolvido para estudo e uso próprio. O código está disponível para consulta; não há licença de distribuição definida.

---

## Autor

Desenvolvido por **Caio Victor** — [@CaioVictorF](https://github.com/CaioVictorF)

Se este projeto te ajudou de alguma forma, deixa uma ⭐ no repositório!
