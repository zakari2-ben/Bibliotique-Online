<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;
use PHPUnit\Framework\Attributes\AfterClass;
use RuntimeException;
use Symfony\Component\Process\Process;

abstract class DuskTestCase extends BaseTestCase
{
    protected static ?Process $serverProcess = null;

    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        static::startLaravelServer();

        if (! static::runningInSail()) {
            static::startChromeDriver(['--port=9515']);
        }
    }

    /**
     * Stop the Laravel development server started for Dusk.
     */
    #[AfterClass]
    public static function stopLaravelServer(): void
    {
        if (static::$serverProcess?->isRunning()) {
            static::$serverProcess->stop();
        }
    }

    /**
     * Start the Laravel development server when Dusk is run directly.
     */
    protected static function startLaravelServer(): void
    {
        if (static::serverIsRunning('127.0.0.1', 8000)) {
            return;
        }

        static::$serverProcess = new Process([
            PHP_BINARY,
            'artisan',
            'serve',
            '--host=127.0.0.1',
            '--port=8000',
            '--no-reload',
        ], dirname(__DIR__));

        static::$serverProcess->disableOutput();
        static::$serverProcess->start();

        $startedAt = microtime(true);

        while (! static::serverIsRunning('127.0.0.1', 8000)) {
            if (! static::$serverProcess->isRunning()) {
                throw new RuntimeException('Unable to start the Laravel development server for Dusk.');
            }

            if (microtime(true) - $startedAt > 15) {
                static::$serverProcess->stop();

                throw new RuntimeException('Timed out while starting the Laravel development server for Dusk.');
            }

            usleep(100000);
        }
    }

    /**
     * Determine if the local Dusk server is reachable.
     */
    protected static function serverIsRunning(string $host, int $port): bool
    {
        $connection = @fsockopen($host, $port, $errorCode, $errorMessage, 1);

        if ($connection === false) {
            return false;
        }

        fclose($connection);

        return true;
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
            '--disable-search-engine-choice-screen',
            '--disable-smooth-scrolling',
        ])->unless($this->hasHeadlessDisabled(), function (Collection $items) {
            return $items->merge([
                '--disable-gpu',
                '--headless=new',
            ]);
        })->all());

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://localhost:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }
}
