<?php
require_once "mahasiswa.php";

class MhsBeasiswa extends mahasiswa{
    private $ipk, $jenisBeasiswa;
    public function __construct($id = null, $nama = null, $nim = null, $jurusan = null, $email = null, $foto = null, $ipk = null, $jenisBeasiswa){
        parent::__construct($id, $nama, $nim, $jurusan, $email, $foto);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }
    public function setIpk($ipk){
        $this->ipk = $ipk;
    }
    public function getIpk(){
        return $this->ipk;
    }
    public function setJenisBeasiswa($jenisBeasiswa){
        $this->jenisBeasiswa = $jenisBeasiswa;
    }
    public function getJenisBeasiswa(){
        return $this->jenisBeasiswa;
    }
    public function tampilkanData(){
        echo "IPK           : ".$this->ipk."<br>";
        echo "Jenis Beasiswa: ".$this->jenisBeasiswa."<br>";
    }
}
?>