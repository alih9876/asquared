<?php 
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Google_Client;

class GoogleDriveAuth extends Command
{
    protected $signature = 'google:auth';
    protected $description = 'Authenticate with Google and save access token';

    public function handle()
    {
        $client = new \Google_Client();
        $client->setAuthConfig(public_path('storage/ccd.json'));
        $client->addScope(\Google_Service_Drive::DRIVE_READONLY);
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        $authUrl = $client->createAuthUrl();
        $this->info("Open this URL in your browser:\n$authUrl");

        $code = $this->ask("Paste the authorization code here");

        $accessToken = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($accessToken['error'])) {
            $this->error("Error fetching token: " . $accessToken['error_description']);
            return;
        }

        // Save token for future use
        file_put_contents(public_path('storage/token.json'), json_encode($accessToken));
        $this->info("✅ Token saved successfully.");
    }
}
