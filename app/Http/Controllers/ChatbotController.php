<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class ChatbotController extends Controller
{
    /**
     * Display the chatbot interface.
     */
    public function index(): View
    {
        return view('chatbot.index');
    }

    /**
     * Handle chatbot chat requests.
     */
    public function chat(Request $request): JsonResponse
    {
        $message = strtolower($request->input('message', ''));

        $response = $this->processMessage($message);

        return response()->json([
            'response' => $response,
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Process user message and return appropriate response.
     */
    private function processMessage(string $message): string
    {
        // Check for greetings
        if ($this->containsKeywords($message, ['halo', 'hi', 'hello', 'hai'])) {
            return $this->getWelcomeMessage();
        }

        // Check for order status queries
        if ($this->containsKeywords($message, ['status', 'pesanan', 'order'])) {
            return $this->getOrderStatus();
        }

        // Check for prescription upload guide
        if ($this->containsKeywords($message, ['resep', 'upload', 'unggah'])) {
            return $this->getPrescriptionGuide();
        }

        // Check for FAQ
        if ($this->containsKeywords($message, ['faq', 'bantuan', 'tanya', 'pertanyaan'])) {
            return $this->getFAQ();
        }

        // Check for symptoms for OTC recommendations
        $symptoms = $this->extractSymptoms($message);
        if (!empty($symptoms)) {
            return $this->getOTCrecommendations($symptoms);
        }

        // Check for thanks
        if ($this->containsKeywords($message, ['terima kasih', 'thanks', 'thank you'])) {
            return "Sama-sama! Ada yang bisa saya bantu lagi?";
        }

        // Default response
        return "Maaf, saya tidak mengerti pertanyaan Anda.\n\n" .
               "Silakan pilih dari layanan berikut:\n\n" .
               "📋 Status pesanan\n" .
               "📄 Panduan upload resep\n" .
               "🩺 Rekomendasi obat OTC\n" .
               "❓ FAQ layanan apotek\n\n" .
               "Atau tanyakan gejala Anda untuk rekomendasi obat.";
    }

    /**
     * Check if message contains any of the keywords.
     */
    private function containsKeywords(string $message, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Get welcome message with available services.
     */
    private function getWelcomeMessage(): string
    {
        return "Halo! 👋\n\n" .
               "Saya adalah asisten AI Apotek Online. Saya bisa membantu Anda dengan:\n\n" .
               "🩺 Rekomendasi Obat OTC: Ceritakan gejala ringan Anda\n" .
               "📋 Status Pesanan: Cek status pesanan Anda\n" .
               "📄 Upload Resep: Panduan cara upload resep\n" .
               "❓ FAQ: Pertanyaan umum tentang layanan\n\n" .
               "Apa yang bisa saya bantu hari ini?";
    }

    /**
     * Get user's order status.
     */
    private function getOrderStatus(): string
    {
        $user = auth()->user();
        $latestOrder = Order::where('user_id', $user->id)
            ->latest()
            ->first();

        if (!$latestOrder) {
            return "Anda belum memiliki pesanan. Silakan buat pesanan terlebih dahulu melalui menu 'Pesan Obat'.";
        }

        $statusText = match($latestOrder->status) {
            'pending' => 'Menunggu konfirmasi',
            'diproses' => 'Sedang diproses',
            'dikirim' => 'Sedang dikirim',
            'selesai' => 'Selesai',
            default => 'Status tidak diketahui'
        };

        return "Status pesanan terakhir Anda (#{$latestOrder->id}):\n\n" .
               "📦 Status: {$statusText}\n" .
               "💰 Total: Rp " . number_format($latestOrder->total_harga, 0, ',', '.') . "\n" .
               "📅 Tanggal: " . $latestOrder->created_at->format('d/m/Y H:i') . "\n\n" .
               "Untuk detail lengkap, kunjungi menu 'Riwayat Pesanan'.";
    }

    /**
     * Get prescription upload guide.
     */
    private function getPrescriptionGuide(): string
    {
        return "📄 Panduan Upload Resep:\n\n" .
               "1. Persiapan Resep:\n" .
               "   • Pastikan resep asli dari dokter\n" .
               "   • Foto resep dengan jelas dan terang\n" .
               "   • Pastikan semua tulisan terbaca\n\n" .
               "2. Format File:\n" .
               "   • Format: JPG, PNG, atau PDF\n" .
               "   • Ukuran maksimal: 5MB\n\n" .
               "3. Cara Upload:\n" .
               "   • Klik menu 'Upload Resep'\n" .
               "   • Pilih file resep\n" .
               "   • Tambahkan catatan jika perlu\n" .
               "   • Klik 'Upload'\n\n" .
               "4. Proses Verifikasi:\n" .
               "   • Tim apotek akan verifikasi dalam 1-2 jam\n" .
               "   • Anda akan mendapat notifikasi hasil verifikasi\n\n" .
               "❗ Catatan: Hanya obat resep yang bisa dipesan melalui fitur ini.";
    }

    /**
     * Get FAQ responses.
     */
    private function getFAQ(): string
    {
        return "❓ FAQ Layanan Apotek Online\n\n" .
               "Q: Berapa lama pengiriman?\n" .
               "A: 1-3 hari kerja tergantung lokasi.\n\n" .
               "Q: Apakah ada biaya ongkir?\n" .
               "A: Gratis ongkir untuk minimal pembelian Rp 100.000.\n\n" .
               "Q: Bagaimana cara pembayaran?\n" .
               "A: Transfer bank, e-wallet, atau COD.\n\n" .
               "Q: Bisa refund jika tidak cocok?\n" .
               "A: Ya, dalam 7 hari dengan syarat tertentu.\n\n" .
               "Q: Apakah obat original?\n" .
               "A: Semua obat dari distributor resmi BPOM.\n\n" .
               "Q: Ada layanan konsultasi?\n" .
               "A: Ya, chat dengan apoteker setiap hari 08:00-20:00.\n\n" .
               "Ada pertanyaan lain?";
    }

    /**
     * Extract symptoms from user message.
     */
    private function extractSymptoms(string $message): array
    {
        $symptoms = [];

        $symptomKeywords = [
            'sakit kepala' => 'sakit kepala',
            'headache' => 'sakit kepala',
            'demam' => 'demam',
            'fever' => 'demam',
            'batuk' => 'batuk',
            'cough' => 'batuk',
            'pilek' => 'pilek',
            'flu' => 'pilek',
            'mual' => 'mual',
            'nausea' => 'mual',
            'sakit perut' => 'sakit perut',
            'stomach ache' => 'sakit perut',
            'diare' => 'diare',
            'diarrhea' => 'diare',
            'sakit gigi' => 'sakit gigi',
            'toothache' => 'sakit gigi',
            'sakit tenggorokan' => 'sakit tenggorokan',
            'sore throat' => 'sakit tenggorokan',
            'alergi' => 'alergi',
            'allergy' => 'alergi',
            'gatal' => 'gatal-gatal',
            'itchy' => 'gatal-gatal',
            'pusing' => 'pusing',
            'dizzy' => 'pusing'
        ];

        foreach ($symptomKeywords as $keyword => $symptom) {
            if (strpos($message, $keyword) !== false) {
                $symptoms[] = $symptom;
            }
        }

        return array_unique($symptoms);
    }

    /**
     * Get OTC recommendations based on symptoms.
     */
    private function getOTCrecommendations(array $symptoms): string
    {
        $recommendations = [];

        foreach ($symptoms as $symptom) {
            switch ($symptom) {
                case 'sakit kepala':
                    $recommendations[] = "🩺 Sakit Kepala:\n• Paracetamol 500mg\n• Ibuprofen 200mg\n• Aspirin 100mg\n\n⚠️ Jika sakit kepala berat atau berulang, konsultasikan dengan dokter.";
                    break;

                case 'demam':
                    $recommendations[] = "🌡️ Demam:\n• Paracetamol 500mg\n• Ibuprofen 200mg\n\n⚠️ Jika demam >38°C lebih dari 3 hari, segera ke dokter.";
                    break;

                case 'batuk':
                    $recommendations[] = "🗣️ Batuk:\n• Obat batuk sirup (dextromethorphan)\n• Lozenges untuk tenggorokan\n\n⚠️ Jika batuk berdarah atau sesak napas, segera ke dokter.";
                    break;

                case 'pilek':
                    $recommendations[] = "🤧 Pilek:\n• Dekongestan hidung\n• Paracetamol untuk demam\n• Vitamin C\n\n⚠️ Istirahat cukup dan minum air putih.";
                    break;

                case 'mual':
                    $recommendations[] = "🤢 Mual:\n• Ondansetron\n• Metoclopramide\n\n⚠️ Jika mual disertai muntah berat, periksakan ke dokter.";
                    break;

                case 'sakit perut':
                    $recommendations[] = "🤰 Sakit Perut Ringan:\n• Antasida (simetikon)\n• Ranitidine\n\n⚠️ Jika sakit perut hebat atau berdarah, segera ke dokter.";
                    break;

                case 'diare':
                    $recommendations[] = "💩 Diare:\n• Oralit untuk rehidrasi\n• Loperamide\n\n⚠️ Jika diare berdarah atau >3 hari, periksakan ke dokter.";
                    break;

                case 'sakit gigi':
                    $recommendations[] = "🦷 Sakit Gigi:\n• Paracetamol 500mg\n• Ibuprofen 400mg\n• Gel anestesi lokal\n\n⚠️ Segera ke dokter gigi untuk perawatan permanen.";
                    break;

                case 'sakit tenggorokan':
                    $recommendations[] = "👄 Sakit Tenggorokan:\n• Lozenges\n• Spray tenggorokan\n• Paracetamol\n\n⚠️ Jika disertai demam tinggi, periksakan ke dokter.";
                    break;

                case 'alergi':
                    $recommendations[] = "🤧 Alergi Ringan:\n• Antihistamin (loratadine)\n• Cetirizine\n\n⚠️ Jika alergi berat dengan sesak napas, segera ke dokter.";
                    break;

                case 'gatal-gatal':
                    $recommendations[] = "🦗 Gatal-gatal:\n• Krim antihistamin\n• Calamine lotion\n\n⚠️ Jika gatal parah atau bernanah, periksakan ke dokter.";
                    break;

                case 'pusing':
                    $recommendations[] = "😵 Pusing Ringan:\n• Paracetamol\n• Vitamin B kompleks\n\n⚠️ Jika pusing disertai muntah atau penglihatan kabur, segera ke dokter.";
                    break;
            }
        }

        if (empty($recommendations)) {
            return "Maaf, saya tidak dapat mengidentifikasi gejala spesifik dari pesan Anda. Silakan jelaskan gejala dengan lebih detail atau konsultasikan dengan dokter untuk diagnosis yang tepat.";
        }

        $response = "🤖 Rekomendasi Obat OTC Berdasarkan Gejala\n\n";
        $response .= implode("\n\n", $recommendations);
        $response .= "\n\n⚠️ PENTING:\n";
        $response .= "• Rekomendasi ini untuk gejala ringan saja\n";
        $response .= "• Selalu baca petunjuk pemakaian\n";
        $response .= "• Perhatikan efek samping\n";
        $response .= "• Jika gejala memburuk, segera ke dokter\n";
        $response .= "• Konsultasikan dengan apoteker sebelum membeli\n\n";
        $response .= "Apakah ada gejala lain yang ingin Anda tanyakan?";

        return $response;
    }
}
