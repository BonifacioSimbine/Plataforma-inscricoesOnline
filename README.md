## **Plataforma de Inscricoes Online**

A **Plataforma de Inscricoes Online** e uma aplicacao web desenvolvida com **PHP e Laravel**, criada para gerir processos de inscricao de forma **eficiente, segura e centralizada.**

O sistema permite que utilizadores realizem inscricoes e que adminstradores facam a gesta completa dos dados atraves de um painel administrativo.

##

**Objectivo do Projecto**

Digitalizar e automatizar o processo de inscricoes, reduzindo trabalho manual, erros operacionais e melhorando a experiencia tanto do utilizador final quanto do administrador.

##

**Funcionalidades**

1. Utilizador
    - Regidto e Autenticacao
    - Submissao de Inscricao
    - Edicao de dadospessoais
    - Consulta do estado da inscricao

2. Administrador
    - Visualizacao de Inscritos
    - Aprovacao e rejeicao de Inscricoes
    - Gestao de Utilizadores
    - Exportacao de dados
    - Relatorios

##

**Arquitectura**

O peojecto segue o padrao **MVC(Model-View-Controller)**, utilizando boas practicas.

 **Estrutura Principal**

```text

app/
 ├── Models/
 │    ├── User.php
 │    ├── Candidato.php
 │    ├── Inscricao.php
 │    ├── Pagamento.php
 │    └── Documento.php
 │
 ├── Http/
 │    ├── Controllers/
 │    │    ├── Auth/
 │    │    ├── Candidato/
 │    │    ├── Inscricao/
 │    │    ├── Pagamento/
 │    │    ├── Documento/
 │    │    └── Admin/
 │    │
 │    ├── Middleware/
 │    │    ├── IsAdmin.php
resources/
 └── views/
      ├── auth/
      ├── candidato
      ├── configuracoes
      ├── dashboard
      ├── documentos
      ├── configuracoes
      ├── estado
      ├── inscricao

      
```

## Tecnologias Utilizadas

- PHP 8+
- Laravel
- PostgreSQL
- Blade Templates
- Tailwind CSS
- Git & GitHub

##

**Seguranca**

- Autenticacao baseada em sessoes 
- Protecao contra CSRF
- Validacao de Formularios
- Hash de Passwords
- Midleware de autorizacao

##

**Melhorias Futuras**

- API REST para integracao Externa
- Sistema de notificacoes (Email/SMS)
- Integracao M-Pesa e E-mola

## 

**Contribuicao**

Contribuicoes sao bem vindas

## 

**Bonifacio Simbine**


 Email: bonifaciosimbinee.@gmail.com

🔗 GitHub: https://github.com/bonifaciosimbine

🔗 LinkedIn: https://www.linkedin.com/in/bonif%C3%A1cio-simbine-8670b82a8/
