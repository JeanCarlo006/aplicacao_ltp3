# Inventário Esportivo - IFTO Campus Paraíso do Tocantins

## 📝 Sobre o Projeto

Este é um sistema web simples desenvolvido como atividade acadêmica para aplicar os conceitos de **Programação Orientada a Objetos (POO)** em PHP. O objetivo da aplicação é gerenciar o inventário de materiais esportivos da quadra do Instituto Federal do Tocantins (IFTO) - Campus Paraíso do Tocantins.

Através deste sistema, é possível realizar as quatro operações básicas de um CRUD (Create, Read, Update e Delete) para gerenciar itens como bolas de futsal, handebol, vôlei, uniformes e outros produtos do ginásio.

## 🚀 Funcionalidades

- **Criar (Create):** Adicionar novos produtos ao inventário, especificando nome, categoria (Futsal, Handebol, Vôlei, Ginásio Geral) e quantidade.
- **Ler (Read):** Listar todos os produtos cadastrados no banco de dados.
- **Atualizar (Update):** Editar as informações e a quantidade de um produto existente.
- **Deletar (Delete):** Remover um produto do inventário.

## 🛠️ Tecnologias Utilizadas

- **Back-end:** PHP (com princípios de Orientação a Objetos)
- **Banco de Dados:** MySQL (utilizando PDO para conexão segura)
- **Front-end:** HTML5 e CSS3 (para estruturação e estilização das views)

## 📂 Estrutura do Projeto

O projeto segue uma arquitetura baseada em MVC simplificada para separar as responsabilidades:

```text
meu-crud-poo/
├── config/
│   └── Database.php       # Classe responsável pela conexão com o Banco de Dados (PDO)
├── models/
│   └── Produto.php        # Classe Modelo (Atributos e Getters/Setters)
├── dao/
│   └── ProdutoDAO.php     # Classe responsável pelas operações de Banco de Dados (CRUD)
├── public/
│   ├── css/
│   │   └── style.css      # Estilos da aplicação
│   ├── index.php          # Listagem (Read) e interface principal
│   ├── criar.php          # Formulário de Cadastro (Create)
│   ├── editar.php         # Formulário de Edição (Update)
│   └── deletar.php        # Processamento da Exclusão (Delete)
├── banco_de_dados.sql     # Script para criação da base de dados e tabela
└── index.php              # Redirecionamento para a pasta public
```

## ⚙️ Como Executar o Projeto

Siga os passos abaixo para rodar o projeto localmente na sua máquina:

### Pré-requisitos
- Ter um servidor web local instalado (como **XAMPP**, **WAMP**, **Laragon** ou utilizar o servidor embutido do PHP).
- Servidor MySQL rodando.

### Passos

1. **Clone o repositório ou extraia os arquivos:**
   Coloque a pasta do projeto no diretório público do seu servidor web (ex: `htdocs` no XAMPP ou `www` no WAMP).

2. **Configure o Banco de Dados:**
   - Abra o seu gerenciador de banco de dados (ex: phpMyAdmin).
   - Execute o script contido no arquivo `banco_de_dados.sql` para criar o banco de dados `inventario_ifto` e a tabela `produtos`.

3. **Verifique as credenciais de conexão:**
   - Se o seu usuário do MySQL não for `root` ou se houver senha, abra o arquivo `config/Database.php` e altere os atributos `$username` e `$password` de acordo com o seu ambiente local.

4. **Acesse a aplicação:**
   - Abra o navegador e acesse: `http://localhost/meu-crud-poo/` (ajuste o caminho dependendo do nome da pasta onde você extraiu os arquivos).

---
*Desenvolvido como atividade prática de Programação Orientada a Objetos.*
