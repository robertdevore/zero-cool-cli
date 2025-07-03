<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;

class Garbage extends Command
{
    /**
     * The signature of the command.
     */
    protected $signature = 'garbage {--count=1 : Number of junk files to generate}';

    /**
     * The description of the command.
     */
    protected $description = 'Generate a fake junk file with weird extensions, random characters, and bizarre metadata.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $extensions = [
            'sk3tch', 'nfo', 'b4k', 'h4x', 'tmpx', 'weird', '??', 'gib', 'zzz', 'junk'
        ];

        $junkMessages = [
            'This is garbage. You know what that means? It\'s good!',
            'Straight from the Trashlord\'s vault.',
            'Warning: This file bites.',
            'Encrypted in 1995 using VCR logic.',
            'You found the Plague\'s floppy stash.',
        ];

        $count = (int) $this->option('count');

        for ($i = 0; $i < $count; $i++) {
            $name    = $this->generateFileName($extensions);
            $content = $this->generateGarbageContent();
            file_put_contents($name, $content);

            // Set file timestamp to a random date in 1995
            touch($name, strtotime('1995-' . rand(1, 12) . '-' . rand(1, 28)));

            $this->info("🗑️  Created junk file: $name");
        }

        $this->line('');
        $this->comment('💬  ' . Arr::random($junkMessages));
        $this->line('');

        return self::SUCCESS;
    }

    protected function generateFileName(array $extensions): string
    {
        $weirdChars = ['_', '-', '~', '#', '@', '%', '^'];
        $base       = Str::random(5)
            . Arr::random($weirdChars)
            . strtolower(Str::random(3))
            . strtoupper(Str::random(2));
        $ext        = Arr::random($extensions);

        return $base . '.' . $ext;
    }

    protected function generateGarbageContent(): string
    {
        $junkTypes = ['lorem', 'binary', 'hex', 'encrypted'];

        switch (Arr::random($junkTypes)) {
            case 'binary':
                return random_bytes(256);
            case 'hex':
                return bin2hex(random_bytes(128));
            case 'encrypted':
                return base64_encode(random_bytes(128)) . "\n# Encrypted with ROT1337";
            case 'lorem':
            default:
                return Str::random(100) . "\n\n" . Str::random(200);
        }
    }

    /**
     * Define the command's schedule.
     */
    public function schedule(Schedule $schedule): void
    {
        // Optional
    }
}
