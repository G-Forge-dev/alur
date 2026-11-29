<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\Card;
use App\Models\Column;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (Board::query()->exists()) {
            return;
        }

        $owner = User::query()->firstOrCreate(
            ['email' => 'owner@alur.test'],
            [
                'name' => 'Owner Alur',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );

        $member = User::query()->firstOrCreate(
            ['email' => 'member@alur.test'],
            [
                'name' => 'Member Alur',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );

        $productBoard = Board::create(['name' => 'Rilis Produk Mingguan']);

        $productBoard->users()->attach($owner->id, ['role' => 'owner']);
        $productBoard->users()->attach($member->id, ['role' => 'member']);

        $todo = $productBoard->columns()->create(['name' => 'Akan Dikerjakan', 'position' => 1]);
        $doing = $productBoard->columns()->create(['name' => 'Sedang Dikerjakan', 'position' => 2]);
        $done = $productBoard->columns()->create(['name' => 'Selesai', 'position' => 3]);

        $landing = $this->createCard($todo, 0, 'Finalisasi copy landing page', 'Selaraskan copy dengan brand voice terbaru.', now()->subDay()->toDateString());
        $this->createCard($todo, 1, 'Siapkan aset sosial media', 'Butuh tiga variasi untuk Instagram dan LinkedIn.', now()->toDateString());
        $this->createCard($todo, 2, 'Review brief desain', null, null);
        $checkout = $this->createCard($doing, 0, 'Implementasi halaman checkout', 'Termasuk validasi form dan ringkasan pesanan.', now()->addWeeks(2)->toDateString());
        $this->createCard($doing, 1, 'Integrasi payment gateway', 'Masih menunggu kredensial sandbox.', null);
        $this->createCard($done, 0, 'Setup repository dan CI', 'Pipeline sudah berjalan di setiap push.', null);
        $this->createCard($done, 1, 'Rapat kickoff tim', 'Notulen sudah dibagikan ke seluruh tim.', null);

        $this->createComment($landing, $owner, 'Copy versi pertama sudah saya unggah ke dokumen brief.');
        $this->createComment($landing, $member, 'Bagian headline perlu dipersingkat satu baris lagi.');
        $this->createComment($checkout, $member, 'Validasi kode pos sudah selesai, tinggal tampilan error.');

        $learningBoard = Board::create(['name' => 'Belajar Laravel']);

        $learningBoard->users()->attach($member->id, ['role' => 'owner']);
        $learningBoard->users()->attach($owner->id, ['role' => 'owner']);

        $learningTodo = $learningBoard->columns()->create(['name' => 'Akan Dikerjakan', 'position' => 1]);
        $learningDoing = $learningBoard->columns()->create(['name' => 'Sedang Dikerjakan', 'position' => 2]);
        $learningDone = $learningBoard->columns()->create(['name' => 'Selesai', 'position' => 3]);

        $eloquent = $this->createCard($learningTodo, 0, 'Baca dokumentasi Eloquent', 'Fokus ke relasi many-to-many dan eager loading.', null);
        $crud = $this->createCard($learningDoing, 0, 'Bangun CRUD pertama', 'Mulai dari resource sederhana tanpa autentikasi.', now()->addWeek()->toDateString());
        $this->createCard($learningDone, 0, 'Install Laravel dan Inertia', 'Starter kit Vue sudah berjalan lokal.', null);
        $this->createCard($learningDone, 1, 'Konfigurasi Tailwind', 'Token warna dan tipografi sudah disiapkan.', null);

        $this->createComment($eloquent, $owner, 'Coba mulai dari dokumentasi relasi belongsToMany.');
        $this->createComment($crud, $member, 'Form validasi sebaiknya langsung pakai FormRequest.');
    }

    private function createCard(Column $column, int $position, string $title, ?string $description, ?string $deadline): Card
    {
        return Card::create([
            'column_id' => $column->id,
            'title' => $title,
            'description' => $description,
            'deadline' => $deadline,
            'position' => $position,
        ]);
    }

    private function createComment(Card $card, User $user, string $body): void
    {
        Comment::create([
            'card_id' => $card->id,
            'user_id' => $user->id,
            'body' => $body,
        ]);
    }
}
