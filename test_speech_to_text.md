# Speech-to-Text Service Test API

## Endpoint
```
POST /api/v1/ai/test-speech-to-text
```

## Description
This endpoint allows you to test the speech-to-text service directly without creating a full message. It supports both synchronous and asynchronous processing modes.

## Parameters

### Required
- `audio_file`: Audio file (MP3, WAV, OGG, M4A, WEBM) - Max 10MB
- `sync`: Boolean flag to control processing mode
  - `true`: Synchronous processing (immediate response)
  - `false`: Asynchronous processing (currently not implemented)

### Optional
- `language`: Language code (e.g., 'en', 'ar', 'fr') for better transcription accuracy

## Usage Examples

### 1. Synchronous Processing (Immediate Response)
```bash
curl -X POST "http://your-domain.com/api/v1/ai/test-speech-to-text" \
  -F "audio_file=@/path/to/audio.mp3" \
  -F "sync=true" \
  -F "language=en"
```

**Response:**
```json
{
  "success": true,
  "data": {
    "transcription": "Hello, this is a test message",
    "language": "en",
    "processing_type": "synchronous",
    "file_info": {
      "original_name": "audio.mp3",
      "size": 1024000,
      "mime_type": "audio/mpeg",
      "duration": null
    }
  }
}
```

### 2. Asynchronous Processing (Currently Not Implemented)
```bash
curl -X POST "http://your-domain.com/api/v1/ai/test-speech-to-text" \
  -F "audio_file=@/path/to/audio.mp3" \
  -F "sync=false"
```

**Response:**
```json
{
  "success": false,
  "message": "Asynchronous processing is not implemented yet. Use sync=true for now.",
  "processing_type": "asynchronous"
}
```

### 3. JavaScript/Fetch Example
```javascript
const formData = new FormData();
formData.append('audio_file', audioFile);
formData.append('sync', 'true');
formData.append('language', 'en');

fetch('/api/v1/ai/test-speech-to-text', {
  method: 'POST',
  body: formData
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    console.log('Transcription:', data.data.transcription);
  } else {
    console.error('Error:', data.message);
  }
})
.catch(error => console.error('Error:', error));
```

### 4. PHP cURL Example
```php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://your-domain.com/api/v1/ai/test-speech-to-text');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    'audio_file' => new CURLFile('/path/to/audio.mp3'),
    'sync' => 'true',
    'language' => 'en'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);
if ($result['success']) {
    echo "Transcription: " . $result['data']['transcription'];
} else {
    echo "Error: " . $result['message'];
}
```

## Error Responses

### Validation Error (422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "audio_file": ["The audio file field is required."],
    "audio_file": ["The audio file must be a file."],
    "audio_file": ["The audio file must be a file of type: mp3, wav, ogg, m4a, webm."],
    "audio_file": ["The audio file may not be greater than 10240 kilobytes."]
  }
}
```

### Processing Error (400)
```json
{
  "success": false,
  "message": "Failed to transcribe audio file",
  "processing_type": "synchronous"
}
```

### Server Error (500)
```json
{
  "success": false,
  "message": "An error occurred: OpenAI API key not configured"
}
```

## Notes

1. **File Size Limit**: Maximum file size is 10MB
2. **Supported Formats**: MP3, WAV, OGG, M4A, WEBM
3. **Language Support**: The service supports multiple languages with automatic detection (optional parameter)
4. **Temporary Storage**: Files are stored temporarily and cleaned up after processing
5. **API Key**: Requires valid OpenAI API key configured in `config/ai.php`
6. **Sync Parameter**: Currently only synchronous processing is supported (`sync=true` required)
7. **Asynchronous Processing**: Not implemented yet - will be added in future updates

## Testing with Postman

1. Set method to `POST`
2. Set URL to `http://your-domain.com/api/v1/ai/test-speech-to-text`
3. In Body tab, select `form-data`
4. Add key `audio_file` with type `File` and select your audio file
5. Add key `sync` with value `true` for immediate response
6. Add key `language` with value `en` (optional)
7. Send request

## Current Limitations

- **Asynchronous Processing**: Not implemented yet
- **Queue Jobs**: Will be added in future updates
- **Sync Parameter**: Must be set to `true` for now
