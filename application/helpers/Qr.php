<?php

use ZipStream\ZipStream;
use ZipStream\Option\Archive as ZipOptions;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\Writer\EpsWriter;
use Endroid\QrCode\Writer\PdfWriter;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\Logo\Logo;


class Zend_Controller_Action_Helper_Qr extends Zend_Controller_Action_Helper_Abstract
{
    protected $src;
    protected $alt = '';
    protected $ext = 'png';
    protected $labelText = 'HBG';
    protected $margin = 0;
    protected $size = 160;
    protected $fgColor = [0, 0, 0];
    protected $attributes = [];
    protected $view;
    protected $data;
    protected $options;
    protected $logoPath;
    protected $logoWidth;
    protected $logoHeight;
    protected $logoPunchoutBackground = false;

    public function __construct()
    {
        // Khởi tạo đối tượng Zend_View
        $this->view = new Zend_View();
        $this->view->addHelperPath('Zend/View/Helper', 'Zend_View_Helper');
        $this->attributes['class'] = 'qr-code';
    }

    public function direct()
    {
        return $this;
    }


    public function generateQrCodeUrl($data, array $options = [])
    {
        try {
            $writer = new PngWriter();
            $qrCode = $this->createQrCodeInstance($data, $options);
            $logo = $this->createLogoInstance();

            header('Content-Type: image/png');
            $result = $writer->write($qrCode, $logo);
            echo $result->getString();
        } catch (Exception $e) {
            $this->handleError($e);
        }
        exit();
    }


    public function getBase64QrCode($data, array $options = [])
    {
        $writer = new PngWriter();
        $qrCode = $this->createQrCodeInstance($data, $options);
        $logo = $this->createLogoInstance();
        $result = $writer->write($qrCode, $logo);

        return 'data:image/png;base64,' . base64_encode($result->getString());
    }

    private function createQrCodeInstance($data, array $options = [])
    {
        $qrCode = QrCode::create($data)
            ->setEncoding(new Encoding('UTF-8'))
            ->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh());

        if (isset($this->size)) {
            $qrCode->setSize($this->size);
        }

        if (isset($this->margin)) {
            $qrCode->setMargin($this->margin);
        }

        if (isset($this->fgColor)) {
            list($r, $g, $b) = $this->fgColor;
            $qrCode->setForegroundColor(new Color($r, $g, $b));
        }

        return $qrCode;
    }

    private function createLogoInstance()
    {
        if (!$this->logoPath) {
            return null;
        }

        $logo = Logo::create($this->logoPath);

        if ($this->logoWidth) {
            $logo->setResizeToWidth($this->logoWidth);
        }

        if ($this->logoHeight) {
            $logo->setResizeToHeight($this->logoHeight);
        }

        if ($this->logoPunchoutBackground) {
            $logo->setPunchoutBackground($this->logoPunchoutBackground);
        }

        return $logo;
    }

    private function handleError(Exception $e)
    {
        error_log("QR Code Generation Error: " . $e->getMessage());
        header('Content-Type: application/json');
        echo json_encode(['error' => 'QR Code generation failed. Please try again.']);
    }

    public function setData($data)
    {
        $this->data = $data;
        return $this;
    }

    public function setOptions(array $options)
    {
        $this->options = $options;
        return $this;
    }

    public function setSrc($src)
    {
        $this->src = $this->view->baseUrl($src);
        return $this;
    }

    public function setAlt($alt)
    {
        $this->alt = $alt;
        $this->attributes['alt'] = $alt;
        return $this;
    }

    public function setExtension($extension)
    {
        if ($extension) {
            switch ($extension) {
                case 'png':
                    $this->ext = new PngWriter();
                    break;
                case 'svg':
                    $this->ext = new SvgWriter();
                    break;
                case 'eps':
                    $this->ext = new EpsWriter();
                    break;
                case 'pdf':
                    $this->ext = new PdfWriter();
                    break;
                default:
                    throw new InvalidArgumentException('Invalid format. Supported formats: png, svg, eps, pdf');
            }
        }
        return $this;
    }

    public function setMargin($margin)
    {
        $this->margin = $margin;
        return $this;
    }

    public function setSize($size)
    {
        $this->size = $size;
        $this->attributes['width'] = $size;
        $this->attributes['height'] = $size;
        return $this;
    }

    public function setFgColor($color)
    {
        $this->fgColor = $color;
        return $this;
    }

    public function setAttribute($name, $value)
    {
        // Đặt các thuộc tính bổ sung
        $this->attributes[$name] = $value;
        return $this;
    }

    public function setLogoPath($logoPath)
    {
        $this->logoPath = $logoPath;
        return $this;
    }

    public function setLogoWidth($width)
    {
        $this->logoWidth = $width;
        return $this;
    }

    public function setLogoHeight($height)
    {
        $this->logoHeight = $height;
        return $this;
    }

    public function setLogoPunchoutBackground($punchout)
    {
        $this->logoPunchoutBackground = $punchout;
        return $this;
    }


    public function render(): string
    {
        if ($this->data) {
            $this->src = $this->generateQrCodeUrl($this->data, $this->attributes);
        }
        return $this->buildImageTag();
    }

    public function build(): string
    {
        try {
            // Tạo QR Code
            $result = Builder::create()
                ->data($this->data) // Nội dung QR Code (ví dụ: email)
                ->size($this->size) // Kích thước (px)
                ->margin($this->margin) // Khoảng cách viền
                ->errorCorrectionLevel(new ErrorCorrectionLevelLow()); // Mức độ sửa lỗi

            if ($this->ext) {
                $result = $result->writer($this->ext);
            }

            if ($this->labelText !== 'HBG') {
                $result = $result->labelText($this->labelText);
            }

            // Thêm logo nếu có
            if ($this->logoPath) {
                $result = $result->logoPath($this->logoPath);

                if ($this->logoWidth) {
                    $result = $result->logoResizeToWidth($this->logoWidth);
                }

                if ($this->logoHeight) {
                    $result = $result->logoResizeToHeight($this->logoHeight);
                }

                if ($this->logoPunchoutBackground) {
                    $result = $result->logoPunchoutBackground($this->logoPunchoutBackground);
                }
            }

            $result = $result->build();

            // Thiết lập header để trả về ảnh PNG
            header('Content-Type: ' . $result->getMimeType());
            echo $result->getString(); // Xuất hình ảnh QR Code
        } catch (Exception $e) {
            echo 'Lỗi: ' . $e->getMessage();
        }

        return '';
    }


    public function renderViaAjax(): string
    {
        if ($this->data) {
            // $this->src = '';
            $this->src = $this->getBase64QrCode($this->data, $this->attributes);
        }
        return $this->buildImageTag();
    }


    public function renderJson(): void
    {
        if ($this->data) {
            try {
                $base64 = $this->getBase64QrCode($this->data, $this->attributes);
                header('Content-Type: application/json');
                echo json_encode([
                    'image' => $base64
                ]);
            } catch (Exception $e) {
                $this->handleError($e);
            }
        } else {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Thiếu dữ liệu QR']);
        }
    }

    private function buildImageTag(): string
    {
        $attrString = '';
        foreach ($this->attributes as $key => $value) {
            $attrString .= sprintf(' %s="%s"', htmlspecialchars($key), htmlspecialchars($value));
        }

        return sprintf(
            '<img src="%s" alt="%s"%s />',
            htmlspecialchars($this->src),
            htmlspecialchars($this->alt),
            $attrString
        );
    }

    public function saveQrCodesToFolder(array $customerCodes, string $format = 'png', string $savePath = '/tmp/qrcodes')
    {
        switch ($format) {
            case 'svg':
                $writer = new SvgWriter();
                $ext = 'svg';
                break;
            case 'png':
            default:
                $writer = new PngWriter();
                $ext = 'png';
                break;
        }

        // Tạo thư mục nếu chưa có
        if (!is_dir($savePath)) {
            mkdir($savePath, 0777, true);
        }

        foreach ($customerCodes as $code) {
            $qrCode = QrCode::create($code)
                ->setEncoding(new Encoding('UTF-8'))
                ->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh())
                ->setSize($this->size)
                ->setMargin($this->margin);

            list($r, $g, $b) = $this->fgColor;
            $qrCode->setForegroundColor(new Color($r, $g, $b));

            $logo = $this->createLogoInstance();
            $result = $writer->write($qrCode, $logo);
            $filename = $savePath . '/' . $code . '.' . $ext;
            file_put_contents($filename, $result->getString());
        }

        return true; // hoặc trả về mảng file path nếu bạn muốn
    }
}
