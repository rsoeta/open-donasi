<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // 1. JANGAN UBAH BARIS INI
        parent::initController($request, $response, $logger);

        // 2. PERBAIKAN: Gunakan service renderer untuk membagikan data secara global
        $settingModel = new \App\Models\SettingModel();

        // Menggunakan setVar agar variabel bisa diakses di semua View sebagai $global_settings
        \Config\Services::renderer()->setVar('global_settings', $settingModel->getAsArray());
    }

    // Fungsi mengubah HTML ke teks WA
    protected function htmlToWhatsApp($html)
    {
        $html = str_replace(['<p>', '<ul>', '<ol>'], "\n", $html);
        $html = str_replace(['</p>', '</ul>', '</ol>', '<br>', '<br/>'], "\n", $html);
        $html = str_replace(['<li>'], "- ", $html);
        $html = str_replace(['</li>'], "\n", $html);
        $html = str_replace(['<strong>', '</strong>', '<b>', '</b>'], "*", $html);
        $html = str_replace(['<em>', '</em>', '<i>', '</i>'], "_", $html);
        $html = html_entity_decode($html, ENT_QUOTES, 'UTF-8');
        $html = strip_tags($html);
        return trim(preg_replace("/[\r\n]{3,}/", "\n\n", $html));
    }

    // Fungsi pengirim API Multi-Vendor
    protected function sendWhatsAppNotification($phone, $message, $settings)
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (empty($phone)) return false;

        $vendor   = $settings['wa_vendor'] ?? 'alatwa';
        $apiKey   = $settings['wa_api_key'] ?? '';
        $deviceId = $settings['wa_device_id'] ?? '';
        $apiUrl   = rtrim($settings['wa_api_url'] ?? '', '/');
        $session  = $settings['wa_session'] ?? 'default';

        $client = \Config\Services::curlrequest();

        try {
            if ($vendor === 'alatwa') {
                $client->post('https://api.alatwa.com/send/text', [
                    'headers' => ['Authorization' => $apiKey, 'Content-Type' => 'application/json'],
                    'json'    => ['device_id' => $deviceId, 'to' => $phone, 'message' => $message],
                    'http_errors' => false
                ]);
            } elseif ($vendor === 'fonnte') {
                $client->post('https://api.fonnte.com/send', [
                    'headers' => ['Authorization' => $apiKey],
                    'form_params' => ['target' => $phone, 'message' => $message],
                    'http_errors' => false
                ]);
            } elseif ($vendor === 'waha') {
                $wahaNumber = (strpos($phone, '@') === false) ? $phone . '@c.us' : $phone;
                $client->post($apiUrl . '/api/sendText', [
                    'headers' => ['Content-Type' => 'application/json', 'X-Api-Key' => $apiKey],
                    'json'    => ['session' => $session, 'chatId' => $wahaNumber, 'text' => $message],
                    'http_errors' => false
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Gagal kirim Notifikasi WA Otomatis: ' . $e->getMessage());
        }
    }
}
