<?php

namespace App\Services;

use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Throwable;

class OcrService
{
    /**
     * Extract all text from an image file using Google Cloud Vision OCR.
     *
     * @param  string  $imagePath  Absolute path to the image file on disk.
     * @return string|null         Raw extracted text, or null on failure / no text found.
     */
    public function extractText(string $imagePath): ?string
    {
        try {
            // The SDK automatically reads GOOGLE_APPLICATION_CREDENTIALS from the env.
            $client = new ImageAnnotatorClient();

            $imageData = file_get_contents($imagePath);

            if ($imageData === false) {
                return null;
            }

            $response = $client->textDetection($imageData);
            $client->close();

            $annotations = $response->getTextAnnotations();

            if ($annotations->count() === 0) {
                return null;
            }

            return $annotations[0]->getDescription();
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }
}
