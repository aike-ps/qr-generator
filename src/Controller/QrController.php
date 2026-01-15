<?php

namespace App\Controller;

use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class QrController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request): Response
    {
        $qrCodeData = null;
        $error = null;

        if ($request->isMethod('POST')) {
            $text = $request->request->get('text');
            
            if (empty($text)) {
                $error = 'Пожалуйста, введите текст или ссылку';
            } else {
                // Валидация URL (опционально)
                if (filter_var($text, FILTER_VALIDATE_URL) || str_starts_with($text, 'http://') || str_starts_with($text, 'https://')) {
                    // Это URL
                } else {
                    // Это обычный текст
                }
                
                $qrCodeData = $this->generateQrCode($text);
            }
        }

        return $this->render('qr/index.html.twig', [
            'qrCodeData' => $qrCodeData,
            'error' => $error,
        ]);
    }

    #[Route('/generate', name: 'app_generate', methods: ['POST'])]
    public function generate(Request $request): Response
    {
        $text = $request->request->get('text');
        
        if (empty($text)) {
            return $this->json(['error' => 'Текст не может быть пустым'], 400);
        }

        $qrCodeData = $this->generateQrCode($text);
        
        return $this->json([
            'success' => true,
            'image' => $qrCodeData
        ]);
    }

    private function generateQrCode(string $text): string
    {
        $result = \Endroid\QrCode\Builder\Builder::create()
            ->writer(new PngWriter())
            ->data($text)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::Medium)
            ->size(500) // Стандартный размер 500x500 пикселей
            ->margin(10)
            ->build();

        // Конвертируем в base64 для отображения в браузере
        $dataUri = $result->getDataUri();
        
        return $dataUri;
    }
}

