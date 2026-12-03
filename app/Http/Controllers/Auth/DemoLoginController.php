<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoLoginController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $demoUser = User::firstOrCreate(
            ['email' => 'demo@dompetku.app'],
            [
                'name' => 'Pengguna Demo',
                'password' => Hash::make(Str::random(24)),
                'email_verified_at' => now(),
            ]
        );

        if (!$demoUser->email_verified_at) {
            $demoUser->forceFill(['email_verified_at' => now()])->save();
        }

        if ($demoUser->transactions()->count() === 0) {
            $samples = [
                [
                    'title' => 'Gaji Bulanan',
                    'amount' => 7500000,
                    'type' => 'income',
                    'category' => 'Gaji',
                    'date' => now()->subDays(5)->format('Y-m-d'),
                ],
                [
                    'title' => 'Bonus Proyek Freelance',
                    'amount' => 1250000,
                    'type' => 'income',
                    'category' => 'Investasi/Bonus',
                    'date' => now()->subDays(2)->format('Y-m-d'),
                ],
                [
                    'title' => 'Bayar Listrik & Internet',
                    'amount' => 650000,
                    'type' => 'expense',
                    'category' => 'Tagihan & Utilitas',
                    'date' => now()->subDays(4)->format('Y-m-d'),
                ],
                [
                    'title' => 'Belanja Kebutuhan Bulanan',
                    'amount' => 820000,
                    'type' => 'expense',
                    'category' => 'Belanja',
                    'date' => now()->subDays(3)->format('Y-m-d'),
                ],
                [
                    'title' => 'Isi Bensin & Transportasi',
                    'amount' => 150000,
                    'type' => 'expense',
                    'category' => 'Transportasi',
                    'date' => now()->subDays(2)->format('Y-m-d'),
                ],
                [
                    'title' => 'Makan Siang & Kopi',
                    'amount' => 65000,
                    'type' => 'expense',
                    'category' => 'Makanan & Minuman',
                    'date' => now()->subDay()->format('Y-m-d'),
                ],
                [
                    'title' => 'Nonton Bioskop Akhir Pekan',
                    'amount' => 120000,
                    'type' => 'expense',
                    'category' => 'Hiburan',
                    'date' => now()->format('Y-m-d'),
                ],
            ];

            foreach ($samples as $item) {
                Transaction::create(array_merge($item, [
                    'user_id' => $demoUser->id,
                ]));
            }
        }

        Auth::login($demoUser, true);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Anda masuk menggunakan Akun Demo. Silakan bebas mencoba semua fitur DompetKu!');
    }
}