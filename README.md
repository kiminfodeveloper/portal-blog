# TechFlow | Portal de Notícias Moderno

Este é um portal de notícias moderno desenvolvido com **PHP 8.2**, seguindo o padrão **MVC** e estilizado com **Tailwind CSS**.

## Funcionalidades
- **Autenticação Segura**: Login e Registro de autores com senhas criptografadas.
- **Painel do Autor**: CRUD completo de notícias com suporte a upload de imagens.
- **Área Pública**: Listagem de notícias, paginação por categorias e visualização detalhada.
- **Segurança**: Uso de *Prepared Statements* (PDO) contra SQL Injection.
- **Design Minimalista**: Inspirado em sites de tecnologia premium.

## Requisitos
- PHP 8.2 ou superior.
- Extensão SQLite3 habilitada no PHP.

## Como Executar
1. Navegue até a pasta do projeto.
2. Inicie o servidor embutido do PHP apontando para a pasta `public`:
   ```bash
   php -S localhost:8000 -t public
   ```
3. Acesse `http://localhost:8000` no seu navegador.

## Estrutura do Projeto
- `app/`: Contém a lógica do sistema (Controllers, Models, Views, Core).
- `config/`: Configurações de banco de dados e schema.
- `public/`: Ponto de entrada e arquivos estáticos (CSS, Imagens de upload).
- `storage/`: Banco de dados SQLite.
- `app/Core/`: Base do framework MVC (Router, Database, Controller, Model).
