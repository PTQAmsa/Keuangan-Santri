<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/uji-alamat-ip', fn (Request $request): string => $request->ip().' '.($request->isSecure() ? 'https' : 'http'));
    }

    /**
     * Batas percobaan login memakai IP pengunjung, jadi header X-Forwarded-For
     * dari koneksi langsung tidak boleh bisa memalsukannya.
     */
    public function test_forwarded_headers_are_ignored_when_no_proxy_is_configured(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
            ->withHeaders(['X-Forwarded-For' => '203.0.113.9', 'X-Forwarded-Proto' => 'https'])
            ->get('/uji-alamat-ip')
            ->assertOk()
            ->assertSeeText('198.51.100.7 http');
    }

    public function test_forwarded_headers_are_honoured_for_a_configured_proxy(): void
    {
        config(['app.trusted_proxies' => '10.0.0.0/8, 198.51.100.7']);
        (new AppServiceProvider($this->app))->boot();

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
            ->withHeaders(['X-Forwarded-For' => '203.0.113.9', 'X-Forwarded-Proto' => 'https'])
            ->get('/uji-alamat-ip')
            ->assertOk()
            ->assertSeeText('203.0.113.9 https');
    }

    public function test_forwarded_headers_from_an_unlisted_address_are_still_ignored(): void
    {
        config(['app.trusted_proxies' => '198.51.100.7']);
        (new AppServiceProvider($this->app))->boot();

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.50'])
            ->withHeaders(['X-Forwarded-For' => '203.0.113.9'])
            ->get('/uji-alamat-ip')
            ->assertOk()
            ->assertSeeText('192.0.2.50 http');
    }
}
