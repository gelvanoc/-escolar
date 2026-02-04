# 📦 Como Colocar o Portal Escolar no GitHub

Este guia mostra **passo a passo** como colocar seu projeto no GitHub.

---

## 📋 **PRÉ-REQUISITOS**

### 1️⃣ **Ter Git Instalado**
```bash
# Verificar se o Git está instalado
git --version
```

Se não estiver instalado:
- **Windows:** Baixe em [git-scm.com](https://git-scm.com/download/win)
- **Mac:** `brew install git`
- **Linux:** `sudo apt install git`

### 2️⃣ **Ter Conta no GitHub**
- Acesse: [github.com](https://github.com)
- Crie uma conta gratuita (se não tiver)

---

## 🚀 **PASSO A PASSO COMPLETO**

### **ETAPA 1: Preparar Arquivos Locais**

#### 1.1 - Abrir Terminal/PowerShell
- Navegue até a pasta do projeto:
```bash
cd C:\xampp\htdocs\portal-escolar
```

#### 1.2 - Verificar se Git está inicializado
```bash
git status
```

Se aparecer erro, inicialize:
```bash
git init
```

---

### **ETAPA 2: Criar Repositório no GitHub**

#### 2.1 - Acessar GitHub
1. Faça login em [github.com](https://github.com)
2. Clique no **+** (canto superior direito)
3. Selecione **"New repository"**

#### 2.2 - Configurar Repositório
- **Repository name:** `portal-escolar`
- **Description:** "Sistema de gestão escolar completo"
- **Visibility:** 
  - 🔒 **Private** (recomendado - só você vê)
  - 🌐 **Public** (todos podem ver)
- **NÃO MARQUE:**
  - ❌ Add a README file
  - ❌ Add .gitignore
  - ❌ Choose a license

#### 2.3 - Criar Repositório
- Clique em **"Create repository"**
- 📌 **Copie a URL** que aparece (exemplo: `https://github.com/SEU_USUARIO/portal-escolar.git`)

---

### **ETAPA 3: Configurar Git Local (Primeira Vez)**

Se é a **primeira vez** usando Git neste computador:

```bash
# Configure seu nome
git config --global user.name "Seu Nome"

# Configure seu email (mesmo do GitHub)
git config --global user.email "seu@email.com"
```

---

### **ETAPA 4: Adicionar Arquivos ao Git**

#### 4.1 - Verificar Status
```bash
git status
```
Você verá todos os arquivos em vermelho (não rastreados).

#### 4.2 - Adicionar Todos os Arquivos
```bash
git add .
```
O ponto `.` adiciona TODOS os arquivos.

#### 4.3 - Verificar Novamente
```bash
git status
```
Agora os arquivos devem estar em verde (prontos para commit).

---

### **ETAPA 5: Fazer Commit**

```bash
git commit -m "Primeiro commit - Portal Escolar completo"
```

---

### **ETAPA 6: Conectar ao GitHub**

#### 6.1 - Adicionar Repositório Remoto
```bash
git remote add origin https://github.com/SEU_USUARIO/portal-escolar.git
```
⚠️ **Substitua `SEU_USUARIO`** pelo seu nome de usuário do GitHub!

#### 6.2 - Verificar Conexão
```bash
git remote -v
```

---

### **ETAPA 7: Enviar Arquivos para GitHub**

#### 7.1 - Renomear Branch (se necessário)
```bash
git branch -M main
```

#### 7.2 - Fazer Push (Enviar)
```bash
git push -u origin main
```

#### 7.3 - Autenticação
O GitHub vai pedir autenticação:

**Opção 1: Token de Acesso Pessoal (Recomendado)**
1. Acesse: [github.com/settings/tokens](https://github.com/settings/tokens)
2. Clique em **"Generate new token"** > **"Classic"**
3. Marque: `repo` (acesso total aos repositórios)
4. Gere e **copie o token**
5. No terminal, quando pedir:
   - **Username:** seu_usuario
   - **Password:** cole o token (não aparece ao digitar)

**Opção 2: GitHub CLI**
```bash
gh auth login
```

---

### **ETAPA 8: Verificar no GitHub**

1. Acesse: `https://github.com/SEU_USUARIO/portal-escolar`
2. ✅ Você deve ver todos os arquivos!

---

## 🔄 **ATUALIZAÇÕES FUTURAS**

Sempre que fizer alterações:

### 1️⃣ Ver o que mudou
```bash
git status
```

### 2️⃣ Adicionar mudanças
```bash
# Adicionar arquivo específico
git add nome-do-arquivo.php

# OU adicionar tudo
git add .
```

### 3️⃣ Fazer commit
```bash
git commit -m "Descrição do que foi alterado"
```

### 4️⃣ Enviar para GitHub
```bash
git push
```

---

## 📂 **ARQUIVOS QUE NÃO VÃO PARA O GITHUB**

O arquivo `.gitignore` já está configurado para **NÃO enviar**:

✅ **Protegidos (não vão):**
- `config.php` (suas credenciais)
- `conexao.php` (dados sensíveis)
- Arquivos de teste (`diagnostico.php`, `testar_login.php`, etc.)
- Fotos de alunos e professores
- Arquivos temporários

✅ **Enviados (vão):**
- Todo o código PHP
- CSS, JavaScript
- Imagens padrão (sem-foto.jpg, logo.png)
- Guias e documentação
- `config.example.php` (exemplo de configuração)
- `banco_escolar.sql` (estrutura do banco)

---

## 🎯 **COMANDOS RÁPIDOS**

```bash
# Ver status
git status

# Adicionar tudo
git add .

# Commit
git commit -m "Mensagem"

# Enviar
git push

# Baixar mudanças
git pull

# Ver histórico
git log

# Ver diferenças
git diff
```

---

## 🔧 **RESOLVER PROBLEMAS COMUNS**

### ❌ **Erro: "Please tell me who you are"**
```bash
git config --global user.email "seu@email.com"
git config --global user.name "Seu Nome"
```

### ❌ **Erro: "failed to push some refs"**
```bash
git pull origin main --rebase
git push
```

### ❌ **Erro: "Authentication failed"**
- Use um **Personal Access Token** ao invés da senha
- Gere em: [github.com/settings/tokens](https://github.com/settings/tokens)

### ❌ **Esqueci de adicionar .gitignore antes**
```bash
git rm -r --cached .
git add .
git commit -m "Atualiza .gitignore"
git push
```

---

## 📖 **EXEMPLO COMPLETO**

```bash
# 1. Navegue até a pasta
cd C:\xampp\htdocs\portal-escolar

# 2. Inicialize Git (se não estiver)
git init

# 3. Configure seu nome/email (primeira vez)
git config --global user.name "João Silva"
git config --global user.email "joao@email.com"

# 4. Adicione todos os arquivos
git add .

# 5. Faça o primeiro commit
git commit -m "Primeiro commit - Portal Escolar"

# 6. Conecte ao GitHub
git remote add origin https://github.com/joaosilva/portal-escolar.git

# 7. Envie os arquivos
git branch -M main
git push -u origin main
```

---

## 🎉 **PRONTO!**

Seu projeto está no GitHub! 🚀

### **Benefícios:**
- ✅ Backup seguro na nuvem
- ✅ Controle de versões
- ✅ Histórico de mudanças
- ✅ Colaboração com outras pessoas
- ✅ Portfolio profissional

### **Próximos Passos:**
- 📝 Personalize o `README.md`
- 🏷️ Adicione tags ao repositório
- ⭐ Deixe público (se quiser) para seu portfolio
- 🔗 Compartilhe o link com outros

---

## 📞 **Dúvidas?**

- **Documentação Git:** [git-scm.com/doc](https://git-scm.com/doc)
- **Guias GitHub:** [docs.github.com](https://docs.github.com)

---

**Desenvolvido com ❤️ para facilitar o uso do Git!**
