<!DOCTYPE html>
<html lang="pt-br">
<head>
  
    <title>Gestão de Cursos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 500px;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            border: 2px solid #d4af37;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        h2 { 
            text-align: center; 
            color: #0f2027; 
            margin-bottom: 25px;
            font-size: 1.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        label { 
            font-weight: bold; 
            display: block; 
            margin-top: 12px; 
            color: #203a43;
            font-size: 0.9rem;
        }
        input { 
            width: 100%; 
            padding: 12px; 
            margin-top: 5px; 
            border: 1px solid #ccc; 
            border-radius: 6px; 
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s ease;
        }
        input:focus {
            border-color: #d4af37;
            box-shadow: 0 0 8px rgba(212, 175, 55, 0.4);
        }
        button { 
            width: 100%; 
            padding: 14px; 
            background: linear-gradient(135deg, #d4af37, #aa7c11);
            color: #ffffff; 
            border: none; 
            border-radius: 6px; 
            margin-top: 25px; 
            font-size: 1rem;
            font-weight: bold; 
            text-transform: uppercase;
            cursor: pointer; 
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
            transition: all 0.3s ease;
        }
        button:hover { 
            background: linear-gradient(135deg, #f3e5ab, #d4af37);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Emissão de Certificado</h2>
    <form action="processa_certificado.php" method="POST">
        
        <label>Nome do Aluno:</label>
        <input type="text" name="nome_aluno" required placeholder="Digite o nome do estudante">

         <label>CPF:</label>
       <input type="text" name="documento_aluno" 
       
       maxlength="14" 

       placeholder="000.000.000-00"required>

        <label>Nome do Curso:</label>
        <input type="text" name="nome_curso" required placeholder="Nome completo do treinamento">

        <label>Carga Horária (Horas):</label>
        <input type="number" name="carga_horaria" required placeholder="Quantidade de horas totais">

        <label>Nome do Professor:</label>
        <input type="text" name="nome_professor" required placeholder="Nome do docente instrutor">

        <label>Especialidade do Professor:</label>
        <input type="text" name="especialidade_professor" required placeholder="Área de atuação profissional">

        <button type="submit">Gerar Certificado em PDF</button>
    </form>

</div>

</body>
</html>
