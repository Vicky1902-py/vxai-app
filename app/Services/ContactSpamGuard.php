<?php

namespace App\Services;

use Illuminate\Http\Request;

class ContactSpamGuard
{
    /**
     * Daftar email pengirim bot spam yang sudah terkonfirmasi menyerang form kontak.
     */
    private const BLOCKED_EMAILS = [
        'aveyekoha655@gmail.com',
        'no.reply.richardleroy@gmail.com',
        'katnisssharp@gmail.com',
    ];

    /**
     * Frasa atau domain promosi spam massal yang khas pada bot contact-form.
     */
    private const SPAM_KEYWORDS = [
        'feedbackformeu',
        'accbulk',
        'volume bundles',
        'ready-to-use accounts',
        'tiered volume discounts',
        'million messages',
        'satu juta pesan',
        '50.000 pesan tanpa biaya',
        'uji layanan dengan hingga',
        'menghubungi pemilik situs melalui formulir kontak',
        'kami menggunakan chat secara eksklusif',
        'buy backlinks',
        'seo backlink',
        'guest post service',
        'crypto recovery',
        'slot gacor',
        'judi online',
        'wanted to know your price',
        'meg akartam tudni az árát',
        'quería saber o seu prezo',
        'votre prix',
        'ihren preis',
    ];

    /**
     * Bangkitkan tantangan matematika sederhana & waktu buka form di session.
     */
    public static function generateChallenge(Request $request): string
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);

        $request->session()->put([
            'contact_captcha_answer' => $a + $b,
            'contact_form_loaded_at' => time(),
        ]);

        return "{$a} + {$b}";
    }

    /**
     * Validasi jawaban tantangan matematika dan hapus token agar tidak bisa di-replay.
     */
    public static function verifyChallenge(Request $request): bool
    {
        $expected = $request->session()->pull('contact_captcha_answer');
        if ($expected === null) {
            return false;
        }

        $provided = trim((string) $request->input('captcha_answer', ''));
        if ($provided === '' || !preg_match('/^\d{1,3}$/', $provided)) {
            return false;
        }

        return (int) $provided === (int) $expected;
    }

    /**
     * Cek apakah form dikirim terlalu cepat (< 3 detik) seperti bot otomatis.
     */
    public static function isSubmittedTooFast(Request $request, int $minSeconds = 3): bool
    {
        $loadedAt = (int) $request->session()->get('contact_form_loaded_at', 0);
        if ($loadedAt <= 0) {
            return true;
        }

        return (time() - $loadedAt) < $minSeconds;
    }

    /**
     * Analisis apakah pesan kontak memiliki ciri spam otomatis.
     *
     * @return array{is_spam: bool, reason: ?string}
     */
    public static function inspect(string $name, string $email, string $message): array
    {
        $normalizedEmail = strtolower(trim($email));
        $normalizedText = strtolower(trim($name . ' ' . $message));

        // 1. Email bot spam terkonfirmasi atau pola no-reply massal
        if (in_array($normalizedEmail, self::BLOCKED_EMAILS, true)) {
            return ['is_spam' => true, 'reason' => 'Email bot spam terkonfirmasi'];
        }
        if (preg_match('/^(no[\.\-_]?reply)[\.\-_a-z0-9]*@/i', $normalizedEmail)) {
            return ['is_spam' => true, 'reason' => 'Alamat email pola no-reply otomatis'];
        }

        // 2. Skrip aksara non-Latin yang biasa dipakai bot spam luar negeri (Georgia, Sirilik, Yunani, Armenia, Ibrani)
        if (preg_match('/[\p{Georgian}\p{Cyrillic}\p{Greek}\p{Armenian}\p{Hebrew}]/u', $message)) {
            return ['is_spam' => true, 'reason' => 'Aksara asing non-Latin khas bot spam'];
        }

        // 3. Kata kunci & domain spam massal
        foreach (self::SPAM_KEYWORDS as $keyword) {
            if (str_contains($normalizedText, $keyword)) {
                return ['is_spam' => true, 'reason' => 'Pola teks promosi/spam otomatis'];
            }
        }

        // 4. Tautan Telegram / WhatsApp pihak ketiga (bukan nomor resmi VxAI)
        if (preg_match('/(?:https?:\/\/)?(?:t\.me|telegram\.me)\/[a-z0-9_]+/i', $message)) {
            return ['is_spam' => true, 'reason' => 'Tautan promosi Telegram eksternal'];
        }
        if (preg_match('/(?:https?:\/\/)?wa\.me\/(?!6282146731290\b)\d+/i', $message)) {
            return ['is_spam' => true, 'reason' => 'Tautan promosi WhatsApp eksternal'];
        }

        // 5. Terlalu banyak tautan eksternal (izinkan maksimal 1 tautan luar atau tautan vxai.online untuk laporan bug)
        preg_match_all('/(?:https?:\/\/|www\.)[^\s<>"]+/i', $message, $matches);
        $externalLinks = 0;
        foreach ($matches[0] ?? [] as $url) {
            if (!preg_match('/vxai\.online/i', $url)) {
                $externalLinks++;
            }
        }
        if ($externalLinks >= 2) {
            return ['is_spam' => true, 'reason' => 'Terlalu banyak tautan eksternal (' . $externalLinks . ')'];
        }

        return ['is_spam' => false, 'reason' => null];
    }
}
