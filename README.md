# BeIntern

### Sistema de Gestão de Estágios Comunitários

**FAS — Instituto de Desenvolvimento Local | Angola**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Redis](https://img.shields.io/badge/Redis-Cache-EF3033?style=for-the-badge&logo=redis&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Vite](https://img.shields.io/badge/Vite-Frontend-646CFF?style=for-the-badge&logo=vite&logoColor=white)

![Status](https://img.shields.io/badge/Estado-Em%20Desenvolvimento-F47722?style=flat-square)
![Language](https://img.shields.io/badge/Idioma-Português%20de%20Angola-51353B?style=flat-square)
![Branch](https://img.shields.io/badge/Branch-main-198754?style=flat-square&logo=git)
![Access](https://img.shields.io/badge/Finalidade-Institucional-EF3033?style=flat-square)

---

## 1. Apresentação

O **BeIntern** é uma plataforma institucional destinada
à gestão, organização, acompanhamento e monitorização
dos estágios comunitários do FAS — Instituto de
Desenvolvimento Local.

O sistema pretende centralizar os processos relacionados
com o ciclo de vida dos estágios comunitários, desde a
identificação das oportunidades até à conclusão,
avaliação e certificação dos estagiários.

O desenvolvimento privilegia a segurança, a
rastreabilidade, a eficiência operacional, a qualidade
dos dados e a padronização dos sistemas institucionais.

---

## 2. Objectivo geral

Digitalizar e centralizar os processos de gestão dos
estágios comunitários, garantindo maior eficiência,
transparência e capacidade de acompanhamento
institucional.

### 2.1. Objectivos específicos

- Centralizar a informação dos estagiários.
- Gerir instituições e oportunidades de estágio.
- Organizar candidaturas e processos de selecção.
- Acompanhar a execução dos estágios.
- Monitorizar assiduidade e desempenho.
- Apoiar a gestão de bolsas e pagamentos.
- Gerir avaliações e certificações.
- Disponibilizar indicadores e relatórios.
- Garantir segurança e rastreabilidade das operações.

---

## 3. Tecnologias utilizadas

### 3.1. Backend

| Tecnologia | Finalidade |
|---|---|
| PHP 8.4 | Linguagem de programação |
| Laravel 13 | Framework principal |
| Laravel Fortify | Autenticação |
| Spatie Laravel Permission | Gestão de perfis e permissões |
| Eloquent ORM | Acesso e persistência de dados |
| Composer | Gestão de dependências PHP |

### 3.2. Frontend

| Tecnologia | Finalidade |
|---|---|
| Blade | Motor de templates |
| Bootstrap 5.3 | Framework de interfaces |
| Bootstrap Icons | Biblioteca de ícones |
| CSS3 | Estilos e identidade visual |
| JavaScript ES6+ | Interactividade |
| Vite | Compilação dos recursos frontend |
| NPM | Gestão de dependências JavaScript |

### 3.3. Base de dados e infraestrutura

| Tecnologia | Finalidade |
|---|---|
| MySQL | Base de dados relacional |
| Redis | Cache, sessões e filas |
| Laravel Herd | Ambiente de desenvolvimento local |
| Git | Controlo de versões |
| GitHub | Gestão do repositório |

### 3.4. Qualidade e desenvolvimento

| Ferramenta | Finalidade |
|---|---|
| Pest PHP | Testes automatizados |
| Laravel Pint | Padronização do código PHP |
| Composer Audit | Auditoria de dependências PHP |
| NPM Audit | Auditoria de dependências JavaScript |
| Laravel Boost | Apoio ao desenvolvimento assistido |

---

## 4. Arquitectura do sistema

O BeIntern segue a arquitectura MVC
(Model-View-Controller), utilizando as convenções
e os mecanismos disponibilizados pelo Laravel.

A evolução do sistema deverá privilegiar:

- Separação de responsabilidades.
- Arquitectura modular.
- Reutilização de componentes.
- Validação centralizada.
- Autorização baseada em permissões.
- Testes automatizados.
- Consistência e integridade dos dados.
- Facilidade de manutenção.

### 4.1. Estrutura de directórios

```text
BeIntern/
├── app/
│   ├── Actions/
│   │   └── Fortify/
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/
│   └── Providers/
├── bootstrap/
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   ├── fortify.php
│   └── permission.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── docs/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

A estrutura será ampliada progressivamente conforme
a implementação dos módulos funcionais.

---

## 5. Padronização visual institucional

A identidade visual do BeIntern segue o padrão
institucional desenvolvido no projecto **BeMeeting**,
Sistema de Gestão de Salas de Reuniões do FAS-IDL.

Esta abordagem visa garantir uma experiência
consistente entre os sistemas institucionais.

O BeIntern e o BeMeeting são aplicações independentes,
com bases de dados, configurações, utilizadores
e regras de negócio próprias.

### 5.1. Paleta de cores

| Cor | Código HEX | Aplicação |
|---|---|---|
| Vermelho institucional | `#EF3033` | Cor principal |
| Laranja institucional | `#F47722` | Cor secundária |
| Amarelo institucional | `#F7EB40` | Destaque |
| Bordô institucional | `#51353B` | Cor complementar |
| Grafite | `#202438` | Texto e elementos estruturais |
| Cinza azulado | `#6D7C8D` | Texto secundário |
| Fundo institucional | `#EEF0F7` | Fundo do sistema |
| Branco | `#FFFFFF` | Cartões e superfícies |

### 5.2. Componentes de interface

- Layout principal da aplicação.
- Layout de autenticação.
- Layout administrativo.
- Navbar institucional.
- Sidebar ou menu lateral.
- Avatar e identificação do utilizador.
- Cabeçalhos internos.
- Cartões de indicadores.
- Rodapé institucional.
- Modal global de confirmação.
- Tema claro e escuro.
- Navegação responsiva.
- Modo de ecrã inteiro.
- Notificações de feedback das operações.

### 5.3. Estrutura frontend

```text
resources/
├── css/
│   ├── app.css
│   ├── variables.css
│   ├── base.css
│   ├── themes.css
│   ├── auth.css
│   ├── layout.css
│   ├── components.css
│   ├── dashboard.css
│   └── responsive.css
├── js/
│   ├── app.js
│   ├── theme.js
│   ├── password.js
│   ├── layout.js
│   └── confirmation.js
└── views/
    ├── auth/
    │   └── login.blade.php
    ├── layouts/
    │   ├── app.blade.php
    │   ├── auth.blade.php
    │   └── admin.blade.php
    ├── partials/
    │   ├── navbar.blade.php
    │   ├── sidebar.blade.php
    │   └── footer.blade.php
    ├── components/
    │   ├── theme-toggle.blade.php
    │   └── confirmation-modal.blade.php
    └── dashboard/
        └── index.blade.php
```

---

## 6. Autenticação

O sistema utiliza Laravel Fortify como mecanismo
de autenticação, integrado com interfaces Blade
e Bootstrap.

### 6.1. Componentes implementados

- Interface institucional de login.
- Autenticação por e-mail e palavra-passe.
- Formulário protegido por token CSRF.
- Validação das credenciais.
- Alternância de visibilidade da palavra-passe.
- Opção de manter a sessão iniciada.
- Alternância entre tema claro e escuro.
- Encerramento de sessão.
- Protecção da rota do dashboard.

### 6.2. Funcionalidades previstas

- Recuperação da palavra-passe.
- Alteração segura da palavra-passe.
- Gestão do perfil do utilizador.
- Autenticação de dois factores.
- Gestão do estado das contas.
- Política institucional de criação de utilizadores.
- Registo de actividades de autenticação.

A disponibilização definitiva destas funcionalidades
dependerá da configuração das políticas de segurança
e da implementação das respectivas interfaces.

---

## 7. Painel administrativo

O painel administrativo adopta a estrutura visual
do BeMeeting, adaptada ao contexto dos estágios
comunitários.

### 7.1. Estrutura

- Navbar superior.
- Menu lateral com navegação por módulos.
- Identificação do utilizador autenticado.
- Área principal de trabalho.
- Dashboard executivo.
- Rodapé institucional.

### 7.2. Dashboard executivo

O DashboardController é responsável pela apresentação
da interface principal, localizada em:

`resources/views/dashboard/index.blade.php`

Os indicadores previstos incluem:

- Instituições.
- Vagas de estágio.
- Candidaturas.
- Estagiários.
- Evolução das candidaturas.
- Estado dos estágios.

Nesta fase, os indicadores são apresentados como
indisponíveis até que os respectivos módulos sejam
implementados e ligados à base de dados.

Não são utilizados valores estatísticos fictícios.

---

## 8. Módulos funcionais

A estrutura de navegação prevê os seguintes módulos,
sujeitos à validação dos requisitos funcionais.

### 8.1. Gestão de estágios

- Instituições.
- Programas de estágio.
- Vagas de estágio.
- Candidaturas.
- Selecção.
- Estagiários.
- Contratos.

### 8.2. Acompanhamento

- Supervisores.
- Assiduidade.
- Actividades.
- Avaliações.
- Certificados.

### 8.3. Gestão financeira

- Bolsas de estágio.
- Pagamentos.

### 8.4. Análises

- Dashboard.
- Relatórios.
- Auditoria.

### 8.5. Administração

- Utilizadores.
- Perfis e permissões.
- Notificações.
- Configurações.

---

## 9. Segurança e controlo de acessos

O controlo de acessos será implementado com base
no modelo RBAC (Role-Based Access Control),
utilizando Spatie Laravel Permission.

### 9.1. Medidas técnicas

- Autenticação baseada em sessões.
- Protecção CSRF.
- Hash seguro de palavras-passe.
- Limitação de tentativas de autenticação.
- Validação dos dados.
- Middleware de autenticação.
- Gestão de permissões por módulo.
- Protecção dos ficheiros de ambiente.
- Auditoria de dependências.

A instalação do pacote de permissões e das respectivas
tabelas já foi realizada. A definição dos perfis,
a atribuição de permissões e a aplicação das políticas
de autorização constituem etapas posteriores.

A ocultação de opções no menu não substitui
a autorização das operações no backend.

---

## 10. Base de dados

O sistema utiliza uma base de dados MySQL independente.

| Parâmetro | Configuração local |
|---|---|
| Motor | MySQL |
| Base de dados | `db_beintern` |
| Host | `127.0.0.1` |
| Porta | `3306` |
| Storage engine | InnoDB |
| Character set | utf8mb4 |
| Fuso horário da aplicação | Africa/Luanda |

### 10.1. Migrações iniciais

Foram executadas as migrações de:

- Utilizadores.
- Sessões.
- Recuperação de palavras-passe.
- Cache.
- Filas de processamento.
- Autenticação de dois factores.
- Passkeys.
- Perfis e permissões.

As tabelas dos módulos de negócio serão introduzidas
progressivamente através de migrations versionadas.

---

## 11. Redis

O Redis encontra-se configurado para suportar:

- Cache da aplicação.
- Sessões dos utilizadores.
- Filas de processamento em segundo plano.

A configuração deve garantir o isolamento das chaves
e dos serviços utilizados por aplicações independentes.

---

## 12. Instalação do projecto

### 12.1. Pré-requisitos

- PHP 8.4 ou versão compatível.
- Composer.
- Node.js 22.
- NPM.
- MySQL.
- Redis.
- Git.
- Laravel Herd ou ambiente equivalente.

### 12.2. Clonar o repositório

```bash
git clone https://github.com/Calviro1991/BeIntern.git

cd BeIntern
```

### 12.3. Instalar dependências

```bash
composer install

npm ci
```

### 12.4. Configurar o ambiente

Numa instalação nova, criar o ficheiro de ambiente:

```bash
cp .env.example .env

php artisan key:generate
```

Configurar os parâmetros locais no ficheiro `.env`:

```dotenv
APP_NAME=BeIntern
APP_ENV=local
APP_DEBUG=true
APP_URL=http://beintern.test

APP_LOCALE=pt_AO
APP_FALLBACK_LOCALE=pt
APP_FAKER_LOCALE=pt_PT

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_beintern
DB_USERNAME=seu_utilizador_mysql
DB_PASSWORD=

SESSION_DRIVER=redis
CACHE_STORE=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

As credenciais devem ser configuradas individualmente.
Nunca devem ser publicadas no repositório.

### 12.5. Executar as migrações

```bash
php artisan migrate
```

### 12.6. Configurar o armazenamento público

```bash
php artisan storage:link
```

### 12.7. Compilar os recursos frontend

```bash
npm run build
```

Durante o desenvolvimento:

```bash
npm run dev
```

### 12.8. Aceder à aplicação

Com Laravel Herd:

http://beintern.test

Página de autenticação:

http://beintern.test/login

Painel administrativo:

http://beintern.test/dashboard

O acesso ao painel requer uma conta válida
e uma sessão autenticada.

---

## 13. Testes e qualidade do código

### Testes automatizados

```bash
php artisan test
```

### Verificação do estilo do código

```bash
./vendor/bin/pint --test
```

### Correcção automática do estilo

```bash
./vendor/bin/pint
```

### Auditoria de dependências PHP

```bash
composer audit
```

### Auditoria de dependências JavaScript

```bash
npm audit
```

### Compilação frontend

```bash
npm run build
```

Os testes iniciais do Laravel foram executados
com sucesso durante a preparação do projecto.

Os testes dos módulos funcionais serão adicionados
progressivamente.

---

## 14. Controlo de versões

O projecto utiliza Git e GitHub para assegurar:

- Histórico das alterações.
- Rastreabilidade do desenvolvimento.
- Organização das entregas.
- Colaboração entre programadores.
- Gestão de versões.

### Repositório

https://github.com/Calviro1991/BeIntern

### Branch principal

`main`

### Convenção proposta para commits

- `feat`: nova funcionalidade.
- `fix`: correcção de erros.
- `docs`: documentação.
- `refactor`: melhoria estrutural do código.
- `test`: testes automatizados.
- `style`: alterações de formatação.
- `chore`: manutenção técnica.
- `security`: melhorias de segurança.

Exemplo:

```bash
git commit -m "docs: document BeIntern project architecture"
```

---

## 15. Roadmap de desenvolvimento

| Fase | Descrição | Estado |
|---|---|---|
| 01 | Preparação do ambiente | Concluída |
| 02 | Configuração do Laravel | Concluída |
| 03 | Configuração do MySQL | Concluída |
| 04 | Configuração do Redis | Concluída |
| 05 | Configuração do Git e GitHub | Concluída |
| 06 | Instalação do Bootstrap | Concluída |
| 07 | Instalação do Laravel Fortify | Concluída |
| 08 | Instalação do Spatie Permission | Concluída |
| 09 | Padronização visual institucional | Em validação |
| 10 | Interface de autenticação | Em validação |
| 11 | Layout administrativo | Em validação |
| 12 | Dashboard Executivo | Em validação |
| 13 | Gestão de utilizadores | Pendente |
| 14 | Perfis e permissões | Pendente |
| 15 | Gestão de instituições | Pendente |
| 16 | Programas e vagas de estágio | Pendente |
| 17 | Candidaturas e selecção | Pendente |
| 18 | Gestão de estagiários | Pendente |
| 19 | Contratos | Pendente |
| 20 | Acompanhamento e avaliações | Pendente |
| 21 | Gestão financeira | Pendente |
| 22 | Certificação | Pendente |
| 23 | Relatórios e indicadores | Pendente |
| 24 | Auditoria de operações | Pendente |
| 25 | Testes de aceitação | Pendente |
| 26 | Preparação para produção | Pendente |

---

## 16. Histórico do desenvolvimento

### 26 de Dezembro de 2026 — Inicialização

- Criação do projecto Laravel.
- Configuração do ambiente Laravel Herd.
- Configuração da base de dados MySQL.
- Configuração do Redis.
- Inicialização do repositório Git.
- Publicação inicial no GitHub.
- Reforço das regras do ficheiro `.gitignore`.
- Validação das dependências.
- Actualização do Carbon para a versão 3.17.0,
  resolvendo os avisos detectados na auditoria inicial.
- Instalação do Bootstrap e Bootstrap Icons.
- Instalação do Laravel Fortify.
- Instalação do Spatie Laravel Permission.
- Execução das migrações iniciais.
- Configuração do idioma português de Angola.
- Configuração do fuso horário Africa/Luanda.
- Padronização visual com base no BeMeeting.
- Implementação da interface de login.
- Criação da estrutura administrativa.
- Criação da navbar, sidebar e rodapé.
- Criação da interface do Dashboard Executivo.
- Preparação da documentação técnica inicial.

---

## 17. Documentação técnica

A documentação complementar será organizada em:

```text
docs/
├── api/
├── architecture/
├── database/
├── decisions/
├── deployment/
├── requirements/
├── security/
├── testing/
└── user-guides/
```

---

## 18. Confidencialidade e utilização institucional

O BeIntern destina-se à gestão institucional dos
estágios comunitários.

Os dados pessoais, credenciais, documentos internos,
configurações de ambiente e cópias de segurança
devem ser protegidos contra acessos não autorizados.

A divulgação e distribuição do código-fonte devem
respeitar as orientações institucionais aplicáveis.

O regime de licenciamento próprio do BeIntern
deverá ser formalmente definido antes da distribuição.

---

## 19. Identificação do projecto

| Campo | Informação |
|---|---|
| Nome | BeIntern |
| Designação | Sistema de Gestão de Estágios Comunitários |
| Instituição | FAS — Instituto de Desenvolvimento Local |
| País | Angola |
| Idioma | Português de Angola |
| Desenvolvimento | Área de Sistemas |
| Programador | Elias Alfredo Calviro |
| Início do desenvolvimento | Dezembro de 2026 |
| Estado | Em desenvolvimento |

---

**BeIntern — Gestão eficiente, acompanhamento integrado
e transformação digital dos estágios comunitários.**

FAS — Instituto de Desenvolvimento Local

Angola · 2026
