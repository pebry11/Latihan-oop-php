<?php
class MataKuliah
{
    private $kode, $nama_matkul;

    public function setData($kode, $nama_matkul)
    {
        $this->kode = $kode;
        $this->nama_matkul = $nama_matkul;
    }
}