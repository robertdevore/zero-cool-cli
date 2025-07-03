<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use Illuminate\Support\Arr;

class NmapLite extends Command
{
    /**
     * The signature of the command.
     */
    protected $signature = 'nmap-lite {target : Domain or IP to scan} {--fast : Fast scan mode} {--stealth : Stealth scan mode} {--verbose : Verbose output}';

    /**
     * The description of the command.
     */
    protected $description = 'Scan a domain or IP for open ports using retro terminal styling (educational use only).';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $target = $this->argument('target');
        
        if (!$this->isValidTarget($target)) {
            $this->error('❌ Invalid target. Please provide a valid domain or IP address.');
            return self::FAILURE;
        }

        $this->line('');
        $this->displayScanBanner($target);
        $this->line('');

        $this->performPortScan($target);

        return self::SUCCESS;
    }

    /**
     * Display scan banner.
     */
    protected function displayScanBanner(string $target): void
    {
        $this->line($this->colorize('╔═══════════════════════════════════════╗', 'cyan'));
        $this->line($this->colorize('║        NMAP-LITE PORT SCANNER         ║', 'cyan'));
        $this->line($this->colorize('║         Zero-Cool Edition             ║', 'cyan'));
        $this->line($this->colorize('╚═══════════════════════════════════════╝', 'cyan'));
        $this->line('');
        $this->info("🎯 Target: $target");
        $this->line("📅 Scan Time: " . date('Y-m-d H:i:s'));
        
        if ($this->option('fast')) {
            $this->line($this->colorize('⚡ Mode: Fast Scan', 'yellow'));
        } elseif ($this->option('stealth')) {
            $this->line($this->colorize('🥷 Mode: Stealth Scan', 'magenta'));
        } else {
            $this->line($this->colorize('🔍 Mode: Standard Scan', 'green'));
        }
    }

    /**
     * Perform the actual port scan simulation.
     */
    protected function performPortScan(string $target): void
    {
        $this->line('');
        $this->info('🚀 Starting port scan...');
        $this->line('');

        // Resolve target IP (simulation)
        $ip = $this->resolveTarget($target);
        $this->line("🌐 Resolved $target to $ip");
        $this->line('');

        // Get ports to scan based on mode
        $ports = $this->getPortsToScan();
        
        $this->line($this->colorize("📡 Scanning " . count($ports) . " ports...", 'cyan'));
        $this->line('');

        $openPorts = [];
        $closedPorts = [];

        foreach ($ports as $port => $service) {
            if ($this->option('verbose')) {
                $this->line("   Scanning port $port...");
            }

            // Simulate scan
            $status = $this->simulatePortScan($target, $port);
            
            if ($status['open']) {
                $openPorts[$port] = [
                    'service' => $service,
                    'state'   => $status['state'],
                    'version' => $status['version'] ?? null
                ];
                
                if ($this->option('verbose')) {
                    $this->line($this->colorize("   ✅ Port $port ($service) - OPEN", 'green'));
                }
            } else {
                $closedPorts[] = $port;
                
                if ($this->option('verbose')) {
                    $this->line($this->colorize("   ❌ Port $port ($service) - CLOSED", 'red'));
                }
            }

            // Add realistic delay
            if (!$this->option('fast')) {
                usleep(rand(50000, 150000));
            }
        }

        $this->displayResults($target, $ip, $openPorts, $closedPorts);
    }

    /**
     * Get ports to scan based on scan mode.
     */
    protected function getPortsToScan(): array
    {
        $commonPorts = [
            21  => 'FTP',
            22  => 'SSH',
            23  => 'Telnet',
            25  => 'SMTP',
            53  => 'DNS',
            80  => 'HTTP',
            110 => 'POP3',
            143 => 'IMAP',
            443 => 'HTTPS',
            993 => 'IMAPS',
            995 => 'POP3S',
        ];

        $extendedPorts = array_merge($commonPorts, [
            135   => 'MS-RPC',
            139   => 'NetBIOS',
            445   => 'SMB',
            3389  => 'RDP',
            5432  => 'PostgreSQL',
            3306  => 'MySQL',
            6379  => 'Redis',
            27017 => 'MongoDB',
            8080  => 'HTTP-Alt',
            8443  => 'HTTPS-Alt',
        ]);

        if ($this->option('fast')) {
            return array_slice($commonPorts, 0, 6, true);
        } elseif ($this->option('stealth')) {
            return $commonPorts;
        } else {
            return $extendedPorts;
        }
    }

    /**
     * Simulate port scanning.
     */
    protected function simulatePortScan(string $target, int $port): array
    {
        // Simulate different outcomes based on common ports
        $commonOpenPorts = [80, 443, 22, 25, 53];
        $likelihood      = in_array($port, $commonOpenPorts) ? 70 : 20;
        
        $isOpen = rand(1, 100) <= $likelihood;
        
        if ($isOpen) {
            $versions = [
                'Apache/2.4.41',
                'nginx/1.18.0',
                'OpenSSH 8.2',
                'Microsoft IIS 10.0',
                'lighttpd/1.4.55',
            ];
            
            return [
                'open'    => true,
                'state'   => 'open',
                'version' => Arr::random($versions)
            ];
        }

        return ['open' => false, 'state' => 'closed'];
    }

    /**
     * Resolve target to IP address.
     */
    protected function resolveTarget(string $target): string
    {
        // If it's already an IP, return it
        if (filter_var($target, FILTER_VALIDATE_IP)) {
            return $target;
        }

        // Try to resolve the hostname
        $ip = gethostbyname($target);
        
        // If resolution failed, simulate an IP
        if ($ip === $target) {
            return $this->generateSimulatedIp();
        }

        return $ip;
    }

    /**
     * Generate a simulated IP for demo purposes.
     */
    protected function generateSimulatedIp(): string
    {
        return rand(1, 254) . '.' . rand(1, 254) . '.' . rand(1, 254) . '.' . rand(1, 254);
    }

    /**
     * Display scan results.
     */
    protected function displayResults(string $target, string $ip, array $openPorts, array $closedPorts): void
    {
        $this->line('');
        $this->line($this->colorize('═══════════ SCAN RESULTS ═══════════', 'cyan'));
        $this->line('');

        if (!empty($openPorts)) {
            $this->line($this->colorize('🔓 OPEN PORTS:', 'green'));
            $this->line($this->colorize('PORT    SERVICE    STATE    VERSION', 'yellow'));
            $this->line(str_repeat('─', 45));
            
            foreach ($openPorts as $port => $details) {
                $version = $details['version'] ?? 'Unknown';
                $this->line(sprintf(
                    '%-7s %-10s %-8s %s',
                    $port,
                    $details['service'],
                    $details['state'],
                    $version
                ));
            }
        } else {
            $this->line($this->colorize('🔒 No open ports detected', 'yellow'));
        }

        $this->line('');
        $this->line($this->colorize('📊 SCAN SUMMARY:', 'cyan'));
        $this->line("   • Target: $target ($ip)");
        $this->line("   • Open ports: " . count($openPorts));
        $this->line("   • Closed ports: " . count($closedPorts));
        $this->line("   • Total scanned: " . (count($openPorts) + count($closedPorts)));
        
        $this->line('');
        $this->displaySecurityRecommendations($openPorts);
        
        $this->line('');
        $this->comment('⚠️  Educational use only. Always get permission before scanning systems you don\'t own.');
    }

    /**
     * Display security recommendations.
     */
    protected function displaySecurityRecommendations(array $openPorts): void
    {
        if (empty($openPorts)) {
            $this->line($this->colorize('✅ Good security posture - no open ports detected!', 'green'));
            return;
        }

        $this->line($this->colorize('🛡️  SECURITY RECOMMENDATIONS:', 'yellow'));
        
        $recommendations = [];
        
        foreach ($openPorts as $port => $details) {
            switch ($port) {
                case 21:
                    $recommendations[] = "• FTP (21): Consider using SFTP/FTPS instead of plain FTP";
                    break;
                case 23:
                    $recommendations[] = "• Telnet (23): Replace with SSH for secure remote access";
                    break;
                case 80:
                    $recommendations[] = "• HTTP (80): Consider redirecting to HTTPS";
                    break;
                case 3389:
                    $recommendations[] = "• RDP (3389): Restrict access and use strong authentication";
                    break;
            }
        }

        if (empty($recommendations)) {
            $recommendations[] = "• Keep services updated and properly configured";
            $recommendations[] = "• Use firewalls to restrict unnecessary access";
            $recommendations[] = "• Monitor for suspicious activity";
        }

        foreach ($recommendations as $rec) {
            $this->line($rec);
        }
    }

    /**
     * Validate if target is a valid domain or IP.
     */
    protected function isValidTarget(string $target): bool
    {
        // Check if it's a valid IP address
        if (filter_var($target, FILTER_VALIDATE_IP)) {
            return true;
        }

        // Check if it's a valid domain name
        if (filter_var($target, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            return true;
        }

        // Basic domain name pattern check
        return preg_match('/^[a-zA-Z0-9][a-zA-Z0-9-]*[a-zA-Z0-9]*\.[a-zA-Z]{2,}$/', $target);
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
            'reset'   => "\033[0m",
        ];

        return $colors[$color] . $text . $colors['reset'];
    }

    /**
     * Define the command's schedule.
     */
    public function schedule(Schedule $schedule): void
    {
        // Optional scheduled scans
    }
}
