<?php

declare(strict_types=1);

namespace MyApp\Core\uploading;

use MyApp\Core\exceptions\FileNotSavedException;
use MyApp\Core\exceptions\FileNotUploadedException;

use function MyApp\Core\utils\isFieldPresent;
use function MyApp\Core\utils\getUniqueId;
use function MyApp\Core\utils\convertFileEncoding;
use MyApp\Core\exceptions\FileMaxSizeLimitException;

class FileUploader
{
    private static string $uploadedFilesDir = '';
    private static array $uploadedFiles = [];
    private static array $savedFiles = [];
    
    public static function createDirectory(string $rootPathDir): string
    {
        $uploadedFilesRootPath = $rootPathDir . '/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . date('His');
        self::$uploadedFilesDir = WEB . $uploadedFilesRootPath;
        if (!is_dir(self::$uploadedFilesDir)) {
            mkdir(self::$uploadedFilesDir, 0755, true);
        }
        return $uploadedFilesRootPath;
    }
    
    public static function getUploadedFiles(array $files): array
    {
        foreach($files as $fileKey => $fileValues) {
            if (array_key_exists('name', $fileValues) && array_key_exists('full_path', $fileValues)) {
                $fileName = convertFileEncoding($fileValues['name'], 'UTF-8');
                $fileFullPath = convertFileEncoding($fileValues['full_path'], 'UTF-8');
                $fileExtension = (new \SplFileInfo($fileValues['name']))->getExtension();
                $fileType = mime_content_type($fileValues['tmp_name']);
                self::$uploadedFiles[$fileKey] = [...$fileValues, 'name' => $fileName, 'full_path' => $fileFullPath, 'type' => $fileType, 'ext' => $fileExtension];
            }
        }
        return self::$uploadedFiles;
    }
    
    public static function save(array $file): string
    {
        if ($file['error'] === UPLOAD_ERR_OK) {
            $uploadedFileTmpName = $file['tmp_name'];
            $uploadedFileId = isFieldPresent($_POST, 'id') ? $_POST['id'] : getUniqueId();
            $uploadedFileName = $uploadedFileId . '_' . basename($file['name']);
            $uploadedFilePath = self::$uploadedFilesDir . '/' . $uploadedFileName;
            $fileUploaded = move_uploaded_file($uploadedFileTmpName, $uploadedFilePath);
            if (!$fileUploaded) {
                throw new FileNotSavedException();
            }
            return $uploadedFileName;
        } elseif ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new FileMaxSizeLimitException();
        } else {
            throw new FileNotUploadedException();
        }
    }
    
    public static function getSavedFiles(string $rootPathDir): array
    {
        $uploadedFilesRootPath = self::createDirectory($rootPathDir);
        foreach(self::$uploadedFiles as $uploadedFileKey => $uploadedFileValues) {
            $uploadedFileName = self::save($uploadedFileValues);
            self::$savedFiles[$uploadedFileKey] = $uploadedFilesRootPath . '/' . $uploadedFileName;
        }
        return self::$savedFiles;
    }
}