<?php

namespace Database\Seeders;

use App\Models\Adoption;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Pet;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password',
            'role' => 'admin', 'phone' => '081200000000', 'address' => 'Banjarbaru',
        ]);
        $budi = User::create([
            'name' => 'Budi', 'email' => 'user@example.com', 'password' => 'password',
            'role' => 'user', 'phone' => '081211111111', 'address' => 'Banjarmasin',
        ]);
        $siti = User::create([
            'name' => 'Siti Rahma', 'email' => 'siti@example.com', 'password' => 'password',
            'role' => 'user', 'phone' => '081233333333', 'address' => 'Martapura',
        ]);
        $andi = User::create([
            'name' => 'Andi Pratama', 'email' => 'andi@example.com', 'password' => 'password',
            'role' => 'user', 'phone' => '081244444444', 'address' => 'Banjarbaru',
        ]);

        $kucing  = Category::create(['name' => 'Kucing',  'slug' => 'kucing']);
        $anjing  = Category::create(['name' => 'Anjing',  'slug' => 'anjing']);
        $kelinci = Category::create(['name' => 'Kelinci', 'slug' => 'kelinci']);

        $data = [
            [$kucing,  'Mimi',  2, 'Betina', 'Kucing anggora yang manja dan suka bermain.', 250000],
            [$kucing,  'Oyen',  1, 'Jantan', 'Kucing oren aktif dan ramah dengan anak-anak.', 150000],
            [$kucing,  'Kitty', 1, 'Betina', 'Kucing kampung yang tenang, sudah steril.', 200000],
            [$anjing,  'Bruno', 3, 'Jantan', 'Anjing golden yang setia dan sudah divaksin.', 500000],
            [$anjing,  'Luna',  2, 'Betina', 'Anjing kecil yang pintar dan mudah dilatih.', 350000],
            [$anjing,  'Rocky', 4, 'Jantan', 'Anjing penjaga yang tenang dan penurut.', 400000],
            [$kelinci, 'Bunny', 1, 'Betina', 'Kelinci putih yang lucu dan jinak.', 100000],
            [$kelinci, 'Coco',  2, 'Jantan', 'Kelinci cokelat yang aktif dan sehat.', 120000],
        ];

        $pets = [];
        foreach ($data as [$category, $name, $age, $gender, $description, $price]) {
            $pets[$name] = Pet::create([
                'category_id' => $category->id,
                'name' => $name,
                'age' => $age,
                'gender' => $gender,
                'description' => $description,
                'price' => $price,
                'status' => 'available',
            ]);
        }

        // Data contoh supaya halaman laporan dan grafik tidak kosong
        $this->apply($siti, $pets['Rocky'], 'Rumah saya luas dan butuh penjaga yang ramah.', 'paid', now()->subMonths(2));
        $this->apply($andi, $pets['Kitty'], 'Saya sudah punya pengalaman memelihara kucing.', 'paid', now()->subMonth());
        $this->apply($siti, $pets['Oyen'], 'Ingin teman bermain untuk anak saya.', 'rejected', now()->subDays(20));
        $this->apply($budi, $pets['Coco'], 'Saya ingin memelihara kelinci di halaman rumah.', 'unpaid', now()->subDays(5));
        $this->apply($budi, $pets['Mimi'], 'Saya suka kucing dan siap merawatnya.', 'pending', now()->subDays(2));
    }

    private function apply(User $user, Pet $pet, string $reason, string $state, CarbonInterface $date): void
    {
        $status = match ($state) {
            'pending' => 'pending',
            'rejected' => 'rejected',
            default => 'approved',
        };

        $adoption = new Adoption([
            'user_id' => $user->id,
            'pet_id' => $pet->id,
            'reason' => $reason,
            'status' => $status,
        ]);
        $adoption->created_at = $date;
        $adoption->updated_at = $date;
        $adoption->save();

        if ($status !== 'approved') {
            return;
        }

        $paid = $state === 'paid';

        $payment = new Payment([
            'adoption_id' => $adoption->id,
            'invoice_number' => 'INV-' . $date->format('Ymd') . '-' . str_pad($adoption->id, 4, '0', STR_PAD_LEFT),
            'amount' => $pet->price,
            'method' => $paid ? 'Transfer BCA' : null,
            'status' => $paid ? 'paid' : 'unpaid',
            'paid_at' => $paid ? $date->copy()->addDay() : null,
        ]);
        $payment->created_at = $date;
        $payment->updated_at = $date;
        $payment->save();

        if ($paid) {
            $pet->update(['status' => 'adopted']);
            $adoption->update(['adoption_date' => $date->copy()->addDay()->toDateString()]);
        }
    }
}