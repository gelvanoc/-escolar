# 🎓 Painel do Aluno - Portal Escolar

## ✅ Sistema Implementado com Sucesso!

O **Painel do Aluno** está pronto e totalmente funcional! Os alunos agora têm acesso a um painel exclusivo onde podem visualizar suas informações acadêmicas.

---

## 🔐 Como o Aluno Faz Login

### Credenciais de Acesso:
- **Login:** Número da matrícula (ex: 20260001)
- **Senha:** Data de nascimento no formato dd/mm/aaaa (ex: 15/03/2005)

### Passos para Login:
1. Acesse: `http://localhost/portal-escolar/`
2. Digite o **número da matrícula** no campo de login
3. Digite a **data de nascimento** no campo de senha
4. Clique em **Entrar**
5. O sistema redirecionará automaticamente para o **Painel do Aluno**

---

## 📋 Funcionalidades do Painel do Aluno

### 🏠 **Home / Dashboard**
O aluno vê ao logar:
- **Turmas Matriculadas** - Quantidade de turmas em que está matriculado
- **Ocorrências** - Número de ocorrências registradas
- **Notícias Ativas** - Quantidade de notícias publicadas
- **Status** - Status de matrícula (Ativo)
- **Últimas Notícias** - Resumo das 3 últimas notícias
- **Minhas Turmas** - Tabela completa com turmas, disciplinas, professores e salas

### 📊 **Boletim / Notas** (Somente Leitura)
O aluno pode visualizar:
- Todas as suas notas por disciplina
- Notas dos 4 bimestres
- Média final calculada automaticamente
- Número de faltas
- Situação (Aprovado, Reprovado, Recuperação, Cursando)
- Legenda com explicação das situações

**Cores da Média:**
- 🟢 Verde: Média ≥ 7,0 (Aprovado)
- 🟡 Amarelo: Média entre 5,0 e 6,9 (Recuperação)
- 🔴 Vermelho: Média < 5,0 (Reprovado)

### 📰 **Notícias** (Somente Leitura)
O aluno pode ver:
- Todas as notícias publicadas pela escola
- Título, descrição completa e imagem (se houver)
- Categoria da notícia (Eventos, Avisos, Comunicados, Geral)
- Data e hora de publicação

### ⚠️ **Ocorrências** (Somente Leitura)
O aluno pode visualizar:
- Histórico completo de suas ocorrências
- Data da ocorrência
- Título e tipo (Indisciplina, Falta de Material, Atraso, Outros)
- Gravidade (Leve, Média, Grave)
- Detalhes completos da ocorrência
- Quem registrou a ocorrência
- Informações explicativas sobre tipos e gravidades

**Cores da Gravidade:**
- 🔵 Azul: Leve (advertência verbal)
- 🟡 Amarelo: Média (advertência escrita)
- 🔴 Vermelho: Grave (suspensão/convocação de responsáveis)

### 📅 **Frequência** (Somente Leitura)
O aluno pode consultar:
- Presença e faltas por turma/disciplina
- Data das aulas
- Justificativas (se houver)
- Percentual de presença

---

## 🔒 Segurança Implementada

✅ **Autenticação Obrigatória**: Só alunos autenticados podem acessar o painel
✅ **Verificação de Nível**: Sistema valida se o usuário é realmente um aluno
✅ **Modo Somente Leitura**: Alunos NÃO podem editar, adicionar ou excluir nenhuma informação
✅ **Proteção de Sessão**: Redirecionamento automático para login se sessão inválida
✅ **Isolamento de Dados**: Cada aluno vê apenas suas próprias informações

---

## 📦 Estrutura de Arquivos Criados/Atualizados

```
painel-aluno/
├── index.php              ← Estrutura principal do painel (ATUALIZADO)
├── home.php              ← Dashboard inicial (ATUALIZADO)
├── boletim.php           ← Página de notas (ATUALIZADO)
├── noticias.php          ← Página de notícias (ATUALIZADO)
├── ocorrencias.php       ← Página de ocorrências (ATUALIZADO)
├── frequencia.php        ← Página de frequência (ATUALIZADO)
└── editar-perfil.php     ← Edição de dados pessoais
```

---

## 🗄️ Tabelas do Banco de Dados

O sistema utiliza as seguintes tabelas:

- **usuarios** - Dados de login e nível de acesso
- **alunos** - Dados pessoais dos alunos
- **notas** - Boletim escolar com notas e situação
- **noticias** - Notícias publicadas pela escola
- **ocorrencias** - Ocorrências disciplinares
- **frequencia** - Controle de presença
- **matriculas** - Vínculo entre alunos e turmas
- **turmas** - Turmas da escola
- **disciplinas** - Disciplinas oferecidas

---

## 🚀 Como Testar

### 1. **Criar um Aluno (se ainda não existe)**
   - Acesse o painel administrativo
   - Vá em **Pessoas > Alunos**
   - Clique em **Novo Aluno**
   - Preencha os dados (Nome, Email, CPF, Data de Nascimento, etc.)
   - Salve o aluno
   - O sistema gerará automaticamente:
     - **Número da matrícula** (ex: 20260001)
     - **Senha** = Data de nascimento

### 2. **Ver as Credenciais do Aluno**
   - Na listagem de alunos, clique no ícone 🏠 (Ver Dados)
   - Um modal abrirá mostrando:
     - Matrícula do aluno
     - **🔐 Credenciais de Acesso ao Sistema:**
       - Login: (número da matrícula)
       - Senha: (data de nascimento dd/mm/aaaa)

### 3. **Fazer Login como Aluno**
   - Faça logout do painel administrativo
   - Na tela de login, use:
     - **Email/Matrícula:** Digite o número da matrícula
     - **Senha:** Digite a data de nascimento (dd/mm/aaaa)
   - O sistema redirecionará para o **Painel do Aluno**

### 4. **Adicionar Dados de Teste**
   Para que o aluno veja informações no painel:

   **a) Criar Notícias:**
   - Painel Admin > Comunicação > Notícias
   - Adicione notícias e marque como "Ativo: Sim"

   **b) Lançar Notas:**
   - Painel Admin > Acadêmico > Notas / Boletim
   - Selecione o aluno e lance as notas

   **c) Registrar Ocorrências (opcional):**
   - Painel Admin > Comunicação > Ocorrências
   - Adicione ocorrências para o aluno

   **d) Vincular Aluno a Turmas:**
   - Execute o script: `http://localhost/portal-escolar/atualizar_matriculas.php`
   - Isso criará a tabela `matriculas`
   - No painel admin, você poderá então matricular alunos em turmas

---

## ⚙️ Scripts de Atualização Criados

1. **atualizar_banco.php** - Cria tabelas: notas, noticias, ocorrencias, frequencia
2. **atualizar_alunos.php** - Adiciona coluna matrícula nas tabelas alunos e usuarios
3. **atualizar_matriculas.php** - Cria tabela de matrículas (vincular alunos às turmas)

---

## 🎨 Design e Interface

- ✅ Interface moderna com Bootstrap (SB Admin 2)
- ✅ Cores primárias: Azul (#4e73df) para destaque
- ✅ Ícones intuitivos do FontAwesome
- ✅ Tabelas responsivas com DataTables
- ✅ Cards informativos coloridos
- ✅ Badges de status com cores semânticas
- ✅ Modais para detalhes expandidos

---

## 📱 Responsividade

O painel é **totalmente responsivo** e funciona em:
- 💻 Desktops
- 📱 Tablets
- 📱 Smartphones

---

## 🎯 Próximos Passos (Opcional)

Se quiser expandir o sistema no futuro, você pode:
- Adicionar página de **mensagens** entre aluno e escola
- Implementar **notificações push** para novas notas/ocorrências
- Criar área de **download de materiais didáticos**
- Adicionar **calendário de provas e eventos**
- Implementar **chat com professores**

---

## 📞 Suporte

Em caso de dúvidas ou problemas:
1. Verifique se todas as tabelas foram criadas (execute os scripts de atualização)
2. Confirme que a matrícula e senha estão corretas
3. Verifique se o aluno foi cadastrado corretamente
4. Certifique-se de que o servidor Apache e MySQL estão rodando

---

**🎉 O Painel do Aluno está 100% funcional e pronto para uso!**

*Desenvolvido com ❤️ para o Portal Escolar*
