<?php
// app/core/FileUploader.php
namespace App\Core;

class FileUploader {
    
    /**
     * Upload a file with security checks
     * 
     * @param array $file $_FILES['input_name']
     * @param string $destinationFolder Relative to public folder, e.g. 'uploads/proposals/'
     * @param array $allowedExtensions ['pdf', 'doc', 'docx']
     * @return array ['success' => bool, 'path' => string|null, 'message' => string]
     */
    public static function upload($file, $destinationFolder, $allowedExtensions = ['pdf', 'doc', 'docx', 'txt', 'zip']) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Upload error or no file sent.'];
        }

        // Security: Check extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions)) {
            return ['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', $allowedExtensions)];
        }

        // Security: Check MIME type (Basic)
        // $finfo = finfo_open(FILEINFO_MIME_TYPE);
        // $mime = finfo_file($finfo, $file['tmp_name']);
        // finfo_close($finfo);
        // ... (can add strict mime checking here)

        // Security: Randomize Name
        $fileName = uniqid() . '_' . time() . '.' . $ext;
        
        // Ensure directory exists
        $targetDir = __DIR__ . '/../../public/' . $destinationFolder;
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $targetPath = $targetDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return [
                'success' => true, 
                'path' => $destinationFolder . $fileName, 
                'message' => 'File uploaded successfully'
            ];
        } else {
            return ['success' => false, 'message' => 'Failed to move uploaded file.'];
        }
    }
}
