<?php
class Mahasiswa {
    public $nama;
    private $nim;
    private $matkul;

    public function set($nama, $nim, $matkul) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->matkul = $matkul;
    }

    public function getData()
    {

        return [
            $this->nama,
            $this->nim,
            $this->matkul,
        ];
      }
    }