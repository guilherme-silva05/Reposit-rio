# Projeto Agenda - Arquitetura em Camadas (MVC / DAO)

Este projeto foi refatorado para utilizar uma arquitetura profissional dividida em camadas, separando completamente a lógica de banco de dados da visualização HTML.

## 📁 Estrutura de Pastas
- `config/`: Configuração e instanciamento da conexão com o banco de dados (PDO).
- `models/`: Camada de Negócio e Dados.
  - `Contato.php`: Classe Entidade que representa os dados de um contato.
  - `ContatoDAO.php`: Padrão Data Access Object que manipula os objetos Contato no banco de dados.
- `views/`: Camada de Apresentação. Contém apenas HTML e impressão de variáveis.
- `index.php`: Arquivo Roteador (Controller). Intercepta as requisições GET/POST e decide qual Model e View usar.

## 🚀 Como Executar
1. Coloque os arquivos em um servidor local (XAMPP, WAMP, etc).
2. Configure as credenciais do banco no arquivo `config/database.php`.
3. Acesse `index.php` no seu navegador.