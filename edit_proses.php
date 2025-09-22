<?php
include 'sambungan.php';

    $sql = "UPDATE syarikat SET 
                email='$email',
                nama_syarikat='$nama',
                tempoh_lesen_cidb='$tempoh_lesen_cidb',
                lesen_ppk='$lesen_ppk',
                lesen_spkk='$lesen_spkk',
                lesen_stb='$lesen_stb',
                gred='$gred',
                kategori_b='$kategori_b',
                kategori_ce='$kategori_ce',
                lesen_ssm_tempoh='$lesen_ssm_tempoh',
                lesen_ssm='$lesen_ssm',
                nama_pegawai='$nama_pegawai',
                telefon_pejabat='$telefon_pejabat',
                telefon_peribadi_1='$telefon_peribadi_1',
                telefon_peribadi_2='$telefon_peribadi_2',
                alamat_berdaftar='$alamat_berdaftar',
                alamat_surat='$alamat_surat',
                nama_bank='$nama_bank',
                no_akaun_bank='$no_akaun_bank',
                salinan_bank='$salinan_bank'
            WHERE id='$id'";

    if ($sambungan->query($sql) === TRUE) {
        echo "<script>alert('Maklumat syarikat berjaya dikemaskini'); window.location='senarai.php';</script>";
    } else {
        echo "<script>alert('Ralat: " . $sambungan->error . "'); window.location='senarai.php';</script>";
    }
?>

