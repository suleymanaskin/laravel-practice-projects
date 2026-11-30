<?php

namespace App\Http\Controllers;

class BladeDemoController extends Controller
{
    public function not()
    {
        $not = 55; // Değeri değiştirerek test edebilirsiniz: 95, 75, 40

        return view('notHesapla', compact('not'));
    }

    public function ogrenci()
        {
            // Test için sahte bir öğrenci nesnesi
            $ogrenci = (object) [
                'ad' => 'Ahmet Yılmaz',
                'aktif_mi' => false // true yapılırsa ekrandaki uyarı gizlenir
            ];

            return view('ogrenci', compact('ogrenci'));
        }

        public function profilDurum()
        {
            // @isset testi: Değişken tanımlı ve null değilse çalışır (null yapıp deneyebilirsiniz)
            $profilFoto = 'https://placehold.co/100x100?text=Profil';

            // @empty testi: Dizi boş olduğu için ekrana uyarı basılacak
            $duyurular = [];

            return view('profil_durum', compact('profilFoto', 'duyurular'));
        }

        public function rol()
        {
            // Test etmek için 'admin', 'hoca' veya 'ogrenci' değerlerini verebilirsiniz:
            $rol = 'admin';

            return view('rol', compact('rol'));
        }

        public function dersler()
        {
            // 1. Durum: Dolu liste (Dersler listelenir)
            $dersler = ['İnternet Programcılığı II', 'Veritabanı Sistemleri', 'Mobil Uygulama Geliştirme'];

            // 2. Durum: Boş liste testi için üsttekini kapatıp alttakini açabilirsiniz:
            // $dersler = [];

            return view('dersler', compact('dersler'));
        }

        public function ogrenciler()
            {
                $ogrenciler = [
                    'Ayşe Yılmaz',
                    'Mehmet Demir',
                    'Zeynep Kaya',
                    'Ali Çelik',
                    'Fatma Şahin'
                ];

                return view('ogrenciler', compact('ogrenciler'));
            }
}