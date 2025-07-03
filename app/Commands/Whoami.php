<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use Illuminate\Support\Arr;

class Whoami extends Command
{
    /**
     * The signature of the command.
     *
     * @var string
     */
    protected $signature = 'whoami';

    /**
     * The description of the command.
     *
     * @var string
     */
    protected $description = 'Identify your hacker alias, terminal theme, and daily quote.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $aliases = [
            'crash_override',
            'zero_cool',
            'acid_burn',
            'cereal_killer',
            'phantom_phreak',
            'lord_nikon',
            'cyberghost',
            'opt1mus-pr1me',
            'rootkit',
            'byte_bandit',
        ];

        $themes = [
            'CRT Green',
            'Cyberpunk Neon',
            'Ice Blue',
            'Monochrome Matrix',
            'Terminal Orange',
            'Rainbow ANSI',
            '2600 Mode 👽',
            'Hacker Noir',
        ];

        $quotes = [
            'Hack the planet!',
            'Mess with the best, die like the rest.',
            'There is no right and wrong. There\'s only fun and boring.',
            'I\'m taking over a TV network. It\'s my first big score.',
            'This is our world now... the world of the electron and the switch.',
            'I don\'t play well with others.',
            'The Plague? He\'s a dick.',
            'We are Samurai… the Keyboard Cowboys.',
        ];

        $alias = Arr::random($aliases);
        $theme = Arr::random($themes);
        $quote = Arr::random($quotes);

        $this->line('');
        $this->displayBanner($alias);
        $this->line('');

        $this->info($this->colorize('👨‍💻  Alias:   ', 'cyan') . $alias);
        $this->info($this->colorize('🎨  Theme:   ', 'magenta') . $theme);
        $this->info($this->colorize('💬  Quote:   ', 'yellow') . '"' . $quote . '"');
        $this->line('');

        return self::SUCCESS;
    }

    /**
     * Optional: Show figlet-style banner if system supports it.
     */
    protected function displayBanner(string $alias): void
    {
        if (shell_exec('which toilet')) {
            system('toilet -f future "' . $alias . '" --gay');
        } elseif (shell_exec('which figlet')) {
            system('figlet "' . $alias . '"');
        } else {
            $this->info(strtoupper($alias));
        }
    }

    /**
     * Basic ANSI color support.
     */
    protected function colorize(string $text, string $color): string
    {
        $colors = [
            'cyan'    => "\033[0;36m",
            'magenta' => "\033[0;35m",
            'yellow'  => "\033[1;33m",
            'reset'   => "\033[0m",
        ];

        return $colors[$color] . $text . $colors['reset'];
    }

    /**
     * Define the command's schedule.
     */
    public function schedule(Schedule $schedule): void
    {
        // Optional future use
    }
}
