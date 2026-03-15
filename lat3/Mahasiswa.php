<?php
class Mahasiswa {
    public $umur;
    private $nim;
    private $matkul,$tgl_lahir,$nama;

    public function setData($nama, $nim, $matkul, $tgl_lahir) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->matkul = $matkul;
        $this->tgl_lahir = $tgl_lahir;
        $this->setUmur();
    }

    public function setUmur(){
        $this->umur = date("Y") - substr($this->tgl_lahir, 0, 4);
    }

    public function getData()
    {

        return [
            $this->nama,
            $this->nim,
            $this->matkul,
            $this->tgl_lahir,
            $this->umur,
        ];
      }
    }