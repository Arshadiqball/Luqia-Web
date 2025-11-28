<?php

namespace App\Console\Commands;

use App\Mail\WelcomeEmail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendParentVerificationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:parent_verification_email {--uri=} {--uri2=} {--uri3=} {--uri4=} {--uri5=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Parent Verification Email';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $subject = urldecode($this->option("uri"));
        $to =  urldecode($this->option("uri2"));
        $name = urldecode($this->option("uri3"));
        $token = urldecode($this->option("uri4"));
        $parent_name = urldecode($this->option("uri5"));
        $mailbody = view('email_templates.parent_approval', compact('name','token','parent_name'))->render();
        send_email($to, $subject, $mailbody);
    }
}
