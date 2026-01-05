<?php

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

class AdminFileManagerController extends Louis_Controller_Action
{
    private $s3;
    private $bucket;
    private $publicDomain;

    public function init()
    {
        parent::init();
        $this->_helper->layout->disableLayout();
        $this->initS3();
    }

    private function initS3()
    {
        $configFile = APPLICATION_PATH . '/configs/s3_config.php';
        if (!file_exists($configFile)) {
            if (Zend_Registry::isRegistered('log')) {
                Zend_Registry::get('log')->err('S3 Config file missing at ' . $configFile);
            }
            throw new Exception('S3 Config file missing.');
        }
        $config = require $configFile;
        
        // Use default values if config is missing (safety check)
        $this->bucket = isset($config['bucket']) ? $config['bucket'] : 'your-bucket-name';
        $this->publicDomain = isset($config['public_domain']) ? $config['public_domain'] : '';

        if (!is_array($config)) {
            // Log error
            if (Zend_Registry::isRegistered('log')) {
                Zend_Registry::get('log')->err('S3 Config file not found or invalid at ' . APPLICATION_PATH . '/configs/s3_config.php');
            }
            throw new Exception('S3 Config file not found or invalid.');
        }

        try {
            $this->s3 = new S3Client([
                'version' => $config['version'],
                'region'  => $config['region'],
                'endpoint' => $config['endpoint'],
                'credentials' => $config['credentials'],
                 // Needed for some S3 compatible services
                'use_path_style_endpoint' => false,
                'suppress_php_deprecation_warning' => true, 
            ]);
        } catch (\Throwable $e) {
           // Log error
           if (Zend_Registry::isRegistered('log')) {
               Zend_Registry::get('log')->err('S3 Init Error: ' . $e->getMessage());
           }
           // Throw to page/json response so we see it
           throw new Exception('S3 Connection Failed: ' . $e->getMessage());
        }
    }

    public function indexAction()
    {
        // View for the File Manager (Modal/Page)
    }

    public function listAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        header('Content-Type: application/json');

        try {
            $objects = $this->s3->listObjects([
                'Bucket' => $this->bucket,
                'Prefix' => 'qrcode/' // Changed folder to qrcode
            ]);

            $files = [];
            if (isset($objects['Contents'])) {
                foreach ($objects['Contents'] as $object) {
                    $key = $object['Key'];
                    // Generate public URL
                    // If public_domain is set, use it. Otherwise rely on S3 URL (often private or different format)
                    // For spaces, it is usually https://bucket.region.digitaloceanspaces.com/key
                    if (!empty($this->publicDomain)) {
                         $url = rtrim($this->publicDomain, '/') . '/' . ltrim($key, '/');
                    } else {
                        $url = $this->s3->getObjectUrl($this->bucket, $key);
                    }
                    
                    $files[] = [
                        'key' => $key,
                        'url' => $url,
                        'last_modified' => $object['LastModified'],
                        'size' => $object['Size']
                    ];
                }
            }
            
            // Sort by Date Descending
            usort($files, function($a, $b) {
                return strtotime($b['last_modified']) - strtotime($a['last_modified']);
            });

            echo json_encode(['success' => true, 'files' => $files]);

        } catch (AwsException $e) {
             echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function uploadAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        header('Content-Type: application/json');

        if (!isset($_FILES['file']) || $_FILES['file']['error'] != UPLOAD_ERR_OK) {
             echo json_encode(['success' => false, 'error' => 'No file uploaded or upload error.']);
             return;
        }

        $file = $_FILES['file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];

        if (!in_array($ext, $allowed)) {
             echo json_encode(['success' => false, 'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowed)]);
             return;
        }

        $key = 'qrcode/' . time() . '_' . $this->generateRandomString(5) . '.' . $ext;
        
        try {
            $result = $this->s3->putObject([
                'Bucket' => $this->bucket,
                'Key'    => $key,
                'SourceFile' => $file['tmp_name'],
                'ACL'    => 'public-read', // Make file public
                'ContentType' => $file['type']
            ]);

             // Construct URL
             if (!empty($this->publicDomain)) {
                $url = rtrim($this->publicDomain, '/') . '/' . ltrim($key, '/');
            } else {
                $url = $result['ObjectURL'];
            }

            echo json_encode(['success' => true, 'url' => $url, 'key' => $key]);

        } catch (AwsException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function deleteAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        header('Content-Type: application/json');
        
        $key = $this->_request->getParam('key');

        if (!$key) {
             echo json_encode(['success' => false, 'error' => 'No file key provided.']);
             return;
        }

        try {
            $this->s3->deleteObject([
                'Bucket' => $this->bucket,
                'Key'    => $key
            ]);
            echo json_encode(['success' => true]);
        } catch (AwsException $e) {
             echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
    
    private function generateRandomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}
