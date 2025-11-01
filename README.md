# Sistema de Usuários em PHP + MySQL

Projeto exemplo: sistema CRUD com login, registro e gerenciamento de usuários.
Desenvolvido para demonstrar habilidades em PHP, MySQL, sessões e organização de projeto.

## 🚀 Funcionalidades
- Registro de novos usuários (com password_hash)
- Login e autenticação (PHP sessions)
- Listagem de usuários (dashboard)
- Edição e exclusão de usuários
- Logout seguro
- Arquitetura simples com `config/` e `includes/`

## 🛠️ Tecnologias
- PHP 7.4+ / 8+
- MySQL / MariaDB
- HTML5 / CSS3 (simples)

## ⚙️ Instalação rápida (local)
1. Clone o repositório ou extraia o ZIP.
2. Importe `database.sql` no seu MySQL/MariaDB:
   ```sql
   -- No terminal MySQL:
   source database.sql;
   ```
3. Ajuste as credenciais em `config/db.php` (DB_HOST, DB_NAME, DB_USER, DB_PASS).
4. Execute o servidor embutido do PHP na pasta `public`:
   ```bash
   cd public
   php -S localhost:8000
   ```
5. Abra no navegador: http://localhost:8000

## 🧾 Observações
- Este projeto é um exemplo didático. Em produção, valide entradas com mais rigor,
  use HTTPS, proteção CSRF, e regras de autorização mais robustas.
- O autor do template: Anderson Alves Rodrigues (exemplo).

## 📁 Estrutura
```
php-user-system/
├─ config/db.php
├─ includes/header.php
├─ includes/footer.php
├─ public/
│   ├─ index.php
│   ├─ register.php
│   ├─ dashboard.php
│   ├─ edit.php
│   ├─ delete.php
│   ├─ logout.php
│   └─ styles.css
├─ database.sql
└─ README.md
```
