<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use Illuminate\Support\Arr;

class Gibson extends Command
{
    /**
     * The signature of the command.
     */
    protected $signature = 'gibson {--access : Attempt mainframe access} {--shell : Enter Gibson shell mode}';

    /**
     * The description of the command.
     */
    protected $description = 'Fake "mainframe access" simulator with Gibson-style commands and 3D ASCII visualizations.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('');
        $this->displayGibsonBanner();
        $this->line('');

        if ($this->option('access')) {
            $this->attemptMainframeAccess();
        } elseif ($this->option('shell')) {
            $this->enterGibsonShell();
        } else {
            $this->displayGibsonInfo();
        }

        return self::SUCCESS;
    }

    /**
     * Display Gibson mainframe banner.
     */
    protected function displayGibsonBanner(): void
    {
        $this->line($this->colorize('┌─────────────────────────────────────┐', 'cyan'));
        $this->line($this->colorize('│        GIBSON SUPERCOMPUTER         │', 'cyan'));
        $this->line($this->colorize('│         ELLINGSON MINERAL           │', 'cyan'));
        $this->line($this->colorize('│      "HACK THE GIBSON" v2.95        │', 'cyan'));
        $this->line($this->colorize('└─────────────────────────────────────┘', 'cyan'));
    }

    /**
     * Attempt mainframe access with dramatic effects.
     */
    protected function attemptMainframeAccess(): void
    {
        $this->info('🔐 Attempting Gibson mainframe access...');
        $this->line('');

        $steps = [
            'Scanning for vulnerabilities...',
            'Bypassing ICE protocols...',
            'Injecting cookie cutter...',
            'Penetrating mainframe firewall...',
            'Accessing garbage files...',
            'Downloading the virus...',
            'CRASH AND BURN!',
        ];

        foreach ($steps as $step) {
            $this->line('📡 ' . $step);
            usleep(rand(300000, 800000));
            
            if ($step === 'CRASH AND BURN!') {
                $this->line($this->colorize('   🔥 GIBSON OVERLOAD DETECTED!', 'red'));
                $this->displayCrashSequence();
            } else {
                $this->line($this->colorize('   ✅ Complete', 'green'));
            }
        }
    }

    /**
     * Enter interactive Gibson shell mode.
     */
    protected function enterGibsonShell(): void
    {
        $this->info('🖥️  Entering Gibson Shell Mode...');
        $this->line('');
        $this->comment('Type "help" for commands, "exit" to quit');
        $this->line('');

        $commands = [
            'help'                   => 'Show available commands',
            'ls'                     => 'List garbage files',
            'cat da_vinci_virus.exe' => 'Display virus payload',
            'ps aux'                 => 'Show running processes',
            'whoami'                 => 'Current user information', 
            'uptime'                 => 'System uptime',
            'logout'                 => 'Exit Gibson shell',
            'exit'                   => 'Exit Gibson shell',
        ];

        while (true) {
            $input = $this->ask($this->colorize('gibson@mainframe:~$ ', 'green'));
            
            if (in_array($input, ['exit', 'logout', 'quit'])) {
                $this->line($this->colorize('Connection to Gibson terminated.', 'yellow'));
                break;
            }

            switch ($input) {
                case 'help':
                    foreach ($commands as $cmd => $desc) {
                        $this->line($this->colorize("  $cmd", 'cyan') . " - $desc");
                    }
                    break;
                
                case 'ls':
                    $this->displayGarbageFiles();
                    break;
                
                case 'cat da_vinci_virus.exe':
                    $this->displayVirusPayload();
                    break;
                
                case 'ps aux':
                    $this->displayProcesses();
                    break;
                
                case 'whoami':
                    $this->line('root');
                    break;
                
                case 'uptime':
                    $this->line('up 1337 days, 13:37, 42 users, load average: 0.95, 1.23, 4.56');
                    break;
                
                default:
                    $this->line($this->colorize("gibson: command not found: $input", 'red'));
                    break;
            }
            $this->line('');
        }
    }

    /**
     * Display Gibson system information.
     */
    protected function displayGibsonInfo(): void
    {
        $this->info('🏢 Gibson Supercomputer Information:');
        $this->line('');
        $this->line('• CPU: Cray X-MP (25.6 GFLOPS)');
        $this->line('• RAM: 128 MB ECC');
        $this->line('• Storage: 10 GB RAID array');
        $this->line('• Network: T3 connection');
        $this->line('• OS: UNIX System V');
        $this->line('• Security: ICE intrusion countermeasures');
        $this->line('');
        $this->comment('💡 Use --access to hack the mainframe');
        $this->comment('💡 Use --shell to enter interactive mode');
    }

    /**
     * Display dramatic crash sequence.
     */
    protected function displayCrashSequence(): void
    {
        $this->line('');
        $crash = [
            '███████ SYSTEM OVERLOAD ███████',
            '▓▓▓▓▓▓▓ CORE DUMP INITIATED ▓▓▓▓▓▓▓',
            '▒▒▒▒▒▒▒ COOLING SYSTEMS FAILING ▒▒▒▒▒▒▒',
            '░░░░░░░ EVACUATION RECOMMENDED ░░░░░░░',
        ];

        foreach ($crash as $line) {
            $this->line($this->colorize($line, 'red'));
            usleep(200000);
        }
        $this->line('');
    }

    /**
     * Display fake garbage files.
     */
    protected function displayGarbageFiles(): void
    {
        $files = [
            'da_vinci_virus.exe',
            'garbage_file_1.dat',
            'garbage_file_2.dat', 
            'ellingson_payroll.db',
            'oil_tanker_ballast.cfg',
            'secret_service_trace.log',
        ];

        foreach ($files as $file) {
            $size = rand(1024, 999999);
            $this->line($this->colorize(sprintf("%-25s %8d bytes", $file, $size), 'yellow'));
        }
    }

    /**
     * Display virus payload information.
     */
    protected function displayVirusPayload(): void
    {
        $this->line($this->colorize('=== DA VINCI VIRUS PAYLOAD ===', 'red'));
        $this->line('');
        $this->line('Target: Ellingson Mineral Oil Tankers');
        $this->line('Payload: Ballast tank overflow');
        $this->line('Trigger: September 15th, 1995');
        $this->line('Author: Eugene "The Plague" Belford');
        $this->line('');
        $this->line($this->colorize('⚠️  VIRUS DETECTED - QUARANTINE INITIATED', 'red'));
    }

    /**
     * Display fake system processes.
     */
    protected function displayProcesses(): void
    {
        $processes = [
            ['root', '1', 'init'],
            ['root', '42', 'garbage_collector'],
            ['plague', '1337', 'da_vinci_virus'],
            ['root', '666', 'ice_protocol'],
            ['daemon', '2600', 'phone_phreak'],
            ['crash', '8080', 'cookie_cutter'],
        ];

        $this->line($this->colorize('USER    PID   COMMAND', 'cyan'));
        foreach ($processes as [$user, $pid, $cmd]) {
            $this->line(sprintf("%-8s %-6s %s", $user, $pid, $cmd));
        }
    }

    /**
     * Colorize text output.
     */
    protected function colorize(string $text, string $color): string
    {
        $colors = [
            'red'    => "\033[0;31m",
            'green'  => "\033[0;32m",
            'yellow' => "\033[1;33m",
            'cyan'   => "\033[0;36m",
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
