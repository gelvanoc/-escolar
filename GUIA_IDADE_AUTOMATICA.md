# 🎂 CÁLCULO AUTOMÁTICO DE IDADE

## ✅ O QUE FOI IMPLEMENTADO:

### 1. **Campo IDADE Adicionado**
- Campo `idade` adicionado na tabela `alunos`
- Calculado automaticamente ao digitar a data de nascimento
- Atualizado automaticamente ao editar

### 2. **Cálculo Automático:**
- ✅ **JavaScript no Frontend**: Calcula idade em tempo real ao digitar a data
- ✅ **PHP no Backend**: Calcula idade ao salvar no banco de dados
- ✅ **Precisão**: Considera se já fez aniversário no ano atual

### 3. **Onde Funciona:**
- ✅ Painel Administrativo (`painel-adm/alunos.php`)
- ✅ Painel Secretaria (`painel-secretaria/alunos.php`)
- ✅ Ao cadastrar novo aluno
- ✅ Ao editar aluno existente

---

## 🚀 COMO APLICAR NO SEU BANCO:

### **PASSO 1: Adicionar Campo IDADE**

Execute este script (apenas UMA vez):
```
http://localhost/portal-escolar/adicionar_campo_idade.php
```

Este script vai:
- ✅ Adicionar coluna `idade` na tabela `alunos`
- ✅ Calcular idade para alunos já cadastrados
- ✅ Mostrar relatório completo

---

### **PASSO 2: Testar o Sistema**

1. Acesse o painel administrativo
2. Vá em **Pessoas > Alunos**
3. Clique em **Novo**
4. Preencha os dados
5. **Digite uma data de nascimento**
6. 👁️ **Veja a idade aparecer automaticamente!**

---

## 💡 COMO FUNCIONA:

### **Frontend (JavaScript):**

```javascript
// Quando você digita a data de nascimento
function calcularIdade() {
    var dataNasc = document.getElementById('data_nasc').value;
    
    if (dataNasc) {
        var hoje = new Date();
        var nascimento = new Date(dataNasc);
        
        var idade = hoje.getFullYear() - nascimento.getFullYear();
        var mes = hoje.getMonth() - nascimento.getMonth();
        
        // Ajusta se ainda não fez aniversário
        if (mes < 0 || (mes === 0 && hoje.getDate() < nascimento.getDate())) {
            idade--;
        }
        
        document.getElementById('idade').value = idade;
    }
}
```

### **Backend (PHP):**

```php
// Ao salvar no banco
$idade = date_diff(date_create($data_nasc), date_create('now'))->y;

// Salva no banco
$res = $pdo->prepare("INSERT INTO alunos SET ... idade = :idade ...");
$res->bindValue(":idade", $idade);
```

---

## 📋 ARQUIVOS ATUALIZADOS:

1. ✅ `banco_escolar.sql` - Tabela `alunos` com campo `idade`
2. ✅ `instalar.php` - Script de instalação atualizado
3. ✅ `adicionar_campo_idade.php` - Script para adicionar campo (NOVO)
4. ✅ `painel-adm/alunos.php` - Formulário com campo idade e JavaScript
5. ✅ `painel-adm/alunos/inserir.php` - Salva idade calculada
6. ✅ `painel-secretaria/alunos.php` - Formulário com campo idade e JavaScript
7. ✅ `painel-secretaria/alunos/inserir.php` - Salva idade calculada

---

## 🎯 EXEMPLOS DE USO:

### **Exemplo 1: Cadastrar Novo Aluno**

1. Data de Nascimento: `15/03/2005`
2. **Idade calculada automaticamente:** `20 anos` (ou 21, depende da data atual)
3. Campo idade é **readonly** (não pode editar manualmente)
4. Ao salvar, a idade é gravada no banco

### **Exemplo 2: Editar Aluno Existente**

1. Abre o formulário de edição
2. **Idade é calculada automaticamente** ao carregar
3. Se mudar a data de nascimento, **idade atualiza na hora**
4. Ao salvar, nova idade é gravada

---

## 🔍 CAMPO IDADE NO FORMULÁRIO:

### **Características:**

- 📌 **Campo readonly**: Não pode ser editado manualmente
- 🎨 **Fundo cinza**: Visual indica que é automático
- ⚡ **Atualização instantânea**: Muda ao digitar a data
- 💾 **Salvo no banco**: Valor é persistido

### **Layout:**

```
┌────────────────────┬─────────┬──────────────────────┐
│ Data Nascimento    │ Idade   │ CPF Responsável      │
│ [15/03/2005]       │ [20]    │ [123.456.789-00]     │
│                    │ (auto)  │                      │
└────────────────────┴─────────┴──────────────────────┘
```

---

## ⚠️ IMPORTANTE:

### **Validação de Menor de Idade:**

O sistema já valida se o aluno é menor de 18 anos:
- ✅ Se for menor: **Exige CPF do Responsável**
- ✅ Se for maior: CPF do Responsável é opcional

Esta validação **continua funcionando normalmente!**

---

## 🧪 TESTE COMPLETO:

### **Teste 1: Aluno Menor de Idade**
1. Data Nasc: `01/01/2010`
2. Idade calculada: `16 anos`
3. Tente salvar **sem** CPF do responsável
4. ❌ **Erro:** "O Aluno é menor de Idade, Preencha o CPF do Responsável!"

### **Teste 2: Aluno Maior de Idade**
1. Data Nasc: `01/01/2000`
2. Idade calculada: `26 anos`
3. Pode salvar **sem** CPF do responsável
4. ✅ **Sucesso!**

### **Teste 3: Aniversário Pendente**
1. Data Nasc: `15/12/2005`
2. Data Atual: `01/02/2026`
3. Idade calculada: `20 anos` ✅
4. (Fez aniversário em dezembro de 2025)

### **Teste 4: Aniversário Futuro**
1. Data Nasc: `15/06/2006`
2. Data Atual: `01/02/2026`
3. Idade calculada: `19 anos` ✅
4. (Fará 20 anos em junho de 2026)

---

## 📊 VERIFICAR NO BANCO:

Execute no phpMyAdmin:

```sql
SELECT nome, data_nascimento, idade FROM alunos;
```

Você verá:

| nome          | data_nascimento | idade |
|---------------|-----------------|-------|
| João Silva    | 2005-03-15      | 20    |
| Maria Santos  | 2010-08-20      | 15    |

---

## 🔄 ATUALIZAR IDADES EXISTENTES:

Se você já tem alunos cadastrados, o script `adicionar_campo_idade.php` vai:

1. ✅ Adicionar coluna `idade`
2. ✅ Calcular idade para TODOS os alunos existentes
3. ✅ Atualizar automaticamente

**SQL usado:**
```sql
UPDATE alunos 
SET idade = TIMESTAMPDIFF(YEAR, data_nascimento, CURDATE()) 
WHERE data_nascimento IS NOT NULL;
```

---

**Pronto! Agora a idade é calculada automaticamente! 🎂✨**

## 🎯 RESUMO RÁPIDO:

1. ✅ Execute: `adicionar_campo_idade.php`
2. ✅ Acesse: Painel > Alunos > Novo
3. ✅ Digite a data de nascimento
4. ✅ Veja a idade aparecer automaticamente
5. ✅ Salve o aluno

**É automático! Você não precisa fazer nada! 🚀**
