<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use Illuminate\Support\Arr;

class InspireCommand extends Command
{
    /**
     * The signature of the command.
     */
    protected $signature = 'inspire {--hacker : Show hacker-specific quotes} {--movie : Show movie quotes only}';

    /**
     * The description of the command.
     */
    protected $description = 'Display inspiring quotes from the world of hacking and the movie Hackers.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('');
        
        if ($this->option('hacker')) {
            $this->displayHackerQuotes();
        } elseif ($this->option('movie')) {
            $this->displayMovieQuotes();
        } else {
            $this->displayRandomInspiration();
        }

        return self::SUCCESS;
    }

    /**
     * Display hacker-specific inspirational quotes.
     */
    protected function displayHackerQuotes(): void
    {
        $hackerQuotes = [
            [
                'quote'  => 'The best way to accelerate your computer is to throw it out the window.',
                'author' => 'Anonymous Hacker'
            ],
            [
                'quote'  => 'Real hackers don\'t take damage; they just get more creative.',
                'author' => 'Digital Underground'
            ],
            [
                'quote'  => 'To err is human; to really screw up requires the root password.',
                'author' => 'Hacker Wisdom'
            ],
            [
                'quote'  => 'There are only 10 types of people: those who understand binary and those who don\'t.',
                'author' => 'Classic Geek'
            ],
            [
                'quote'  => 'The Internet treats censorship as damage and routes around it.',
                'author' => 'John Gilmore'
            ],
            [
                'quote'  => 'Information wants to be free.',
                'author' => 'Stewart Brand'
            ],
            [
                'quote'  => 'Privacy is not something that I\'m merely entitled to, it\'s an absolute prerequisite.',
                'author' => 'Marlon Brando'
            ],
        ];

        $quote = Arr::random($hackerQuotes);
        $this->displayQuote($quote['quote'], $quote['author'], 'cyan');
    }

    /**
     * Display movie quotes from Hackers.
     */
    protected function displayMovieQuotes(): void
    {
        $movieQuotes = [
            [
                'quote'  => 'Hack the planet!',
                'author' => 'Dade Murphy (Zero Cool)'
            ],
            [
                'quote'  => 'This is our world now... the world of the electron and the switch.',
                'author' => 'Zero Cool'
            ],
            [
                'quote'  => 'Mess with the best, die like the rest.',
                'author' => 'Dade Murphy'
            ],
            [
                'quote'  => 'There is no right and wrong. There\'s only fun and boring.',
                'author' => 'Kate Libby (Acid Burn)'
            ],
            [
                'quote'  => 'I don\'t play well with others.',
                'author' => 'Acid Burn'
            ],
            [
                'quote'  => 'We are Samurai... the Keyboard Cowboys.',
                'author' => 'The Mentor'
            ],
            [
                'quote'  => 'The pool on the roof must have a leak.',
                'author' => 'Cereal Killer'
            ],
            [
                'quote'  => 'Never fear, I is here!',
                'author' => 'Phantom Phreak'
            ],
            [
                'quote'  => 'Spandex - it\'s a privilege, not a right.',
                'author' => 'Cereal Killer'
            ],
            [
                'quote'  => 'I have a snack. It\'s a snack. I have a snack.',
                'author' => 'Emmanuel Goldstein'
            ],
        ];

        $quote = Arr::random($movieQuotes);
        $this->displayQuote($quote['quote'], $quote['author'], 'green');
    }

    /**
     * Display random inspiration from both categories.
     */
    protected function displayRandomInspiration(): void
    {
        $allQuotes = [
            // Technical inspiration
            [
                'quote'  => 'Any sufficiently advanced technology is indistinguishable from magic.',
                'author' => 'Arthur C. Clarke'
            ],
            [
                'quote'  => 'The best way to predict the future is to invent it.',
                'author' => 'Alan Kay'
            ],
            [
                'quote'  => 'Talk is cheap. Show me the code.',
                'author' => 'Linus Torvalds'
            ],
            [
                'quote'  => 'Programs must be written for people to read, and only incidentally for machines to execute.',
                'author' => 'Harold Abelson'
            ],
            // Movie quotes
            [
                'quote'  => 'Hack the planet!',
                'author' => 'Zero Cool'
            ],
            [
                'quote'  => 'This is our world now... the world of the electron and the switch.',
                'author' => 'Zero Cool'
            ],
            // Motivational
            [
                'quote'  => 'The only way to do great work is to love what you do.',
                'author' => 'Steve Jobs'
            ],
            [
                'quote'  => 'Innovation distinguishes between a leader and a follower.',
                'author' => 'Steve Jobs'
            ],
        ];

        $quote = Arr::random($allQuotes);
        $this->displayQuote($quote['quote'], $quote['author'], 'magenta');
    }

    /**
     * Display a formatted quote.
     */
    protected function displayQuote(string $quote, string $author, string $color): void
    {
        $this->line($this->colorize('┌' . str_repeat('─', 60) . '┐', $color));
        
        // Word wrap the quote to fit within the box
        $lines = $this->wrapText($quote, 56);
        foreach ($lines as $line) {
            $this->line($this->colorize('│ ' . str_pad($line, 58) . ' │', $color));
        }
        
        $this->line($this->colorize('│' . str_repeat(' ', 60) . '│', $color));
        $authorLine = '— ' . $author;
        $this->line($this->colorize('│ ' . str_pad($authorLine, 58, ' ', STR_PAD_LEFT) . ' │', $color));
        $this->line($this->colorize('└' . str_repeat('─', 60) . '┘', $color));
        
        $this->line('');
        $this->line($this->colorize('💡 Pro tip: Use --hacker for hacker quotes or --movie for movie quotes', 'yellow'));
    }

    /**
     * Wrap text to specified width.
     */
    protected function wrapText(string $text, int $width): array
    {
        $words       = explode(' ', $text);
        $lines       = [];
        $currentLine = '';

        foreach ($words as $word) {
            if (strlen($currentLine . ' ' . $word) <= $width) {
                $currentLine .= ($currentLine ? ' ' : '') . $word;
            } else {
                if ($currentLine) {
                    $lines[] = $currentLine;
                }
                $currentLine = $word;
            }
        }
        
        if ($currentLine) {
            $lines[] = $currentLine;
        }

        return $lines;
    }

    /**
     * Colorize text output.
     */
    protected function colorize(string $text, string $color): string
    {
        $colors = [
            'cyan'    => "\033[0;36m",
            'green'   => "\033[0;32m",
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
        // Schedule daily inspiration at 9 AM
        // $schedule->command(static::class)->dailyAt('09:00');
    }
}
