<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Cache;

class GoldConverterController extends Controller
{
    // Nilai konversi tetap: 1 Mayam = 3.33 gram
    private const MAYAM_TO_GRAM = 3.33;

    /**
     * Menampilkan halaman utama kalkulator.
     */
    public function showConverter()
    {
        // Ambil harga emas untuk ditampilkan di halaman awal
        $goldPrice = $this->getRealtimeGoldPrice();

        return view('converter', [
            'goldPrice' => number_format($goldPrice, 0, ',', '.')
        ]);
    }

    /**
     * Memproses perhitungan konversi.
     */
    public function calculate(Request $request)
    {
        // 1. Validasi input agar salah satu harus diisi
        $request->validate([
            'mayam' => 'nullable|numeric|required_without:rupiah',
            'rupiah' => 'nullable|numeric|required_without:mayam',
        ]);

        // 2. Ambil harga emas terbaru
        $goldPricePerGram = $this->getRealtimeGoldPrice();

        // 3. Lakukan perhitungan berdasarkan input
        $inputMayam = $request->input('mayam');
        $inputRupiah = str_replace('.', '', $request->input('rupiah')); // Hapus titik dari input rupiah
        $results = [];

        if (!empty($inputMayam)) {
            // Jika inputnya mayam
            $grams = $inputMayam * self::MAYAM_TO_GRAM;
            $price = $grams * $goldPricePerGram;
            $results = [
                'input' => "$inputMayam mayam",
                'grams' => round($grams, 2),
                'price' => number_format($price, 0, ',', '.')
            ];
        } elseif (!empty($inputRupiah)) {
            // Jika inputnya rupiah
            $grams = $inputRupiah / $goldPricePerGram;
            $mayam = $grams / self::MAYAM_TO_GRAM;
            $results = [
                'input' => "Rp " . number_format($inputRupiah, 0, ',', '.'),
                'grams' => round($grams, 2),
                'mayam' => round($mayam, 2)
            ];
        }

        // 4. Kirim hasil kembali ke view
        return view('converter', [
            'results' => $results,
            'goldPrice' => number_format($goldPricePerGram, 0, ',', '.')
        ]);
    }

    /**
     * Mengambil harga emas dari website Logam Mulia dan menyimpannya di cache.
     */
    private function getRealtimeGoldPrice(): int
    {
        // Simpan harga di cache selama 1 jam untuk performa lebih cepat
        return Cache::remember('gold_price', now()->addHour(), function () {
            try {
                $client = new Client(['verify' => false]); // 'verify' => false untuk development lokal
                $url = 'https://www.logammulia.com/id/harga-emas-hari-ini';
                $html = $client->request('GET', $url)->getBody()->getContents();
                $crawler = new Crawler($html);

                // Selector ini bisa berubah. Perlu dicek berkala di website sumber.
                $priceText = $crawler->filter('.price-value')->first()->text();

                // Bersihkan teks harga dari "Rp", titik, dan spasi
                return (int) preg_replace('/[Rp. ]/', '', $priceText);
            } catch (\Exception $e) {
                // Jika gagal mengambil data, gunakan harga default
                return 1300000;
            }
        });
    }
}
