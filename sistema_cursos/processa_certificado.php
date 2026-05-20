
  <?php

require_once "classes/Aluno.php";
require_once "classes/Professor.php";
require_once "classes/Curso.php";
require_once "fpdf/fpdf.php";

if ($_POST) {

    $nomeAluno = $_POST["nome_aluno"];
    $documentoAluno = $_POST["documento_aluno"];
    $nomeCurso = $_POST["nome_curso"];
    $cargaHoraria = $_POST["carga_horaria"];
    $nomeProfessor = $_POST["nome_professor"];
    $especialidadeProfessor = $_POST["especialidade_professor"];

    $alunoObjeto = new Aluno($nomeAluno, $documentoAluno);
    $professorObjeto = new Professor($nomeProfessor, $especialidadeProfessor);
    $cursoObjeto = new Curso(
        $nomeCurso,
        $cargaHoraria,
        $professorObjeto,
        $alunoObjeto
    );


    $pdf = new FPDF("L", "mm", "A4");
    $pdf->AddPage();


    $pdf->Image("moldura.png", 0, 0, 297, 210);


    $pdf->SetY(50);

    $pdf->SetFont("Arial", "B", 30);
    $pdf->SetTextColor(15, 32, 39);

    $pdf->Cell(
        0,
        15,
        utf8_decode("CERTIFICADO DE CONCLUSÃO"),
        0,
        1,
        "C"
    );

    $pdf->Ln(20);

    $pdf->SetLeftMargin(30);
    $pdf->SetRightMargin(30);

    $pdf->SetFont("Arial", "", 18);
    $pdf->SetTextColor(40, 40, 40);

    $texto = "Certificamos que o(a) estudante " .
        strtoupper($cursoObjeto->getAluno()->getNome()) .

        ", portador(a) do CPF " .
        $cursoObjeto->getAluno()->getDocumentoIdentity() .

        ", concluiu com sucesso o curso de " .
        $cursoObjeto->getNomeCurso() .

        ", possuindo carga horária total de " .
        $cursoObjeto->getCargaHoraria() .

        " horas.";

    $pdf->MultiCell(
        0,
        13,
        utf8_decode($texto),
        0,
        "C"
    );

    $pdf->Ln(16);

    $pdf->SetFont("Arial", "I", 15);
    $pdf->SetTextColor(32, 58, 67);

    $textoProfessor = "Curso ministrado por " .
        $cursoObjeto->getProfessor()->getNome() .

        " - Especialista em " .
        $cursoObjeto->getProfessor()->getEspecialidade();

    $pdf->Cell(
        0,
        10,
        utf8_decode($textoProfessor),
        0,
        1,
        "C"
    );

    $pdf->Ln(10);

    $pdf->SetFont("Arial", "", 13);

    $dataAtual = date("d/m/Y");

    $pdf->Cell(
        0,
        10,
        utf8_decode("Emitido em: $dataAtual"),
        0,
        1,
        "C"
    );

    $pdf->Ln(7);

    $pdf->Cell(
        0,
        10,
        "_______________________________",
        0,
        1,
        "C"
    );

    $pdf->SetFont("Arial", "B", 12);

    $pdf->Cell(
        0,
        2,
        utf8_decode("Assinatura do Responsável"),
        0,
        1,
        "C"
    );

    $pdf->Output("I", "certificado.pdf");

    exit;
}

?>