<?php

echo 'Name : ';
echo 'Eko Kurniawan Khannesy';
echo "\n";

echo "Name : ";
echo "Eko\t Kurniawan\t Khannesy\n";

echo <<<EKO
Selamat belajar PHP
sekarang, kita belajar tipe data string
ini adalah cara ke-3 membuat string
bisa menggunakan heredoc

EKO;

echo <<<'EKO'
Selamat belajar PHP
sekarang, kita belajar tipe data string
ini adalah cara ke-3 membuat string
bisa menggunakan heredoc
EKO;
