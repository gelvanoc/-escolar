# 🎓 PORTAL ESCOLAR - PAINEL DO ALUNO
## Guia de Uso Completo

---

## 📋 ÍNDICE
1. [Atualização do Banco de Dados](#1-atualização-do-banco-de-dados)
2. [Como Acessar](#2-como-acessar-o-painel-do-aluno)
3. [Funcionalidades](#3-funcionalidades-disponíveis)
4. [Criar Aluno de Teste](#4-criar-aluno-de-teste)
5. [Estrutura Criada](#5-estrutura-criada)

---

## 1. ATUALIZAÇÃO DO BANCO DE DADOS

**PASSO 1:** Acesse no navegador:
```
http://localhost/portal-escolar/atualizar_banco.php
```

Este script irá criar automaticamente as tabelas:
- ✅ `notas` - Para o boletim escolar
- ✅ `noticias` - Para notícias da escola
- ✅ `ocorrencias` - Para registros disciplinares
- ✅ `frequencia` - Para controle de presença
- ✅ Inserirá 3 notícias de exemplo

---

## 2. COMO ACESSAR O PAINEL DO ALUNO

### Opção A: Criar um Aluno Manualmente

1. **Acesse como Admin:**
   - URL: `http://localhost/portal-escolar/`
   - Email: `hvfadvocacia@gmail.com`
   - Senha: `123`

2. **Vá para Painel Secretaria** (ou crie um secretário primeiro no painel admin)

3. **Cadastre um Aluno:**
   - Painel Secretaria → Alunos → Novo Aluno
   - Preencha os dados (nome, CPF, email, etc.)
   - A senha padrão será `123`

4. **Faça logout e entre como aluno:**
   - Use o email e CPF cadastrados
   - Senha: `123`
   - Será redirecionado para: `http://localhost/portal-escolar/painel-aluno/`

---

## 3. FUNCIONALIDADES DISPONÍVEIS

### 🏠 HOME (Dashboard)
- Resumo geral do aluno
- Total de turmas matriculadas
- Número de ocorrências
- Notícias recentes
- Lista de turmas ativas

### 📊 BOLETIM / NOTAS
- Visualizar notas por disciplina
- 4 bimestres (nota1, nota2, nota3, nota4)
- Média final calculada
- Total de faltas por disciplina
- Situação: Aprovado, Reprovado, Recuperação, Cursando
- Legendas explicativas

### 📰 NOTÍCIAS
- Visualizar todas as notícias ativas da escola
- Categorias: Geral, Eventos, Avisos, Comunicados
- Data de publicação
- Imagens (se houver)
- Descrição completa

### ⚠️ OCORRÊNCIAS
- Histórico completo de ocorrências do aluno
- Tipos: Indisciplina, Falta de Material, Atraso, Outros
- Gravidade: Leve, Média, Grave
- Detalhes completos em modal
- Nome do funcionário que registrou
- Informações sobre cada tipo de ocorrência

### 📅 FREQUÊNCIA
- Resumo por disciplina (% de presença)
- Cards coloridos:
  - Verde: ≥75% (regular)
  - Amarelo: 60-74% (atenção)
  - Vermelho: <60% (risco)
- Histórico detalhado dia a dia
- Justificativas de faltas
- Avisos sobre frequência mínima

### 👤 EDITAR PERFIL
- Alterar nome
- Alterar email
- Alterar senha
- CPF não pode ser alterado

---

## 4. CRIAR ALUNO DE TESTE

Execute este SQL no phpMyAdmin para criar um aluno de teste:

```sql
-- Inserir aluno de teste
INSERT INTO alunos (nome, cpf, email, telefone, endereco, sexo, data_nascimento, data_cadastro, foto) 
VALUES ('João Silva', '111.111.111-11', 'joao@email.com', '(31)99999-9999', 'Rua Teste, 123', 'M', '2005-05-15', CURDATE(), 'sem-foto.jpg');

-- Criar usuário para o aluno
INSERT INTO usuarios (nome, cpf, email, senha, nivel) 
VALUES ('João Silva', '111.111.111-11', 'joao@email.com', '123', 'aluno');

-- Criar uma disciplina de exemplo
INSERT INTO disciplinas (nome, descricao, carga_horaria) 
VALUES ('Matemática', 'Disciplina de Matemática', 80);

-- Criar uma sala de exemplo
INSERT INTO salas (nome, capacidade) 
VALUES ('Sala 101', 30);

-- Criar uma turma de exemplo (ajuste os IDs conforme necessário)
INSERT INTO turmas (nome, ano, turno, vagas) 
VALUES ('9º Ano A', '2026', 'Manhã', 30);

-- Matricular o aluno (ajuste os IDs)
INSERT INTO matriculas (aluno, turma, data_matricula, status) 
VALUES (1, 1, CURDATE(), 'Ativo');

-- Inserir algumas notas de exemplo
INSERT INTO notas (aluno, disciplina, turma, nota1, nota2, nota3, nota4, media, faltas, situacao, periodo, ano) 
VALUES (1, 1, 1, 8.5, 7.0, 9.0, 8.0, 8.1, 2, 'Cursando', '1º Semestre', '2026');

-- Inserir algumas ocorrências de exemplo
INSERT INTO ocorrencias (aluno, titulo, descricao, tipo, gravidade, data_ocorrencia) 
VALUES (1, 'Esqueceu o material', 'Aluno esqueceu o livro de matemática', 'Falta de Material', 'Leve', CURDATE());

-- Inserir registros de frequência
INSERT INTO frequencia (aluno, turma, disciplina, data_aula, presente) 
VALUES 
(1, 1, 1, '2026-01-20', 'Sim'),
(1, 1, 1, '2026-01-21', 'Sim'),
(1, 1, 1, '2026-01-22', 'Não'),
(1, 1, 1, '2026-01-23', 'Sim');
```

**Depois, faça login com:**
- Email: `joao@email.com`
- Senha: `123`

---

## 5. ESTRUTURA CRIADA

### Arquivos do Painel do Aluno:
```
painel-aluno/
├── index.php           # Layout principal do painel
├── home.php           # Dashboard inicial
├── boletim.php        # Página de notas
├── noticias.php       # Página de notícias
├── ocorrencias.php    # Página de ocorrências
├── frequencia.php     # Página de frequência
└── editar-perfil.php  # Script para editar perfil
```

### Tabelas do Banco:
- `notas` - Armazena notas dos alunos
- `noticias` - Notícias da escola
- `ocorrencias` - Registros disciplinares
- `frequencia` - Controle de presença
- `matriculas` - Matrículas dos alunos

### Cores e Badges:
- **Verde** = Aprovado / Presente / Regular
- **Amarelo** = Atenção / Recuperação
- **Vermelho** = Reprovado / Falta / Grave
- **Azul** = Informação / Eventos
- **Cinza** = Cursando / Neutro

---

## 🎯 PRÓXIMOS PASSOS

1. ✅ Execute `atualizar_banco.php` para criar as tabelas
2. ✅ Crie um aluno no painel secretaria (ou use o SQL acima)
3. ✅ Faça login como aluno
4. ✅ Explore todas as funcionalidades!

---

## 🔐 CREDENCIAIS PADRÃO

**Admin:**
- Email: `hvfadvocacia@gmail.com`
- Senha: `123`

**Aluno Teste (se usar o SQL acima):**
- Email: `joao@email.com`
- Senha: `123`

---

## 📞 SUPORTE

Em caso de dúvidas:
- Verifique se o XAMPP está rodando (Apache + MySQL)
- Verifique se o banco 'escolar' foi criado
- Verifique se as tabelas foram criadas com `atualizar_banco.php`
- Confira se o aluno foi cadastrado corretamente

---

**Desenvolvido para Portal Escolar - 2026**
