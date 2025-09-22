<?php
class kelas{
    protected Mahasiswa $mahasiswa;
    protected $ruangKelas;

    public function __construct($ruangKelas, mahasiswa $mahasiswa){
        $this->ruangKelas = $ruangKelas;
        $this->mahasiswa = $mahasiswa;
    }

    public function setRuangKelas($ruangKelas){
        $this->ruangKelas = $ruangKelas;
    }
    public function getRuangKelas(){
        return $this->ruangKelas;
    }
    public function setMahasiswa(Mahasiswa $mhs){
        $this->mahasiswa = $mhs;
    }
    public function getMahasiswa(){
        return $this->mahasiswa;
    }

    public function tampilkanKelas(){
        echo "Ruang Kelas : ".$this->ruangKelas."<br>";
        echo "Mahasiswa   :<br>";
        $this->mahasiswa->tampilkanData();
    }
}

?>