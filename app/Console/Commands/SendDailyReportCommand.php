<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Post;
use App\Mail\DailyReportMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendDailyReportCommand extends Command
{
    protected $signature = 'report:daily';
    protected $description = 'Send a daily report of new posts and users to the admin email';

    public function handle(): void
    {
        $this->info('Generating daily report...');

        // Get admin user
        $admin = User::role('admin')->first();

        if (!$admin) {
            $this->error('Admin user not found.');
            return;
        }

        // Get new users and posts from the last 24 hours
        $yesterday = Carbon::now()->subDay();
        $newUsers = User::where('created_at', '>=', $yesterday)->get();
        $newPosts = Post::where('created_at', '>=', $yesterday)->with('user')->get();

        // Prepare email data
        $data = [
            'newUsers' => $newUsers,
            'newPosts' => $newPosts,
            'date' => Carbon::now()->format('d/m/Y'),
        ];

        // Send email
        try {
            Mail::to($admin->email)->send(new DailyReportMail($data));
            $this->info('Daily report sent to ' . $admin->email);
        } catch (\Exception $e) {
            $this->error('Failed to send daily report: ' . $e->getMessage());
        }
    }
}
