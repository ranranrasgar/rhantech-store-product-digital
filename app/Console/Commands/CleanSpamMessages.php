<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;

class CleanSpamMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'messages:clean-spam {--all : Hapus semua pesan di inbox tanpa filter} {--dry-run : Hitung saja tanpa menghapus}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bersihkan pesan spam dari tabel contact_messages';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Menganalisis pesan masuk di contact_messages...');
        $total = ContactMessage::count();
        $this->line("Total pesan saat ini: {$total}");

        if ($total === 0) {
            $this->info('Inbox sudah bersih. Tidak ada pesan.');
            return 0;
        }

        if ($this->option('all')) {
            if ($this->option('dry-run')) {
                $this->warn("[DRY RUN] Akan menghapus semua {$total} pesan.");
                return 0;
            }

            if (!$this->confirm("Apakah Anda yakin ingin menghapus SEMUA {$total} pesan di contact_messages?", true)) {
                $this->warn('Operasi dibatalkan.');
                return 1;
            }

            DB::table('contact_messages')->truncate();
            $this->info("Berhasil mengosongkan inbox ({$total} pesan dihapus).");
            return 0;
        }

        $query = ContactMessage::spam();

        $spamCount = $query->count();
        $this->line("Pesan terdeteksi spam: {$spamCount}");

        if ($spamCount === 0) {
            $this->info('Tidak ditemukan pesan spam.');
            return 0;
        }

        if ($this->option('dry-run')) {
            $this->warn("[DRY RUN] {$spamCount} pesan spam akan dihapus.");
            return 0;
        }

        $deleted = 0;
        do {
            $batchIds = (clone $query)->limit(5000)->pluck('id');
            if ($batchIds->isEmpty()) {
                break;
            }
            $batchCount = DB::table('contact_messages')
                ->whereIn('id', $batchIds)
                ->delete();
            $deleted += $batchCount;
            $this->line("Dihapus: {$deleted} / {$spamCount}...");
        } while ($batchCount > 0);

        $this->info("Pembersihan selesai! {$deleted} pesan spam berhasil dihapus.");
        $remaining = ContactMessage::count();
        $this->line("Sisa pesan di inbox: {$remaining}");

        return 0;
    }
}
