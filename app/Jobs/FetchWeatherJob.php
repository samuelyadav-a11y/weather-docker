<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class FetchWeatherJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $city;

    public function __construct($city)
    {
        $this->city = $city;
    }

    public function tags()
    {
        return ['weather', 'city:' . $this->city];
    }

    public function handle()
    {
        sleep(5); // Simulate a delay
        // Simulate an API call to a weather service
        Log::info("Fetching weather for: " . $this->city);

        // This is a free public API for testing
        $url = "https://wttr.in/" . urlencode($this->city) . "?format=j1";
        $response = file_get_contents($url);
        $data = json_decode($response, true);

        $temp = $data['current_condition'][0]['temp_C'];

        Log::info("The current temperature in {$this->city} is {$temp}°C");
    }
}
