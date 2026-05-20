<?php
class Curso {
    private $nomeCurso;
    private $cargaHoraria;
    private $professor;
    private $aluno;

    public function __construct($nomeCurso, $cargaHoraria, Professor $professor, Aluno $aluno) {
        $this->nomeCurso = $nomeCurso;
        $this->cargaHoraria = $cargaHoraria;
        $this->professor = $professor;
        $this->aluno = $aluno;
    }

    public function getNomeCurso() {
        return $this->nomeCurso;
    }

    public function getCargaHoraria() {
        return $this->cargaHoraria;
    }

    public function getProfessor() {
        return $this->professor;
    }

    public function getAluno() {
        return $this->aluno;
    }
}
?>
