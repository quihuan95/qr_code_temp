<?php

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Color\Color;

class Zend_Controller_Action_Helper_Qr extends Zend_Controller_Action_Helper_Abstract
{
    protected $src;
    protected $alt = '';
    protected $margin = 0;
    protected $size = 160;
    protected $attributes = [];
    protected $view;
    protected $data;
    protected $options;

    public function __construct()
    {
        // Khởi tạo đối tượng Zend_View
        $this->view = new Zend_View();
        $this->view->addHelperPath('Zend/View/Helper', 'Zend_View_Helper');
    }

    public function direct()
    {
        return $this;
    }

    public function generateQrCodeUrl($data, $options = [])
    {

        try {
            // Tạo đối tượng QRCode với dữ liệu từ $data
            $writer = new PngWriter();

            // Cấu hình mã QR (kích thước, độ chính xác, v.v.)
            $qrCode = QrCode::create($data)
                ->setEncoding(new Encoding('UTF-8'));
            // ->setForegroundColor(new Color(0, 0, 255)) // Xanh dương
            $size = array_key_exists('size', $options);
            if ($size) {
                $qrCode->setSize($options['size']);
            }

            $margin = array_key_exists('margin', $options);
            if ($margin) {
                $qrCode->setMargin($options['margin']);
            }

            $foregroundColor = array_key_exists('foregroundColor', $options);
            if ($foregroundColor) {
                list($r, $g, $b) = $options['foregroundColor'];
                $qrCode->setForegroundColor(new Color($r, $g, $b));
            }

            $qrCode->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh());


            // Thiết lập header để trả về hình ảnh PNG
            header('Content-Type: image/png');

            // Hiển thị ảnh QR trực tiếp ra trình duyệt
            $result = $writer->write($qrCode);
            echo $result->getString();
        } catch (Exception $e) {
            // Ghi lại lỗi trong log và trả về thông báo lỗi JSON
            error_log("Lỗi tạo mã QR: " . $e->getMessage());
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Không thể tạo mã QR. Vui lòng thử lại sau.']);
        }


        // Kết thúc xử lý
        exit();
    }


    public function getBase64QrCode($data, $options = [])
    {
        // Create QR code instance
        $writer = new PngWriter();
        $qrCode = QrCode::create($data)
            ->setEncoding(new Encoding('UTF-8'));

        // Apply options if provided
        if (isset($options['size'])) {
            $qrCode->setSize($options['size']);
        }

        if (isset($options['margin'])) {
            $qrCode->setMargin($options['margin']);
        }

        if (isset($options['foregroundColor'])) {
            list($r, $g, $b) = $options['foregroundColor'];
            $qrCode->setForegroundColor(new Color($r, $g, $b));
        }

        $qrCode->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh());

        // Generate QR and convert to base64
        $result = $writer->write($qrCode);
        $base64 = base64_encode($result->getString());

        return 'data:image/png;base64,' . $base64;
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
        // Đặt đường dẫn ảnh (source)
        $this->src = $this->view->baseUrl($src);
        return $this;
    }

    public function setAlt($alt)
    {
        // Đặt thuộc tính alt
        $this->alt = $alt;
        $this->attributes['alt'] = $alt;
        return $this;
    }

    public function setMargin($margin)
    {
        // Đặt thuộc tính margin
        $this->margin = $margin;
        $this->attributes['margin'] = $margin;
        return $this;
    }

    public function setSize($size)
    {
        // Đặt kích thước cho thẻ <img>
        $this->attributes['width'] = $size;
        $this->attributes['height'] = $size;
        $this->attributes['size'] = $size;
        return $this;
    }

    public function setAttribute($name, $value)
    {
        // Đặt các thuộc tính bổ sung
        $this->attributes[$name] = $value;
        return $this;
    }

    public function render()
    {

        if ($this->data) {
            $this->src = $this->generateQrCodeUrl($this->data, $this->attributes);
        }

        $className = array_key_exists('class', $this->attributes);
        if ($className) {
            $this->attributes['class'] = $this->attributes['class'] . ' qr-code';
        } else {
            $this->attributes['class'] = 'qr-code';
        }

        $attrString = '';
        foreach ($this->attributes as $key => $value) {
            $attrString .= sprintf(' %s="%s"', htmlspecialchars($key), htmlspecialchars($value));
        }

        // Trả về thẻ <img> hoàn chỉnh
        return sprintf('<img src="%s" alt="%s"%s />', htmlspecialchars($this->src), htmlspecialchars($this->alt), $attrString);
    }

    public function renderViaAjax()
    {

        if ($this->data) {
            $this->src = $this->getBase64QrCode($this->data, $this->attributes);
        }

        $className = array_key_exists('class', $this->attributes);
        if ($className) {
            $this->attributes['class'] = $this->attributes['class'] . ' qr-code';
        } else {
            $this->attributes['class'] = 'qr-code';
        }

        $attrString = '';
        foreach ($this->attributes as $key => $value) {
            $attrString .= sprintf(' %s="%s"', htmlspecialchars($key), htmlspecialchars($value));
        }

        // Trả về thẻ <img> hoàn chỉnh
        return sprintf('<img src="%s" alt="%s"%s />', htmlspecialchars($this->src), htmlspecialchars($this->alt), $attrString);
    }
}
