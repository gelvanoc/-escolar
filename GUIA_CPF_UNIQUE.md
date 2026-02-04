# 🔒 CPF COMO CAMPO ÚNICO (UNIQUE)

## ✅ O QUE FOI IMPLEMENTADO:

### 1. **Constraint UNIQUE Adicionada**
- Todas as tabelas com campo `cpf` agora têm a constraint UNIQUE
- Isso impede que o mesmo CPF seja cadastrado mais de uma vez na mesma tabela

### 2. **Tabelas Afetadas:**
- ✅ `usuarios`
- ✅ `alunos`
- ✅ `professores`
- ✅ `responsaveis`
- ✅ `secretarios`
- ✅ `tesoureiros`

---

## 🚀 COMO APLICAR NO SEU BANCO:

### **OPÇÃO 1: Script Automático (RECOMENDADO)**

Execute no navegador:
```
http://localhost/portal-escolar/adicionar_unique_cpf.php
```

Este script vai:
- ✅ Verificar todas as tabelas
- ✅ Adicionar UNIQUE KEY automaticamente
- ✅ Identificar CPFs duplicados (se houver)
- ✅ Mostrar relatório completo

---

### **OPÇÃO 2: SQL Manual (phpMyAdmin)**

Se preferir fazer manualmente, execute estes comandos no phpMyAdmin:

```sql
-- Tabela usuarios
ALTER TABLE usuarios ADD UNIQUE KEY `cpf` (`cpf`);

-- Tabela alunos (se não tiver)
ALTER TABLE alunos ADD UNIQUE KEY `cpf` (`cpf`);

-- Tabela professores (se não tiver)
ALTER TABLE professores ADD UNIQUE KEY `cpf` (`cpf`);

-- Tabela responsaveis (se não tiver)
ALTER TABLE responsaveis ADD UNIQUE KEY `cpf` (`cpf`);

-- Tabela secretarios (se não tiver)
ALTER TABLE secretarios ADD UNIQUE KEY `cpf` (`cpf`);

-- Tabela tesoureiros (se não tiver)
ALTER TABLE tesoureiros ADD UNIQUE KEY `cpf` (`cpf`);
```

---

## 📋 ARQUIVOS ATUALIZADOS:

1. ✅ `banco_escolar.sql` - Schema atualizado
2. ✅ `instalar.php` - Script de instalação atualizado
3. ✅ `adicionar_unique_cpf.php` - Script para adicionar UNIQUE (NOVO)

---

## ⚠️ ATENÇÃO - CPFs DUPLICADOS:

Se você já tem CPFs duplicados no banco, o script vai:
- ❌ **Não conseguir** adicionar a constraint UNIQUE
- 📋 **Listar** todos os CPFs duplicados
- 💡 **Sugerir** que você corrija manualmente

### **Como Corrigir CPFs Duplicados:**

1. Execute o script `adicionar_unique_cpf.php`
2. Veja a lista de CPFs duplicados
3. Acesse phpMyAdmin
4. Encontre os registros duplicados
5. Corrija ou exclua os duplicados
6. Execute o script novamente

---

## 💡 BENEFÍCIOS:

✅ **Integridade de Dados**: Garante que cada CPF é único
✅ **Previne Erros**: Evita cadastros duplicados
✅ **Segurança**: Melhora a confiabilidade do sistema
✅ **Padrão SQL**: Usa constraint nativa do MySQL

---

## 🔍 COMO FUNCIONA:

### **Antes (SEM UNIQUE):**
```
Alunos:
- João Silva - CPF: 123.456.789-00
- Maria Silva - CPF: 123.456.789-00  ❌ DUPLICADO!
```

### **Depois (COM UNIQUE):**
```
Tentativa de cadastrar:
- João Silva - CPF: 123.456.789-00  ✅ OK
- Maria Silva - CPF: 123.456.789-00  ❌ ERRO: CPF já existe!
```

---

## 🧪 TESTE:

1. Execute: `http://localhost/portal-escolar/adicionar_unique_cpf.php`
2. Veja o relatório
3. Tente cadastrar um aluno com CPF existente
4. Vai aparecer erro: "O CPF já está Cadastrado!"

---

## 📊 VERIFICAR SE JÁ TEM UNIQUE:

Execute no phpMyAdmin:

```sql
SHOW INDEXES FROM usuarios WHERE Column_name = 'cpf';
```

Se retornar linhas, o UNIQUE já está configurado! ✅

---

**Pronto! Agora o CPF é único em todas as tabelas! 🔒✨**
