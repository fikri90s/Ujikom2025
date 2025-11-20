<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\Kota;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    /**
     * Display a listing of the rooms.
     */
    public function index()
    {
        try {
            $hotels = Hotel::with(['kota', 'kamars'])
                           ->where('status', 'active')
                           ->latest()
                           ->get();
            $kotas = Kota::all();

            return view('hotels.index', compact('hotels', 'kotas'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified room.
     */
    public function show($id)
    {
        try {
            $kamar = \App\Models\Kamar::with(['hotel', 'hotel.kota'])->findOrFail($id);
            return view('detailkamar', compact('kamar'));
        } catch (\Exception $e) {
            abort(404, 'Kamar tidak ditemukan');
        }
    }

    /**
     * Show booking form for specific room
     */
    public function bookingForm($id)
    {
        try {
            $room = Room::with(['hotel', 'hotel.kota'])->findOrFail($id);
            return view('rooms.booking-form', compact('room'));
        } catch (\Exception $e) {
            return redirect()->route('rooms.index')->with('error', 'Kamar tidak ditemukan');
        }
    }

    /**
     * Get rooms by city
     */
    public function getByCity($cityId)
    {
        try {
            $rooms = Room::whereHas('hotel', function($query) use ($cityId) {
                $query->where('kota_id', $cityId);
            })->with('hotel')->paginate(12);

            $kotas = Kota::all();

            return view('rooms.index', compact('rooms', 'kotas'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Search rooms
     */
    public function search(Request $request)
    {
        try {
            $query = Room::with('hotel');

            // Search by city
            if ($request->has('kota_id') && $request->kota_id) {
                $query->whereHas('hotel', function($q) use ($request) {
                    $q->where('kota_id', $request->kota_id);
                });
            }

            // Search by price range
            if ($request->has('min_price') && $request->min_price) {
                $query->where('harga_per_malam', '>=', $request->min_price);
            }

            if ($request->has('max_price') && $request->max_price) {
                $query->where('harga_per_malam', '<=', $request->max_price);
            }

            // Search by room type
            if ($request->has('tipe_kamar') && $request->tipe_kamar) {
                $query->where('tipe_kamar', 'like', '%' . $request->tipe_kamar . '%');
            }

            $rooms = $query->paginate(12);
            $kotas = Kota::all();

            return view('rooms.index', compact('rooms', 'kotas'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat pencarian: ' . $e->getMessage());
        }
    }

    /**
     * Check room availability (API)
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        try {
            $room = Room::findOrFail($request->room_id);
            $checkIn = Carbon::parse($request->check_in);
            $checkOut = Carbon::parse($request->check_out);

            // Check if room is available for the dates
            $isAvailable = $this->checkRoomAvailability($room, $checkIn, $checkOut);

            return response()->json([
                'available' => $isAvailable,
                'room' => [
                    'id' => $room->id,
                    'nama_kamar' => $room->nama_kamar,
                    'harga_per_malam' => $room->harga_per_malam
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan saat mengecek ketersediaan kamar'
            ], 500);
        }
    }

    /**
     * Get room recommendations (API)
     */
    public function getRecommendations()
    {
        try {
            $recommendations = Room::with('hotel')
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();

            return response()->json($recommendations);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan saat mengambil rekomendasi'
            ], 500);
        }
    }

    /**
     * Get price range (API)
     */
    public function getPriceRange()
    {
        try {
            $minPrice = Room::min('harga_per_malam');
            $maxPrice = Room::max('harga_per_malam');

            return response()->json([
                'min_price' => $minPrice ?? 0,
                'max_price' => $maxPrice ?? 0
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan saat mengambil range harga'
            ], 500);
        }
    }

    /**
     * Handle room booking with transfer simulation
     */
    public function store(Request $request)
    {
        $request->validate([
            'kamar_id' => 'required|exists:kamars,id',
            'hotel_id' => 'required|exists:hotels,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1|max:10',
            'rooms' => 'required|integer|min:1|max:5',
            'nama_pemesan' => 'required|string|max:255',
            'email' => 'required|email',
            'no_telepon' => 'required|string|max:15',
        ]);

        try {
            // Cek apakah user sudah login
            if (!Auth::check()) {
                return redirect()->route('login')
                       ->with('error', 'Silakan login terlebih dahulu untuk melakukan booking.');
            }

            $kamar = \App\Models\Kamar::findOrFail($request->kamar_id);

            // Hitung total harga
            $checkIn = Carbon::parse($request->check_in);
            $checkOut = Carbon::parse($request->check_out);
            $days = $checkIn->diffInDays($checkOut);
            $subtotal = $days * $kamar->harga_per_malam * $request->rooms;

            // Hitung pajak dan biaya admin
            $tax_rate = 0.11; // PPN 11%
            $admin_fee = 25000; // Biaya admin tetap
            $tax_amount = $subtotal * $tax_rate;
            $total_harga = $subtotal + $tax_amount + $admin_fee;

            // Generate booking code
            $bookingCode = 'CRYSTAL-' . date('Ymd') . '-' . strtoupper(uniqid());

            // Simpan booking ke database
            $booking = Booking::create([
                'hotel_id' => $request->hotel_id,
                'kamar_id' => $request->kamar_id,
                'user_id' => Auth::id(),
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'guests' => $request->guests,
                'subtotal' => $subtotal,
                'tax_amount' => $tax_amount,
                'admin_fee' => $admin_fee,
                'tax_rate' => $tax_rate,
                'total_price' => $total_harga,
                'status' => 'pending',
                'payment_status' => 'pending',
                'order_id' => $bookingCode
            ]);

            // Redirect langsung ke payment page
            return redirect()->route('payment.show', $booking->id)
                   ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat melakukan booking: ' . $e->getMessage());
        }
    }

    /**
     * Show transfer instruction page (legacy - redirect to payment)
     */
    public function showTransfer($id)
    {
        return redirect()->route('payment.show', $id);
    }

    /**
     * Handle payment proof upload
     */
    public function uploadPaymentProof(Request $request, $id)
    {
        $request->validate([
            'bank_name' => 'required|in:bca,bni,bri,mandiri',
            'account_number' => 'required|string|max:20',
            'account_name' => 'required|string|max:255',
            'payment_date' => 'required|date',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $booking = Booking::where('id', $id)
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

            // Upload bukti pembayaran
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $filename = 'payment_' . time() . '_' . $booking->booking_code . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('payment_proofs', $filename, 'public');

                $booking->update([
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number,
                    'account_name' => $request->account_name,
                    'payment_date' => $request->payment_date,
                    'payment_proof' => $path,
                    'status' => Booking::STATUS_WAITING_APPROVAL
                ]);

                return redirect()->route('booking.success', $booking->id)
                       ->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi admin.');
            }

            return back()->with('error', 'Gagal mengupload bukti pembayaran.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show booking success page
     */
    public function bookingSuccess($id)
    {
        try {
            $booking = Booking::where('id', $id)
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

            return view('rooms.booking-success', compact('booking'));

        } catch (\Exception $e) {
            return redirect()->route('riwayat')
                   ->with('error', 'Booking tidak ditemukan.');
        }
    }

    /**
     * Cancel booking
     */
    public function cancelBooking($id)
    {
        try {
            $booking = Booking::where('id', $id)
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

            if (!$booking->canBeCancelled()) {
                return back()->with('error', 'Booking tidak dapat dibatalkan.');
            }

            $booking->update([
                'status' => Booking::STATUS_CANCELLED
            ]);

            return redirect()->route('riwayat')
                   ->with('success', 'Booking berhasil dibatalkan.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Helper method to check room availability
     */
    private function checkRoomAvailability($room, $checkIn, $checkOut, $jumlahKamar = 1)
    {
        try {
            // Cek booking yang overlapping
            $conflictingBookings = Booking::where('hotel_id', $room->hotel_id)
                ->where(function($query) use ($checkIn, $checkOut) {
                    $query->whereBetween('check_in', [$checkIn, $checkOut])
                        ->orWhereBetween('check_out', [$checkIn, $checkOut])
                        ->orWhere(function($q) use ($checkIn, $checkOut) {
                            $q->where('check_in', '<=', $checkIn)
                                ->where('check_out', '>=', $checkOut);
                        });
                })
                ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_PENDING, Booking::STATUS_WAITING_APPROVAL])
                ->count();

            // Untuk sementara, return true selama tidak ada booking conflicting
            return $conflictingBookings === 0;
        } catch (\Exception $e) {
            return false;
        }
    }
}
