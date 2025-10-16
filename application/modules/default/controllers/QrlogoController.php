<?php

/**
 * Demo Controller Action - QR Code với Logo
 * File: application/modules/default/controllers/QrlogoController.php
 */

class QrlogoController extends Zend_Controller_Action
{
    public function init()
    {
        parent::init();
    }

    /**
     * Demo tạo QR code với logo sử dụng helper
     */
    public function indexAction()
    {
        // Demo các cách sử dụng QR helper với logo
        $this->view->examples = [
            'basic' => 'QR Code cơ bản',
            'with-logo' => 'QR Code có logo',
            'custom-size' => 'QR Code logo tùy chỉnh kích thước',
            'punchout' => 'QR Code logo với punchout background'
        ];
    }

    /**
     * Tạo QR code cơ bản
     */
    public function basicAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $qr = $this->_helper->Qr();
        $qr->setData('https://hoabinhgroup.vn')
            ->setSize(200)
            ->setMargin(10)
            ->generateQrCodeUrl('https://hoabinhgroup.vn');
    }

    /**
     * Tạo QR code với logo
     */
    public function withLogoAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $logoPath = APPLICATION_PATH . '/../public/images/logo.png';

        $qr = $this->_helper->Qr();
        $qr->setData('https://hoabinhgroup.vn')
            ->setSize(300)
            ->setMargin(10)
            ->setLogoPath($logoPath)
            ->setLogoWidth(60)
            ->setLogoHeight(60)
            ->generateQrCodeUrl('https://hoabinhgroup.vn');
    }

    /**
     * Tạo QR code với logo kích thước tùy chỉnh
     */
    public function customSizeAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $logoPath = APPLICATION_PATH . '/../public/images/logo.png';

        $qr = $this->_helper->Qr();
        $qr->setData('https://github.com/hoabinhgroup')
            ->setSize(400)
            ->setMargin(15)
            ->setLogoPath($logoPath)
            ->setLogoWidth(100)  // Logo lớn hơn
            ->setLogoHeight(100)
            ->generateQrCodeUrl('https://github.com/hoabinhgroup');
    }

    /**
     * Tạo QR code với logo có punchout background
     */
    public function punchoutAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $logoPath = APPLICATION_PATH . '/../public/images/logo.png';

        $qr = $this->_helper->Qr();
        $qr->setData('Xin chào từ Hoa Bình Group! 🚀')
            ->setSize(350)
            ->setMargin(10)
            ->setLogoPath($logoPath)
            ->setLogoWidth(80)
            ->setLogoHeight(80)
            ->setLogoPunchoutBackground(true) // Tạo nền trắng cho logo
            ->generateQrCodeUrl('Xin chào từ Hoa Bình Group! 🚀');
    }

    /**
     * Trả về QR code dưới dạng JSON base64
     */
    public function ajaxAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $data = $this->_request->getParam('data', 'https://hoabinhgroup.vn');
        $logoWidth = (int)$this->_request->getParam('logoWidth', 60);
        $logoHeight = (int)$this->_request->getParam('logoHeight', 60);
        $size = (int)$this->_request->getParam('size', 300);
        $punchout = (bool)$this->_request->getParam('punchout', false);

        $logoPath = APPLICATION_PATH . '/../public/images/logo.png';

        try {
            $qr = $this->_helper->Qr();
            $qr->setData($data)
                ->setSize($size)
                ->setMargin(10)
                ->setLogoPath($logoPath)
                ->setLogoWidth($logoWidth)
                ->setLogoHeight($logoHeight)
                ->setLogoPunchoutBackground($punchout);

            $base64 = $qr->getBase64QrCode($data);

            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'image' => $base64,
                'data' => $data,
                'logoWidth' => $logoWidth,
                'logoHeight' => $logoHeight,
                'punchout' => $punchout
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Tạo nhiều QR codes với logo và lưu vào folder
     */
    public function batchAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $codes = [
            'HBG001' => 'https://hoabinhgroup.vn/product/1',
            'HBG002' => 'https://hoabinhgroup.vn/product/2',
            'HBG003' => 'https://hoabinhgroup.vn/product/3',
            'HBG004' => 'https://hoabinhgroup.vn/product/4',
            'HBG005' => 'https://hoabinhgroup.vn/product/5'
        ];

        $logoPath = APPLICATION_PATH . '/../public/images/logo.png';
        $savePath = APPLICATION_PATH . '/../public/qr';

        try {
            $qr = $this->_helper->Qr();
            $qr->setSize(250)
                ->setMargin(10)
                ->setLogoPath($logoPath)
                ->setLogoWidth(50)
                ->setLogoHeight(50)
                ->setLogoPunchoutBackground(true);

            $results = [];
            foreach ($codes as $code => $url) {
                $qr->setData($url);
                $base64 = $qr->getBase64QrCode($url);
                $results[$code] = [
                    'url' => $url,
                    'image' => $base64
                ];
            }

            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'count' => count($results),
                'codes' => $results
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}
