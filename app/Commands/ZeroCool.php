<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use Illuminate\Support\Arr;

class ZeroCool extends Command
{
    /**
     * The signature of the command.
     */
    protected $signature = 'zero-cool {--setup : Load default hacking setup} {--profile : Show hacker profile} {--legacy : Show legacy mode}';

    /**
     * The description of the command.
     */
    protected $description = 'The signature command - stylized ASCII logo and moody quotes from Dade Murphy.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('');
        
        if ($this->option('setup')) {
            $this->loadHackingSetup();
        } elseif ($this->option('profile')) {
            $this->showHackerProfile();
        } elseif ($this->option('legacy')) {
            $this->showLegacyMode();
        } else {
            $this->displayZeroCoolBanner();
            $this->displayMoodyQuote();
        }

        return self::SUCCESS;
    }

    /**
     * Display the main Zero Cool banner.
     */
    protected function displayZeroCoolBanner(): void
    {
        $banner = [
            '███████╗███████╗██████╗  ██████╗      ██████╗ ██████╗  ██████╗ ██╗     ',
            '╚══███╔╝██╔════╝██╔══██╗██╔═══██╗    ██╔════╝██╔═══██╗██╔═══██╗██║     ',
            '  ███╔╝ █████╗  ██████╔╝██║   ██║    ██║     ██║   ██║██║   ██║██║     ',
            ' ███╔╝  ██╔══╝  ██╔══██╗██║   ██║    ██║     ██║   ██║██║   ██║██║     ',
            '███████╗███████╗██║  ██║╚██████╔╝    ╚██████╗╚██████╔╝╚██████╔╝███████╗',
            '╚══════╝╚══════╝╚═╝  ╚═╝ ╚═════╝      ╚═════╝ ╚═════╝  ╚═════╝ ╚══════╝',
            '',
            '                    ▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄▄',
            '                   ██                                 ██',
            '                   ██    D A D E   M U R P H Y        ██',
            '                   ██         aka Zero Cool           ██',
            '                   ██                                 ██',
            '                    ▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀▀',
        ];

        foreach ($banner as $line) {
            $this->line($this->colorize($line, 'cyan'));
        }
        
        $this->line('');
        $this->line($this->colorize('🏆 "Crashed fifteen hundred and seven computers in one day"', 'yellow'));
        $this->line($this->colorize('🚫 "Banned from owning or operating a computer until my 18th birthday"', 'red'));
        $this->line($this->colorize('💻 "Greatest hacker that ever lived"', 'green'));
    }

    /**
     * Load default hacking setup.
     */
    protected function loadHackingSetup(): void
    {
        $this->info('🚀 Loading Zero Cool\'s default hacking setup...');
        $this->line('');

        $setupSteps = [
            'Initializing terminal environment...',
            'Loading custom aliases and functions...',
            'Configuring network tools...',
            'Setting up encryption protocols...',
            'Activating stealth mode...',
            'Loading social engineering modules...',
            'Connecting to underground networks...',
            'Ready for elite hacking operations...',
        ];

        foreach ($setupSteps as $step) {
            $this->line('📡 ' . $step);
            usleep(rand(200000, 600000));
            $this->line($this->colorize('   ✅ Complete', 'green'));
        }

        $this->line('');
        $this->line($this->colorize('🎯 ZERO COOL HACKING ENVIRONMENT LOADED', 'cyan'));
        $this->line('');
        
        $this->displayAvailableTools();
    }

    /**
     * Show hacker profile.
     */
    protected function showHackerProfile(): void
    {
        $this->line($this->colorize('┌─ HACKER PROFILE ──────────────────────────┐', 'cyan'));
        $this->line($this->colorize('│                                           │', 'cyan'));
        $this->line($this->colorize('│  Handle: Zero Cool                        │', 'cyan'));
        $this->line($this->colorize('│  Real Name: Dade Murphy                   │', 'cyan'));
        $this->line($this->colorize('│  Age: 18 (as of 1995)                     │', 'cyan'));
        $this->line($this->colorize('│  Location: New York City                  │', 'cyan'));
        $this->line($this->colorize('│  School: Stanton High School              │', 'cyan'));
        $this->line($this->colorize('│                                           │', 'cyan'));
        $this->line($this->colorize('│  Criminal Record:                         │', 'cyan'));
        $this->line($this->colorize('│  • Crashed 1507 computers (age 11)        │', 'cyan'));
        $this->line($this->colorize('│  • Caused 7-point drop in NYSE            │', 'cyan'));
        $this->line($this->colorize('│  • Computer ban until 18th birthday       │', 'cyan'));
        $this->line($this->colorize('│                                           │', 'cyan'));
        $this->line($this->colorize('│  Specialties:                             │', 'cyan'));
        $this->line($this->colorize('│  • Social Engineering                     │', 'cyan'));
        $this->line($this->colorize('│  • System Penetration                     │', 'cyan'));
        $this->line($this->colorize('│  • Phone Phreaking                        │', 'cyan'));
        $this->line($this->colorize('│  • Cookie Cutter Exploits                 │', 'cyan'));
        $this->line($this->colorize('│                                           │', 'cyan'));
        $this->line($this->colorize('│  Status: ELITE                            │', 'cyan'));
        $this->line($this->colorize('│                                           │', 'cyan'));
        $this->line($this->colorize('└───────────────────────────────────────────┘', 'cyan'));
        
        $this->line('');
        $this->displayPersonalityTraits();
    }

    /**
     * Show legacy mode with retro styling.
     */
    protected function showLegacyMode(): void
    {
        $this->line($this->colorize('═══════════════════════════════════════════════════════', 'green'));
        $this->line($this->colorize('    ZERO COOL LEGACY TERMINAL v1.995 - AMSTRAD MODE    ', 'green'));
        $this->line($this->colorize('═══════════════════════════════════════════════════════', 'green'));
        $this->line('');
        
        $this->line($this->colorize('SYSTEM INFORMATION:', 'yellow'));
        $this->line('• CPU: Intel 486DX2/66');
        $this->line('• RAM: 8 MB');
        $this->line('• HDD: 540 MB');
        $this->line('• Modem: 28.8k baud');
        $this->line('• OS: MS-DOS 6.22 / Windows 3.11');
        $this->line('');
        
        $this->line($this->colorize('LOADED TSR PROGRAMS:', 'yellow'));
        $this->line('• COOKIE.EXE - Cookie cutter exploit tool');
        $this->line('• PHREAK.COM - Phone line analyzer');
        $this->line('• GIBSON.SYS - Mainframe access driver');
        $this->line('• RABBIT.TSR - Virus replication module');
        $this->line('');
        
        $this->line($this->colorize('BBS CONNECTIONS:', 'yellow'));
        $this->line('• Underground Phreaker Network');
        $this->line('• Elite Hackers Anonymous');
        $this->line('• 2600 Magazine Board');
        $this->line('• Legion of Doom Archive');
        $this->line('');
        
        $this->line($this->colorize('Ready for 90s hacking operations...', 'green'));
        $this->line($this->colorize('Type HELP for available DOS commands', 'cyan'));
    }

    /**
     * Display available tools in the setup.
     */
    protected function displayAvailableTools(): void
    {
        $tools = [
            'whoami' => 'Identify your hacker alias and daily quote',
            'hack-the-planet' => 'Global hack simulation with ASCII globe',
            'gibson' => 'Access the Gibson mainframe simulator',
            'phreak' => 'Phone phreaking techniques and demos',
            'nmap-lite' => 'Network port scanner with retro styling',
            'acid-burn' => 'System diagnostics with attitude',
            'garbage' => 'Generate junk files for confusion',
            'god' => 'Ultimate system control and omniscience',
            'inspire' => 'Motivational quotes for hackers',
        ];

        $this->line($this->colorize('🛠️  AVAILABLE HACKING TOOLS:', 'yellow'));
        $this->line('');
        
        foreach ($tools as $command => $description) {
            $this->line(sprintf('  %-15s %s', 
                $this->colorize($command, 'green'), 
                $description
            ));
        }
        
        $this->line('');
        $this->comment('💡 Use --profile to see Zero Cool\'s hacker profile');
        $this->comment('💡 Use --legacy for retro 1995 terminal mode');
    }

    /**
     * Display personality traits and characteristics.
     */
    protected function displayPersonalityTraits(): void
    {
        $traits = [
            '🧠 Brilliant but rebellious',
            '😎 Natural leader among hackers',
            '💔 Troubled past with authority',
            '🎯 Obsessed with the challenge',
            '🤝 Loyal to friends and crew',
            '⚡ Quick thinking under pressure',
            '🎮 Treats hacking like a game',
            '🔥 "Hack the planet" mentality',
        ];

        $this->line($this->colorize('🎭 PERSONALITY PROFILE:', 'yellow'));
        foreach ($traits as $trait) {
            $this->line('  ' . $trait);
        }
    }

    /**
     * Display a moody quote from Dade Murphy.
     */
    protected function displayMoodyQuote(): void
    {
        $quotes = [
            [
                'quote'   => 'This is our world now... the world of the electron and the switch, the beauty of the baud.',
                'context' => 'Manifesto'
            ],
            [
                'quote'   => 'We make use of a service already existing without paying for what could be dirt-cheap if it wasn\'t run by profiteering gluttons.',
                'context' => 'Philosophy'
            ],
            [
                'quote'   => 'You bet your ass we\'re all alike... we\'ve been spoon-fed baby food at school when we hungered for steak.',
                'context' => 'Rebellion'
            ],
            [
                'quote'   => 'We exist without skin color, without nationality, without religious bias... and you call us criminals.',
                'context' => 'Digital Identity'
            ],
            [
                'quote'   => 'Yes, I am a criminal. My crime is that of curiosity.',
                'context' => 'Self-reflection'
            ],
            [
                'quote'   => 'Hack the planet!',
                'context' => 'Battle cry'
            ],
            [
                'quote'   => 'Mess with the best, die like the rest.',
                'context' => 'Warning'
            ],
            [
                'quote'   => 'I\'m elite.',
                'context' => 'Confidence'
            ],
        ];

        $selectedQuote = Arr::random($quotes);

        $this->line('');
        $this->line($this->colorize('💭 Zero Cool says:', 'magenta'));
        $this->line($this->colorize('"' . $selectedQuote['quote'] . '"', 'white'));
        $this->line($this->colorize('   — ' . $selectedQuote['context'], 'gray'));
        $this->line('');

        $this->comment('💡 Use --setup to load your hacking environment');
        $this->comment('💡 Use --profile to see your complete hacker dossier');
        $this->comment('💡 Use --legacy for authentic 1995 terminal experience');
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
            'cyan'    => "\033[0;36m",
            'magenta' => "\033[0;35m",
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
        // Zero Cool operates on his own schedule
    }
}
