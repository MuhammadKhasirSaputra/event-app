<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Pengguna Admin',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create sample events
        $events = [
            ['name' => 'Konferensi Inovasi Teknologi 2026', 'category' => 'Konferensi', 'status' => 'Akan Datang', 'event_date' => '2026-04-18', 'start_time' => '09:00', 'end_time' => '17:00', 'location' => 'Auditorium Utama', 'max_participants' => 200, 'ticket_price_regular' => 50000, 'ticket_price_vip' => 150000],
            ['name' => 'Bursa Karir Musim Semi', 'category' => 'Karir', 'status' => 'Aktif', 'event_date' => '2026-04-15', 'start_time' => '10:00', 'end_time' => '16:00', 'location' => 'Pusat Mahasiswa', 'max_participants' => 300, 'ticket_price_regular' => 25000, 'ticket_price_vip' => 75000],
            ['name' => 'Seri Workshop AI', 'category' => 'Workshop', 'status' => 'Akan Datang', 'event_date' => '2026-04-20', 'start_time' => '14:00', 'end_time' => '17:00', 'location' => 'Gedung Lab 3', 'max_participants' => 80, 'ticket_price_regular' => 30000, 'ticket_price_vip' => 60000],
            ['name' => 'Malam Networking Alumni', 'category' => 'Sosial', 'status' => 'Selesai', 'event_date' => '2026-04-12', 'start_time' => '18:00', 'end_time' => '21:00', 'location' => 'Aula Kampus', 'max_participants' => 100, 'ticket_price_regular' => 40000, 'ticket_price_vip' => 100000],
            ['name' => 'Seminar Kewirausahaan', 'category' => 'Seminar', 'status' => 'Akan Datang', 'event_date' => '2026-04-22', 'start_time' => '13:00', 'end_time' => '16:00', 'location' => 'Sekolah Bisnis', 'max_participants' => 150, 'ticket_price_regular' => 20000, 'ticket_price_vip' => 50000],
            ['name' => 'Festival Musik Edisi Musim Semi', 'category' => 'Sosial', 'status' => 'Akan Datang', 'event_date' => '2026-04-25', 'start_time' => '17:00', 'end_time' => '23:00', 'location' => 'Arena Terbuka', 'max_participants' => 500, 'ticket_price_regular' => 35000, 'ticket_price_vip' => 85000],
        ];

        foreach ($events as $eventData) {
            $event = Event::create($eventData);

            // Create sample bookings
            $names = ['Budi Santoso', 'Siti Rahma', 'Ahmad Pratama', 'Dewi Lestari', 'Rudi Hartono'];
            $statuses = ['Disetujui', 'Menunggu', 'Disetujui', 'Ditolak', 'Disetujui'];

            foreach ($names as $i => $name) {
                Booking::create([
                    'ticket_code' => Booking::generateTicketCode(),
                    'event_id' => $event->id,
                    'participant_name' => $name,
                    'participant_email' => strtolower(str_replace(' ', '.', $name)) . '@kampus.ac.id',
                    'participant_phone' => '+62 812-' . rand(1000, 9999) . '-' . rand(1000, 9999),
                    'ticket_type' => $i % 2 === 0 ? 'Reguler' : 'VIP',
                    'price' => $i % 2 === 0 ? $event->ticket_price_regular : $event->ticket_price_vip,
                    'status' => $statuses[$i],
                    'booking_date' => now()->subDays(rand(1, 10))->toDateString(),
                ]);
            }
        }
    }
}