@echo off
chcp 65001 >nul
echo.
echo ═══════════════════════════════════════════════════════
echo   🚀 PREPARANDO PROJETO PARA O GITHUB
echo ═══════════════════════════════════════════════════════
echo.
echo ⚠️  Este script vai DELETAR arquivos temporários e sensíveis
echo     que NÃO devem ir para o GitHub.
echo.
echo 📋 Arquivos que serão removidos:
echo    - config.php (contém suas senhas!)
echo    - Arquivos de teste e debug
echo    - Arquivos temporários de atualização
echo.
echo ✅ BACKUP_config.php será MANTIDO (seu backup!)
echo.
pause
echo.
echo 🗑️  Removendo arquivos...
echo.

REM Remover config.php (tem senhas)
if exist config.php (
    del /q config.php
    echo ✅ Removido: config.php
) else (
    echo ⚠️  Não encontrado: config.php
)

REM Remover arquivos de diagnóstico e teste
if exist diagnostico.php (del /q diagnostico.php && echo ✅ Removido: diagnostico.php)
if exist testar_login.php (del /q testar_login.php && echo ✅ Removido: testar_login.php)
if exist teste_final.php (del /q teste_final.php && echo ✅ Removido: teste_final.php)
if exist autenticar_debug.php (del /q autenticar_debug.php && echo ✅ Removido: autenticar_debug.php)
if exist resetar_sistema.php (del /q resetar_sistema.php && echo ✅ Removido: resetar_sistema.php)
if exist solucao_final.php (del /q solucao_final.php && echo ✅ Removido: solucao_final.php)
if exist criar_aluno_agora.php (del /q criar_aluno_agora.php && echo ✅ Removido: criar_aluno_agora.php)

REM Remover scripts de atualização
if exist corrigir_matricula.php (del /q corrigir_matricula.php && echo ✅ Removido: corrigir_matricula.php)
if exist corrigir_senhas_alunos.php (del /q corrigir_senhas_alunos.php && echo ✅ Removido: corrigir_senhas_alunos.php)
if exist atualizar_alunos.php (del /q atualizar_alunos.php && echo ✅ Removido: atualizar_alunos.php)
if exist atualizar_banco.php (del /q atualizar_banco.php && echo ✅ Removido: atualizar_banco.php)
if exist atualizar_matriculas.php (del /q atualizar_matriculas.php && echo ✅ Removido: atualizar_matriculas.php)
if exist adicionar_matricula.php (del /q adicionar_matricula.php && echo ✅ Removido: adicionar_matricula.php)
if exist adicionar_serie_turma.php (del /q adicionar_serie_turma.php && echo ✅ Removido: adicionar_serie_turma.php)
if exist adicionar_unique_cpf.php (del /q adicionar_unique_cpf.php && echo ✅ Removido: adicionar_unique_cpf.php)
if exist adicionar_campo_idade.php (del /q adicionar_campo_idade.php && echo ✅ Removido: adicionar_campo_idade.php)
if exist criar_matricula.php (del /q criar_matricula.php && echo ✅ Removido: criar_matricula.php)
if exist configurar_credenciais.php (del /q configurar_credenciais.php && echo ✅ Removido: configurar_credenciais.php)

echo.
echo ═══════════════════════════════════════════════════════
echo   ✅ ARQUIVOS LIMPOS COM SUCESSO!
echo ═══════════════════════════════════════════════════════
echo.
echo 📋 PRÓXIMOS PASSOS:
echo.
echo 1. Acesse: https://github.com/new
echo 2. Crie um repositório chamado: portal-escolar
echo 3. Clique em "uploading an existing file"
echo 4. Arraste TODOS os arquivos desta pasta
echo 5. Commit: "Primeiro commit - Portal Escolar"
echo 6. Clique em "Commit changes"
echo.
echo 🎉 Seu projeto estará no GitHub!
echo.
echo ⚠️  IMPORTANTE: Guarde seu config.php original!
echo    Você vai precisar dele para usar o sistema localmente.
echo.
pause
