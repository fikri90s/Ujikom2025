<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BookingService;

class CleanExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:clean-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel expired bookings and payments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $bookingService = app(BookingService::class);
        
        $this->info('Cleaning expired bookings...');
        
        $cancelledCount = $bookingService->cancelExpiredBookings();
        
        $this->info("Cancelled {$cancelledCount} expired bookings.");
        
        return 0;
    }
}
