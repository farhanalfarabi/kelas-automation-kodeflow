<?php

namespace App\Constants;

final class KelasAutomation
{
    public const int PRICE = 100000;

    public const string ITEM_ID = 'KODEFLOW-AUTOMATION-01';

    public const string ITEM_NAME = 'Kelas Automation - Kodeflow';

    public const int PAYMENT_EXPIRY_HOURS = 24;

    public const int ACCESS_CODE_LENGTH = 5;

    public const string REGISTER_SUCCESS_WA_SENT_MESSAGE = 'Pendaftaran kamu berhasil disimpan! Link pembayaran resmi telah dikirim ke WhatsApp kamu.';

    public const string REGISTER_RENEWED_LINK_MESSAGE = 'Link pembayaran sebelumnya sudah kedaluwarsa. Link pembayaran baru kamu sudah siap, silakan lanjutkan pembayaran lewat tombol di bawah ini.';

    public const string REGISTER_FAILED_MESSAGE = 'Pendaftaran gagal diproses saat mengirim link pembayaran ke WhatsApp. Silakan coba daftar lagi beberapa saat.';

    public const string WA_PAYMENT_LINK_TEMPLATE = <<<'TEXT'
Halo kak {name}! 👋

Terima kasih telah mendaftar Kelas Automation (Kodeflow).

Berikut link pembayaran resmi Anda:
🔗 {redirect_url}

Detail Tagihan:
• Order ID: {order_id}
• Total: {price}
• Berlaku: {expiry_hours} Jam
• Metode: QRIS (GoPay, OVO, ShopeePay, BCA, dll), Virtual Account, & Kartu Kredit.

Setelah pembayaran selesai, sistem kami akan otomatis mengirimkan kode akses peserta ke WhatsApp Anda. Terima kasih!
TEXT;

    public const string WA_PAYMENT_SUCCESS_CODE_TEMPLATE = <<<'TEXT'
Halo kak {name}! 🎉

Pembayaran Anda untuk *Kelas Automation (Kodeflow)* telah berhasil dan *LUNAS*!

Berikut *Kode Akses* Anda:
🔑 *{access_code}*

Detail Transaksi:
• Order ID: {order_id}
• Total: {price}
{method_line}
Simpan kode akses 5 huruf di atas untuk verifikasi peserta. Terima kasih telah bergabung di Kodeflow!
TEXT;

    public static function price(): int
    {
        return (int) config('services.kelas.price', self::PRICE);
    }

    public static function formattedAmount(?int $amount = null): string
    {
        return number_format($amount ?? self::price(), 0, ',', '.');
    }

    public static function formattedPrice(?int $amount = null): string
    {
        return 'Rp '.self::formattedAmount($amount);
    }
}
