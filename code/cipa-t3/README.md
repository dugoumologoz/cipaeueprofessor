# Sistema de Eleições - CIPA T3

Sistema completo de gerenciamento de eleições desenvolvido em PHP seguindo padrão MVC.

## Estrutura do Projeto

```
cipa_t3/
├── controller/          # Controllers (lógica de controle)
│   ├── AuthController.php
│   ├── UsuarioController.php
│   ├── EleicaoController.php
│   ├── CandidatoController.php
│   ├── VotoController.php
│   └── DocumentoController.php
├── model/              # Models (entidades do domínio)
│   ├── Usuario.php
│   ├── Eleicao.php
│   ├── Candidato.php
│   ├── Voto.php
│   ├── Documento.php
│   ├── ListaCandidatos.php
│   └── BrancoNulo.php
├── repos/              # DAOs (Data Access Objects)
│   ├── UsuarioDAO.php
│   ├── EleicaoDAO.php
│   ├── CandidatoDAO.php
│   ├── VotoDAO.php
│   ├── DocumentoDAO.php
│   ├── ListaCandidatosDAO.php
│   └── BrancoNuloDAO.php
├── view/               # Views (interface do usuário)
│   ├── auth/
│   ├── admin/
│   ├── eleitor/
│   ├── candidato/
│   ├── usuario/
│   ├── eleicao/
│   ├── voto/
│   └── documento/
├── utils/              # Utilitários
│   └── Conexao.php
├── uploads/            # Arquivos enviados (criar manualmente)
│   ├── fotos/
│   └── documentos/
├── index.php           # Ponto de entrada
├── routes.php          # Roteamento
└── README.md
```

## Requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Servidor web (Apache/Nginx) ou XAMPP
- Extensões PHP: PDO, PDO_MySQL

## Instalação

1. Clone o repositório ou copie os arquivos para o diretório do servidor web
2. Configure o banco de dados no arquivo `utils/Conexao.php`:
   ```php
   $dsn = "mysql:host=127.0.0.1;dbname=cipa_t3";
   $user = "root";
   $password = "";
   ```
3. Crie o banco de dados `cipa_t3` no MySQL
4. Execute o script SQL para criar as tabelas (ver estrutura do ERD)
5. Crie os diretórios de upload:
   ```
   mkdir uploads
   mkdir uploads/fotos
   mkdir uploads/documentos
   ```
6. Configure permissões de escrita nos diretórios de upload

## Estrutura do Banco de Dados

O sistema utiliza 7 tabelas principais:
- `usuario`: Funcionários/eleitores/candidatos
- `eleicao`: Eleições cadastradas
- `candidato`: Candidatos registrados
- `voto`: Votos registrados
- `documentos`: Editais e atas
- `lista_candidatos`: Relação candidato-eleição com contagem de votos
- `branco_nulo`: Contagem de votos brancos e nulos por eleição

## Funcionalidades

### Para Administradores
- Login com CPF e senha
- Cadastrar/editar/ativar/desativar funcionários
- Definir funcionários como administradores
- Criar/editar eleições
- Alterar status de eleições e candidatos
- Criar/excluir documentos (editais e atas)
- Visualizar funcionários que não votaram

### Para Eleitores
- Login com CPF e senha
- Visualizar eleições ativas
- Votar em candidatos, voto branco ou nulo
- Buscar candidatos por nome ou número
- Receber comprovante de voto
- Visualizar documentos da eleição
- Visualizar gráficos de resultados
- Candidatar-se a eleições

### Para Candidatos
- Login com CPF e senha
- Visualizar status da candidatura
- Editar perfil (foto e senha)

## Rotas Principais

### Autenticação
- `/code/cipa-t3/auth/login` - Login
- `/code/cipa-t3/auth/logout` - Logout

### Admin
- `/code/cipa-t3/admin/dashboard` - Dashboard administrativo
- `/code/cipa-t3/admin/eleicoes` - Gerenciar eleições
- `/code/cipa-t3/admin/candidatos` - Gerenciar candidatos
- `/code/cipa-t3/admin/documentos` - Gerenciar documentos
- `/code/cipa-t3/usuario/lista` - Gerenciar usuários

### Eleitor
- `/code/cipa-t3/eleitor/dashboard` - Dashboard do eleitor
- `/code/cipa-t3/voto/votar` - Votar
- `/code/cipa-t3/voto/comprovante` - Comprovante de voto
- `/code/cipa-t3/voto/grafico` - Ver resultados

### Candidato
- `/code/cipa-t3/candidato/dashboard` - Dashboard do candidato
- `/code/cipa-t3/candidato/candidatar` - Candidatar-se
- `/code/cipa-t3/candidato/editar-perfil` - Editar perfil

## Padrões Arquiteturais

### MVC (Model-View-Controller)
- **Models**: Representam as entidades do domínio
- **Views**: Interface do usuário (HTML)
- **Controllers**: Lógica de controle e coordenação

### DAO (Data Access Object)
- Camada de abstração para acesso ao banco de dados
- Cada entidade possui seu próprio DAO
- Uso de prepared statements para segurança

### Autenticação
- Sistema de sessão PHP
- Verificação de tipo de usuário (admin, candidato, eleitor)
- Middleware básico de autenticação nas rotas

## Segurança

- ✅ Senhas armazenadas com hash (password_hash)
- ✅ Prepared statements para prevenir SQL injection
- ✅ Validação de tipos de arquivo
- ⚠️ Recomendado: Implementar CSRF tokens (ver SUGESTOES_MELHORIAS.md)

## Melhorias Sugeridas

Consulte o arquivo `SUGESTOES_MELHORIAS.md` para uma lista completa de melhorias sugeridas, incluindo:
- Segurança avançada
- Melhorias de arquitetura
- Interface do usuário
- Funcionalidades adicionais
- Performance
- Testes

## Desenvolvimento

### Adicionar Nova Funcionalidade

1. Criar Model em `model/` (se necessário)
2. Criar DAO em `repos/` com métodos CRUD
3. Criar Controller em `controller/` com lógica de negócio
4. Criar Views em `view/` com interface
5. Adicionar rotas em `routes.php`

### Convenções

- Nomes de classes em PascalCase
- Nomes de métodos em camelCase
- Arquivos PHP com extensão `.php`
- Views em português brasileiro
- Comentários em português

## Suporte

Para questões ou melhorias, consulte o arquivo `SUGESTOES_MELHORIAS.md` ou entre em contato com a equipe de desenvolvimento.
