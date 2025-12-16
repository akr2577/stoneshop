<?php
/**
 * Image Processing Class
 * Handles image upload, optimization, and storage
 */

require_once __DIR__ . '/../config/config.php';

class ImageProcessor {
    
    /**
     * Process and save uploaded image
     * 
     * @param array $file The uploaded file from $_FILES
     * @param string $stoneCode The stone code to use as filename
     * @return array ['success' => bool, 'message' => string, 'filename' => string]
     */
    public function processUpload($file, $stoneCode) {
        // Validate file
        $validation = $this->validateFile($file);
        if (!$validation['success']) {
            return $validation;
        }
        
        // Get file extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = $stoneCode . '.' . $extension;
        $filepath = UPLOAD_DIR . $filename;
        
        // Create image resource from uploaded file
        $sourceImage = $this->createImageResource($file['tmp_name'], $extension);
        if (!$sourceImage) {
            return [
                'success' => false,
                'message' => 'Failed to create image resource',
                'filename' => null
            ];
        }
        
        // Get original dimensions
        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);
        
        // Calculate new dimensions while maintaining aspect ratio
        $dimensions = $this->calculateDimensions($originalWidth, $originalHeight);
        
        // Create optimized image
        $optimizedImage = imagecreatetruecolor($dimensions['width'], $dimensions['height']);
        
        // Preserve transparency for PNG
        if ($extension === 'png') {
            imagealphablending($optimizedImage, false);
            imagesavealpha($optimizedImage, true);
            $transparent = imagecolorallocatealpha($optimizedImage, 255, 255, 255, 127);
            imagefilledrectangle($optimizedImage, 0, 0, $dimensions['width'], $dimensions['height'], $transparent);
        }
        
        // Resize image
        imagecopyresampled(
            $optimizedImage, $sourceImage,
            0, 0, 0, 0,
            $dimensions['width'], $dimensions['height'],
            $originalWidth, $originalHeight
        );
        
        // Save optimized image
        $saved = $this->saveImage($optimizedImage, $filepath, $extension);
        
        // Free memory
        imagedestroy($sourceImage);
        imagedestroy($optimizedImage);
        
        if ($saved) {
            return [
                'success' => true,
                'message' => 'Image processed and saved successfully',
                'filename' => $filename
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to save optimized image',
                'filename' => null
            ];
        }
    }
    
    /**
     * Validate uploaded file
     */
    private function validateFile($file) {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [
                'success' => false,
                'message' => 'File upload error: ' . $this->getUploadErrorMessage($file['error']),
                'filename' => null
            ];
        }
        
        // Check file size
        if ($file['size'] > MAX_FILE_SIZE) {
            return [
                'success' => false,
                'message' => 'File size exceeds maximum allowed size (' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB)',
                'filename' => null
            ];
        }
        
        // Check file extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ALLOWED_EXTENSIONS)) {
            return [
                'success' => false,
                'message' => 'Invalid file type. Allowed types: ' . implode(', ', ALLOWED_EXTENSIONS),
                'filename' => null
            ];
        }
        
        // Verify it's actually an image
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            return [
                'success' => false,
                'message' => 'File is not a valid image',
                'filename' => null
            ];
        }
        
        return ['success' => true];
    }
    
    /**
     * Create image resource from file
     */
    private function createImageResource($filepath, $extension) {
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                return imagecreatefromjpeg($filepath);
            case 'png':
                return imagecreatefrompng($filepath);
            case 'webp':
                return imagecreatefromwebp($filepath);
            default:
                return false;
        }
    }
    
    /**
     * Calculate new dimensions while maintaining aspect ratio
     */
    private function calculateDimensions($originalWidth, $originalHeight) {
        $maxWidth = IMAGE_MAX_WIDTH;
        $maxHeight = IMAGE_MAX_HEIGHT;
        
        // If image is already smaller than max dimensions, keep original size
        if ($originalWidth <= $maxWidth && $originalHeight <= $maxHeight) {
            return [
                'width' => $originalWidth,
                'height' => $originalHeight
            ];
        }
        
        // Calculate aspect ratio
        $ratio = $originalWidth / $originalHeight;
        
        if ($originalWidth > $originalHeight) {
            $newWidth = $maxWidth;
            $newHeight = round($maxWidth / $ratio);
        } else {
            $newHeight = $maxHeight;
            $newWidth = round($maxHeight * $ratio);
        }
        
        return [
            'width' => (int)$newWidth,
            'height' => (int)$newHeight
        ];
    }
    
    /**
     * Save image to file
     */
    private function saveImage($imageResource, $filepath, $extension) {
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                return imagejpeg($imageResource, $filepath, IMAGE_QUALITY);
            case 'png':
                // PNG quality is 0-9 (compression level)
                $pngQuality = round((100 - IMAGE_QUALITY) / 10);
                return imagepng($imageResource, $filepath, $pngQuality);
            case 'webp':
                return imagewebp($imageResource, $filepath, IMAGE_QUALITY);
            default:
                return false;
        }
    }
    
    /**
     * Get human-readable upload error message
     */
    private function getUploadErrorMessage($errorCode) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
        ];
        
        return $errors[$errorCode] ?? 'Unknown upload error';
    }
    
    /**
     * Delete image file
     */
    public function deleteImage($filename) {
        $filepath = UPLOAD_DIR . $filename;
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return true; // Already deleted
    }
}
