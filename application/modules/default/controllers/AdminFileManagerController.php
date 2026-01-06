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
        // Try multiple ways to disable layout to be safe
        if ($this->_helper->hasHelper('layout')) {
            $this->_helper->layout->disableLayout();
        }
        // $this->_helper->viewRenderer->setNoRender(true); // REMOVED: This blocked indexAction from rendering
        $this->initS3();
    }

    private function initS3()
    {
        try {
            $configPath = APPLICATION_PATH . '/configs/s3_config.php';
            if (!file_exists($configPath)) {
                throw new Exception("Config file not found: " . $configPath);
            }
            $config = require $configPath;
            
            // Use default values if config is missing (safety check)
            $this->bucket = isset($config['bucket']) ? $config['bucket'] : 'your-bucket-name';
            $this->publicDomain = isset($config['public_domain']) ? $config['public_domain'] : '';

            $this->s3 = new S3Client([
                'version' => $config['version'],
                'region'  => $config['region'],
                'endpoint' => $config['endpoint'],
                'credentials' => $config['credentials'],
                 // Needed for some S3 compatible services
                'use_path_style_endpoint' => false,
                'suppress_php_deprecation_warning' => true, 
            ]);
        } catch (Exception $e) {
            // DIRECTLY SHOW ERROR FOR DEBUGGING
            die("FileManager Init Error: " . $e->getMessage()); 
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

        $folder = $this->_request->getParam('folder', 'qrcode/');
        // Ensure folder ends with / and starts with qrcode/
        if (substr($folder, 0, 7) !== 'qrcode/') {
            $folder = 'qrcode/';
        }
        if (substr($folder, -1) !== '/') {
            $folder .= '/';
        }

        $nextToken = $this->_request->getParam('next_token', null);
        $search = $this->_request->getParam('search', null);

        try {
            $params = [
                'Bucket' => $this->bucket,
                'Prefix' => $folder,
                'Delimiter' => '/', // Enable folder mode
                'MaxKeys' => 50, // For infinite scroll testing
            ];

            if ($nextToken) {
                $params['ContinuationToken'] = $nextToken;
            }

            $objects = $this->s3->listObjectsV2($params); // Use V2 for proper pagination

            $folders = [];
            $files = [];

            // Handle CommonPrefixes (Folders) - Only if not searching (or simple filtering)
            // Note: S3 ListObjectsV2 with Prefix+Delimiter returns folders in CommonPrefixes
            if (isset($objects['CommonPrefixes'])) {
                foreach ($objects['CommonPrefixes'] as $prefix) {
                    $prefixKey = $prefix['Prefix'];
                    $name = basename($prefixKey);
                    
                    // Simple search filter for folders
                    if ($search && stripos($name, $search) === false) {
                        continue;
                    }

                    $folders[] = [
                        'key' => $prefixKey,
                        'name' => $name,
                        'path' => $prefixKey 
                    ];
                }
            }

            // Handle Contents (Files)
            if (isset($objects['Contents'])) {
                foreach ($objects['Contents'] as $object) {
                    $key = $object['Key'];
                    
                    // Skip the folder placeholder object itself
                    if ($key === $folder) {
                        continue;
                    }

                    $name = basename($key);

                    // Search filter
                    if ($search && stripos($name, $search) === false) {
                        continue;
                    }

                    // Generate public URL
                    if (!empty($this->publicDomain)) {
                         $url = rtrim($this->publicDomain, '/') . '/' . ltrim($key, '/');
                    } else {
                        $url = $this->s3->getObjectUrl($this->bucket, $key);
                    }
                    
                    $files[] = [
                        'key' => $key,
                        'name' => $name,
                        'url' => $url,
                        'last_modified' => $object['LastModified'],
                        'size' => $object['Size'],
                        'is_image' => preg_match('/\.(jpg|jpeg|png|gif|svg|webp)$/i', $key)
                    ];
                }
            }
            
            // S3 V2 response for pagination
            $nextContinuationToken = isset($objects['NextContinuationToken']) ? $objects['NextContinuationToken'] : null;

            echo json_encode([
                'success' => true, 
                'folders' => $folders, 
                'files' => $files,
                'current_folder' => $folder,
                'next_token' => $nextContinuationToken
            ]);

        } catch (AwsException $e) {
             echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    public function createFolderAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        header('Content-Type: application/json');

        $parent = $this->_request->getParam('parent', 'qrcode/');
        $name = $this->_request->getParam('name');

        if (!$name) {
             echo json_encode(['success' => false, 'error' => 'Folder name is required.']);
             return;
        }

        // Clean name
        $name = preg_replace('/[^a-zA-Z0-9_\-]/', '', $name);
        $newFolderKey = $parent . $name . '/';

        try {
            $this->s3->putObject([
                'Bucket' => $this->bucket,
                'Key'    => $newFolderKey,
                'Body'   => '',
                'ACL'    => 'public-read'
            ]);
            echo json_encode(['success' => true, 'key' => $newFolderKey]);
        } catch (AwsException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    public function uploadAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        header('Content-Type: application/json');

        if (!isset($_FILES['file']) || $_FILES['file']['error'] != UPLOAD_ERR_OK) {
             echo json_encode(['success' => false, 'error' => 'No file uploaded or upload error.']);
             return;
        }

        $folder = $this->_request->getParam('folder', 'qrcode/');
        $file = $_FILES['file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];

        if (!in_array($ext, $allowed)) {
             echo json_encode(['success' => false, 'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowed)]);
             return;
        }

        // Use original name but sanitize, or prepend timestamp
        $filename = pathinfo($file['name'], PATHINFO_FILENAME);
        $filename = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $filename);
        $key = $folder . time() . '_' . $filename . '.' . $ext;
        
        try {
            $result = $this->s3->putObject([
                'Bucket' => $this->bucket,
                'Key'    => $key,
                'SourceFile' => $file['tmp_name'],
                'ACL'    => 'public-read',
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
        exit;
    }

    public function renameAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        header('Content-Type: application/json');

        $oldKey = $this->_request->getParam('key');
        $newName = $this->_request->getParam('name');

        if (!$oldKey || !$newName) {
            echo json_encode(['success' => false, 'error' => 'Missing parameters']);
            return;
        }

        // Determine new key
        $pathInfo = pathinfo($oldKey);
        $dir = $pathInfo['dirname'] === '.' ? '' : $pathInfo['dirname'] . '/';
        // If it's a folder (ends in /), dirname usually strips trailing slash.
        // But if we passed key with trailing slash, pathinfo might behave differently.
        // Let's assume input key is clean.
        
        $isFolder = substr($oldKey, -1) === '/';
        
        try {
            if ($isFolder) {
                // Folder rename is complex (copy all objects inside). 
                // For MVP, blocking folder rename or just doing single object if empty?
                // Let's implement basic "Rename File" for now. 
                // Creating a "Rename Folder" in S3 is heavy.
                echo json_encode(['success' => false, 'error' => 'Renaming folders not supported yet.']);
                return;
            } else {
                $ext = $pathInfo['extension'] ?? '';
                // Sanitize new name
                $newName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $newName);
                $newKey = $dir . $newName . ($ext ? '.' . $ext : '');

                // Copy
                $this->s3->copyObject([
                    'Bucket'     => $this->bucket,
                    'Key'        => $newKey,
                    'CopySource' => "{$this->bucket}/{$oldKey}",
                    'ACL'        => 'public-read'
                ]);

                // Delete Old
                $this->s3->deleteObject([
                    'Bucket' => $this->bucket,
                    'Key'    => $oldKey
                ]);

                echo json_encode(['success' => true, 'new_key' => $newKey]);
            }
        } catch (AwsException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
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
            // Check if folder
            if (substr($key, -1) === '/') {
                // Delete all objects with this prefix
                $results = $this->s3->listObjectsV2([
                    'Bucket' => $this->bucket,
                    'Prefix' => $key
                ]);
                
                if (isset($results['Contents'])) {
                    $objects = [];
                    foreach ($results['Contents'] as $object) {
                        $objects[] = ['Key' => $object['Key']];
                    }
                    if (!empty($objects)) {
                        $this->s3->deleteObjects([
                           'Bucket' => $this->bucket,
                           'Delete' => ['Objects' => $objects] 
                        ]);
                    }
                }
            } else {
                $this->s3->deleteObject([
                    'Bucket' => $this->bucket,
                    'Key'    => $key
                ]);
            }
            
            echo json_encode(['success' => true]);
        } catch (AwsException $e) {
             echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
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
