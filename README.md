# 🎓 Portal Escolar

Sistema completo de gestão escolar desenvolvido em PHP com MySQL, permitindo administração de alunos, professores, turmas, notas e muito mais.

## 📋 Funcionalidades

### 👨‍💼 Painel Administrativo
- ✅ Gerenciamento completo de **Alunos**
- ✅ Gerenciamento de **Professores**
- ✅ Gerenciamento de **Funcionários**
- ✅ Gerenciamento de **Secretários**
- ✅ Gerenciamento de **Tesoureiros**
- ✅ Gerenciamento de **Responsáveis**
- ✅ Gerenciamento de **Disciplinas**
- ✅ Gerenciamento de **Turmas**
- ✅ Gerenciamento de **Salas**
- ✅ Lançamento de **Notas e Boletim**
- ✅ Registro de **Ocorrências**
- ✅ Publicação de **Notícias**
- ✅ Dashboard com estatísticas

### 👨‍🎓 Painel do Aluno
- ✅ Visualização de **Boletim/Notas**
- ✅ Consulta de **Frequência**
- ✅ Visualização de **Ocorrências**
- ✅ Leitura de **Notícias**
- ✅ Edição de **Perfil**

### 📝 Painel da Secretaria
- ✅ Cadastro e gerenciamento de **Alunos**
- ✅ Cadastro e gerenciamento de **Responsáveis**
- ✅ Gerenciamento de **Turmas**
- ✅ Dashboard com estatísticas

## 🚀 Tecnologias Utilizadas

- **Backend:** PHP 7.4+
- **Banco de Dados:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript
- **Frameworks CSS:** Bootstrap 4
- **Bibliotecas JS:** jQuery, Chart.js, DataTables
- **Ícones:** Font Awesome

## 📦 Requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Apache (XAMPP, WAMP, LAMP)
- Extensões PHP: PDO, PDO_MySQL, GD

## 🔧 Instalação

### 1️⃣ Clone o repositório
```bash
git clone https://github.com/SEU_USUARIO/portal-escolar.git
cd portal-escolar
```

### 2️⃣ Configure o banco de dados
1. Acesse o phpMyAdmin
2. Crie um banco de dados chamado `bd_escola`
3. Importe o arquivo `banco_escolar.sql`

### 3️⃣ Configure as credenciais
1. Copie o arquivo `config.example.php` para `config.php`
2. Edite `config.php` com suas credenciais do banco:
```php
$servidor = 'localhost';
$banco = 'bd_escola';
$usuario = 'root';
$senha = '';
```

### 4️⃣ Execute o instalador
Acesse no navegador: `http://localhost/portal-escolar/instalar.php`

### 5️⃣ Acesse o sistema
- **URL:** `http://localhost/portal-escolar/`
- **Admin:** admin@admin.com / admin
- **Secretaria:** Cadastre via painel admin
- **Aluno:** Login com Matrícula / Senha (data nascimento: ddmmaaaa)

## 🎯 Funcionalidades Especiais

### ✨ Cálculo Automático de Idade
Ao cadastrar um aluno, a idade é calculada automaticamente com base na data de nascimento.

### 🔐 Tipos de Acesso
- **Admin:** Acesso total ao sistema
- **Secretaria:** Gestão de alunos e turmas
- **Aluno:** Visualização de dados acadêmicos

### 📊 Sistema de Notas
- Lançamento de até 4 bimestres
- Cálculo automático de média
- Status: Aprovado/Reprovado (média 6.0)

### 👨‍👩‍👧 Cadastro Rápido de Responsáveis
Ao cadastrar um aluno menor de idade, é possível cadastrar o responsável diretamente no formulário.

### 🎴 CPF Único
Sistema garante que não existam CPFs duplicados no banco de dados.

### 📈 Dashboard Interativo
Cards clicáveis com estatísticas em tempo real.

### 👁️ Visualização de Senha
Ícone de olho no campo de senha para alternar visibilidade.

## 📁 Estrutura do Projeto

```
portal-escolar/
├── painel-adm/          # Painel administrativo
├── painel-aluno/        # Painel do aluno
├── painel-secretaria/   # Painel da secretaria
├── css/                 # Estilos
├── js/                  # Scripts JavaScript
├── img/                 # Imagens
├── vendor/              # Bibliotecas externas
├── index.php            # Página de login
├── autenticar.php       # Autenticação
├── banco_escolar.sql    # Schema do banco de dados
└── README.md            # Este arquivo
```

## 🔒 Segurança

- ✅ Senhas criptografadas com hash
- ✅ Proteção contra SQL Injection (PDO)
- ✅ Validação de sessões
- ✅ Controle de acesso por níveis
- ✅ Sanitização de inputs

## 📝 Guias Disponíveis

- `GUIA_COMPLETO_PAINEL_ALUNO.md` - Painel do Aluno
- `GUIA_SERIE_TURMA.md` - Série e Turma
- `GUIA_ICONE_SENHA.md` - Ícone de senha
- `GUIA_CPF_UNIQUE.md` - CPF único
- `GUIA_IDADE_AUTOMATICA.md` - Cálculo de idade
- `GUIA_CADASTRO_RESPONSAVEL_RAPIDO.md` - Cadastro rápido
- `GUIA_CARDS_CLICAVEIS.md` - Cards clicáveis

## 🐛 Problemas Conhecidos

Nenhum problema crítico no momento.

## 🤝 Contribuindo

Contribuições são bem-vindas! Sinta-se à vontade para:
1. Fazer fork do projeto
2. Criar uma branch para sua feature (`git checkout -b feature/NovaFuncionalidade`)
3. Commit suas mudanças (`git commit -m 'Adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/NovaFuncionalidade`)
5. Abrir um Pull Request

## 📄 Licença

Este projeto é de código aberto e está disponível sob a licença MIT.

## 👨‍💻 Autor

Desenvolvido com ❤️ para facilitar a gestão escolar.

## 📞 Suporte

Para dúvidas ou sugestões, abra uma issue no GitHub.

---

⭐ Se este projeto te ajudou, considere dar uma estrela!
