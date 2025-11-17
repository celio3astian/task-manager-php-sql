# Gerenciador de Tarefas (PHP + MySQL)

Aplicação simples de lista de tarefas usando PHP (PDO) e MySQL.

## Pré-requisitos
- PHP 7.4+ com PDO
- MySQL/MariaDB

## Instalação rápida
1. Configure o banco de dados e importe o esquema:
   ```sh
   mysql -u SEU_USUARIO -p SEU_BANCO < db.sql
   ```
   Arquivo do esquema: [db.sql](db.sql) (tabela [`tasks`](db.sql)).

2. Atualize as credenciais no arquivo de configuração: [`config.php`](config.php). A instância PDO utilizada pelo projeto é [`$pdo`](config.php).

3. Execute o servidor PHP no diretório do projeto:
   ```sh
   php -S localhost:8000
   ```
   Acesse: http://localhost:8000/index.php

## Uso
- Página principal: [`index.php`](index.php) — lista, formulário de criação e ações.
- Criar tarefa: [`add.php`](add.php)
- Alternar status: [`update.php`](update.php)
- Excluir tarefa: [`delete.php`](delete.php)
- Estilos: [`style.css`](style.css)

## Estrutura do projeto
- [.gitattributes](.gitattributes)
- [add.php](add.php)
- [config.php](config.php)
- [db.sql](db.sql)
- [delete.php](delete.php)
- [index.php](index.php)
- [style.css](style.css)
- [update.php](update.php)

## Observações
- Garanta permissões corretas e que o usuário do banco tem privilégios para INSERT/UPDATE/DELETE.
- Ajuste fuso horário se necessário no `php.ini` ou usando `date_default_timezone_set()`.

## Licença
Use conforme necessário.