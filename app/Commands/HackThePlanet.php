<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use Illuminate\Support\Arr;

class HackThePlanet extends Command
{
    /**
     * The signature of the command.
     */
    protected $signature = 'hack-the-planet {--animate : Show full animation sequence} {--globe : Display ASCII globe}';

    /**
     * The description of the command.
     */
    protected $description = 'A fun command that displays an ASCII globe, runs a pseudo-hack animation, and outputs motivational hacker quotes.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('');
        $this->displayHackBanner();
        $this->line('');

        if ($this->option('globe')) {
            $this->displayAsciiGlobe();
        } elseif ($this->option('animate')) {
            $this->runFullAnimation();
        } else {
            $this->runBasicHackSequence();
        }

        $this->displayMotivationalQuote();

        return self::SUCCESS;
    }

    /**
     * Display the main hack banner.
     */
    protected function displayHackBanner(): void
    {
        $banner = [
            '██╗  ██╗ █████╗  ██████╗██╗  ██╗    ████████╗██╗  ██╗███████╗',
            '██║  ██║██╔══██╗██╔════╝██║ ██╔╝    ╚══██╔══╝██║  ██║██╔════╝',
            '███████║███████║██║     █████╔╝        ██║   ███████║█████╗  ',
            '██╔══██║██╔══██║██║     ██╔═██╗        ██║   ██╔══██║██╔══╝  ',
            '██║  ██║██║  ██║╚██████╗██║  ██╗       ██║   ██║  ██║███████╗',
            '╚═╝  ╚═╝╚═╝  ╚═╝ ╚═════╝╚═╝  ╚═╝       ╚═╝   ╚═╝  ╚═╝╚══════╝',
            '',
            '    ██████╗ ██╗      █████╗ ███╗   ██╗███████╗████████╗',
            '    ██╔══██╗██║     ██╔══██╗████╗  ██║██╔════╝╚══██╔══╝',
            '    ██████╔╝██║     ███████║██╔██╗ ██║█████╗     ██║   ',
            '    ██╔═══╝ ██║     ██╔══██║██║╚██╗██║██╔══╝     ██║   ',
            '    ██║     ███████╗██║  ██║██║ ╚████║███████╗   ██║   ',
            '    ╚═╝     ╚══════╝╚═╝  ╚═╝╚═╝  ╚═══╝╚══════╝   ╚═╝   ',
        ];

        foreach ($banner as $line) {
            $this->line($this->colorize($line, 'green'));
        }
    }

    /**
     * Run basic hack sequence.
     */
    protected function runBasicHackSequence(): void
    {
        $this->info('🌍 Initiating planetary hack sequence...');
        $this->line('');

        $targets = [
            'Pentagon mainframe',
            'Wall Street trading systems', 
            'Global satellite network',
            'International banking consortium',
            'Government surveillance grid',
            'Corporate data centers',
            'Social media algorithms',
        ];

        foreach ($targets as $target) {
            $this->line('🎯 Targeting: ' . $target);
            $this->simulateHackProgress();
            $this->line($this->colorize('   ✅ Access granted!', 'green'));
            $this->line('');
        }

        $this->displayGlobalHackComplete();
    }

    /**
     * Run full animation sequence.
     */
    protected function runFullAnimation(): void
    {
        $this->info('🎬 Full animation mode activated...');
        $this->line('');

        // Phase 1: World scan
        $this->animateWorldScan();
        
        // Phase 2: ASCII Globe
        $this->displayAsciiGlobe();
        
        // Phase 3: Network penetration
        $this->animateNetworkPenetration();
        
        // Phase 4: Global takeover
        $this->displayGlobalHackComplete();
    }

    /**
     * Animate world scanning.
     */
    protected function animateWorldScan(): void
    {
        $this->line($this->colorize('🛰️  Scanning global networks...', 'cyan'));
        
        $continents = [
            'North America', 'South America', 'Europe', 
            'Asia', 'Africa', 'Australia', 'Antarctica'
        ];

        foreach ($continents as $continent) {
            $this->line("   📡 Scanning $continent...");
            usleep(300000);
            $this->line($this->colorize("   🔍 Vulnerabilities found in $continent", 'yellow'));
        }
        $this->line('');
    }

    /**
     * Animate network penetration.
     */
    protected function animateNetworkPenetration(): void
    {
        $this->line($this->colorize('🔓 Penetrating global infrastructure...', 'red'));
        
        $systems = [
            'Financial networks',
            'Communication satellites',
            'Power grids',
            'Transportation systems',
            'Defense networks',
            'Internet backbone',
        ];

        foreach ($systems as $system) {
            $this->line("   ⚡ Compromising $system...");
            usleep(400000);
            $progress = str_repeat('█', rand(8, 20));
            $this->line($this->colorize("   [$progress] OWNED", 'green'));
        }
        $this->line('');
    }

    /**
     * Display ASCII globe.
     */
    protected function displayAsciiGlobe(): void
    {
        $globe = [
            '                 🌍',
            '            ,o88888',
            '         ,o8888888\'',
            '       ,8O88Pd8888"',
            '      ,oO8O8Pd888\'"',
            '     ,oOO8OOPd8O8O"',
            '    ,OOOO8OOPdOO8O"',
            '   ,OOOOO8OOPdOOOO"',
            '  ,OOOOOO8OOPdOOOO"',
            ' ,OOOOOOO8OOPdOOOO"',
            ' OOOOOOOO8OOPdOOOO"',
            ' OOOOOOOO8OOPdOOOO"',
            ' `OOOOOOOO8OOPdOO"',
            '  `OOOOOOOO8OOPd"',
            '   `OOOOOOOO8OOP"',
            '    `OOOOOOOO8O"',
            '     `OOOOOOOO"',
            '      `OOOOOO"',
            '       `OOOO"',
            '        `OO"',
            '         ""',
        ];

        $this->line($this->colorize('🌐 Global Network Map:', 'cyan'));
        foreach ($globe as $line) {
            $this->line($this->colorize($line, 'blue'));
            usleep(100000);
        }
        $this->line('');
    }

    /**
     * Simulate hack progress with progress bar.
     */
    protected function simulateHackProgress(): void
    {
        $steps    = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];
        $duration = rand(10, 20);
        
        for ($i = 0; $i < $duration; $i++) {
            $spinner  = $steps[$i % count($steps)];
            $progress = str_repeat('█', intval(($i / $duration) * 20));
            $spaces   = str_repeat('░', 20 - intval(($i / $duration) * 20));
            
            echo "\r   $spinner [$progress$spaces] " . intval(($i / $duration) * 100) . '%';
            usleep(100000);
        }
        echo "\r   ✅ [████████████████████] 100%\n";
    }

    /**
     * Display global hack completion.
     */
    protected function displayGlobalHackComplete(): void
    {
        $this->line($this->colorize('🎉 GLOBAL HACK COMPLETE! 🎉', 'green'));
        $this->line('');
        
        $achievements = [
            '🏆 All continental networks compromised',
            '💰 Global financial systems under control',
            '📡 Satellite communications hijacked',
            '⚡ Power grids synchronized',
            '🛡️ Defense networks neutralized',
            '🌐 Internet traffic routed through our servers',
        ];

        foreach ($achievements as $achievement) {
            $this->line($this->colorize($achievement, 'yellow'));
        }
        
        $this->line('');
        $this->line($this->colorize('🔥 THE PLANET HAS BEEN HACKED! 🔥', 'red'));
        $this->line($this->colorize('Zero Cool and crew would be proud.', 'white'));
        $this->line('');
    }

    /**
     * Display motivational hacker quote.
     */
    protected function displayMotivationalQuote(): void
    {
        $quotes = [
            '"Hack the planet!" - Dade Murphy (Zero Cool)',
            '"This is our world now... the world of the electron and the switch." - Zero Cool',
            '"We are Samurai... the Keyboard Cowboys." - The Mentor',
            '"Mess with the best, die like the rest." - Dade Murphy',
            '"There is no right and wrong. There\'s only fun and boring." - Kate Libby',
            '"I don\'t play well with others." - Acid Burn',
            '"The pool on the roof must have a leak." - Cereal Killer',
            '"Never fear, I is here!" - Phantom Phreak',
            '"Yo, Zero! You better check this out man!" - Lord Nikon',
        ];

        $quote = Arr::random($quotes);
        
        $this->line($this->colorize('💬 Hacker Wisdom:', 'magenta'));
        $this->line($this->colorize($quote, 'white'));
        $this->line('');
        $this->line($this->colorize('Remember: With great power comes great responsibility.', 'gray'));
        $this->line($this->colorize('Use your skills for good, not evil. 🛡️', 'gray'));
    }

    /**
     * Colorize text output.
     */
    protected function colorize(string $text, string $color): string
    {
        $colors = [
            'red'     => "\033[0;31m",
            'green'   => "\033[0;32m",
            'yellow'  => "\033[1;33m",
            'blue'    => "\033[0;34m",
            'magenta' => "\033[0;35m",
            'cyan'    => "\033[0;36m",
            'white'   => "\033[1;37m",
            'gray'    => "\033[0;37m",
            'reset'   => "\033[0m",
        ];

        return $colors[$color] . $text . $colors['reset'];
    }

    /**
     * Define the command's schedule.
     */
    public function schedule(Schedule $schedule): void
    {
        // Schedule daily planet hacking at midnight
        // $schedule->command(static::class)->dailyAt('00:00');
    }
}
