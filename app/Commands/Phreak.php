<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use Illuminate\Support\Arr;

class Phreak extends Command
{
    /**
     * The signature of the command.
     */
    protected $signature = 'phreak {--demo : Play a simulated tone-dialing phreak demo}';

    /**
     * The description of the command.
     */
    protected $description = 'Simulate old-school phone phreaking techniques and tricks (educational use only).';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('');
        $this->info('📞 Welcome to the Zero-Cool Phreak Terminal');
        $this->line('🔒 For educational + historical reference only.');
        $this->line('');

        if ($this->option('demo')) {
            $this->runPhreakDemo();
        }

        $this->displayRandomPhreakTechnique();

        return self::SUCCESS;
    }

    /**
     * Print a random phreaking method from the old-school scene.
     */
    protected function displayRandomPhreakTechnique(): void
    {
        $methods = [
            [
                'title' => 'Blue Box',
                'desc'  => 'Generated 2600 Hz tones to seize control of trunk lines and make free calls. Used by Captain Crunch and others.',
            ],
            [
                'title' => 'Red Box',
                'desc'  => 'Simulated coin tones to trick payphones into thinking coins were inserted. Built using modified tone dialers.',
            ],
            [
                'title' => 'Black Box',
                'desc'  => 'Attached to the home line to suppress the "click" heard when calls connected — used to avoid billing.',
            ],
            [
                'title' => '2600 Magazine',
                'desc'  => 'The go-to zine for hackers + phreaks. Shared tricks, tools, and underground knowledge.',
            ],
            [
                'title' => 'Diverters',
                'desc'  => 'Used commercial voicemail and call-forwarding systems as “bounce” points for untraceable calls.',
            ],
            [
                'title' => 'Beige Box',
                'desc'  => 'Basically a lineman\'s handset. Let you tap into external phone boxes and listen to or place calls.',
            ],
            [
                'title' => 'Whistle Phreaking',
                'desc'  => 'The Cap\'n Crunch whistle in cereal boxes produced a perfect 2600Hz tone. That tone seized trunk lines.',
            ],
        ];

        $pick = Arr::random($methods);

        $this->line($this->colorize("\n🎤  Technique:  " . $pick['title'], 'cyan'));
        $this->line($this->colorize("📚  Description: " . $pick['desc'], 'gray'));
        $this->line('');
    }

    /**
     * Simulate a tone dialer sequence for demo effect.
     */
    protected function runPhreakDemo(): void
    {
        $this->line('');
        $this->info('🔊 Simulating Blue Box dialer...');

        $tones = ['2600Hz', '1', '0', 'KP', 'ST', '3', '3', '4', '5', '7', '8'];
        foreach ($tones as $tone) {
            $this->line('📟 Tone: ' . $tone);
            usleep(rand(100000, 300000));
        }

        $this->line($this->colorize("\n📡  Signal sent. Trunk line seized.\n", 'yellow'));
    }

    protected function colorize(string $text, string $color): string
    {
        $colors = [
            'gray'   => "\033[0;37m",
            'cyan'   => "\033[0;36m",
            'yellow' => "\033[1;33m",
            'reset'  => "\033[0m",
        ];

        return $colors[$color] . $text . $colors['reset'];
    }

    /**
     * Define the command's schedule.
     */
    public function schedule(Schedule $schedule): void
    {
        // Optional
    }
}
