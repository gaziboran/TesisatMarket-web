<?php

namespace App\Http\Controllers;

use App\Models\PlumberRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PlumberRequestController extends Controller
{
    // Mobil uygulamayla uyumlu kategoriler
    const CATEGORY_OPTIONS = [
        'Tesisatçı',
        'Elektrikçi',
        'Boyacı',
        'Doğalgazcı',
        'Mobilyacı',
        'Klima Servisi',
        'Camcı',
        'Çilingir',
    ];

    public function create()
    {
        return view('plumber_requests.create', [
            'categories' => self::CATEGORY_OPTIONS
        ]);
    }

    public function detectUnit(Request $request)
    {
        $request->validate([
            'problem_description' => 'nullable|string',
            'image' => 'nullable|image|max:2048'
        ]);

        $problemDescription = $request->problem_description ?? '';
        $imagePath = null;
        $imageBase64 = null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('plumber_requests/temp', 'public');
            $imagePath = storage_path('app/public/' . $path);
            
            // Resmi base64'e çevir
            if (file_exists($imagePath)) {
                $imageData = file_get_contents($imagePath);
                $imageBase64 = base64_encode($imageData);
                $mimeType = mime_content_type($imagePath);
            }
        }

        // Gemini API ile AI tespiti yap
        try {
            $geminiResult = $this->detectWithGemini($problemDescription, $imageBase64, $mimeType ?? null);
            
            if ($geminiResult) {
                // Geçici dosyayı sil
                if ($imagePath && file_exists($imagePath)) {
                    @unlink($imagePath);
                }
                
                return response()->json([
                    'status' => 'success',
                    'data' => [
                        'unitType' => $geminiResult['type'],
                        'unitName' => $geminiResult['name'],
                        'confidence' => $geminiResult['confidence']
                    ]
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Gemini AI Tespit Hatası: ' . $e->getMessage());
        }

        // Gemini başarısız olursa keyword bazlı tespit yap
        $unitType = $this->detectUnitByKeywords($problemDescription);
        
        // Geçici dosyayı sil
        if ($imagePath && file_exists($imagePath)) {
            @unlink($imagePath);
        }
        
        return response()->json([
            'status' => 'success',
            'data' => [
                'unitType' => $unitType['type'],
                'unitName' => $unitType['name'],
                'confidence' => 0.7
            ]
        ]);
    }

    private function detectWithGemini($description, $imageBase64 = null, $mimeType = null)
    {
        $apiKey = env('GEMINI_API_KEY');
        
        if (!$apiKey) {
            \Log::warning('GEMINI_API_KEY bulunamadı');
            return null;
        }

        // Mobil uygulamadaki kategoriler (dinamik)
        $categoryOptions = self::CATEGORY_OPTIONS;

        // Model: gemini-2.5-flash (mobil uygulamayla uyumlu)
        $model = env('GEMINI_MODEL', 'gemini-2.5-flash');
        $apiVersion = 'v1beta';
        
        $url = "https://generativelanguage.googleapis.com/{$apiVersion}/models/{$model}:generateContent?key={$apiKey}";

        // Prompt: Mobil uygulamadaki gibi sadece kategori adını iste
        $prompt = "Fotoğrafa ve açıklama metnine göre aşağıdaki kategorilerden EN UYGUN olan tek bir tanesini seç:\n";
        $prompt .= implode(', ', $categoryOptions) . ".\n\n";
        $prompt .= "Sadece kategori adını döndür. Başka açıklama yazma.\n";
        
        if ($description) {
            $prompt .= "Kullanıcı açıklaması: {$description}";
        }

        // Request body oluştur - Mobil uygulamadaki yapıyla aynı
        $requestBody = [
            'contents' => [
                [
                    'parts' => []
                ]
            ]
        ];

        // Resim varsa önce resim, sonra metin (mobil uygulamadaki sırayla aynı)
        if ($imageBase64 && $mimeType) {
            $requestBody['contents'][0]['parts'][] = [
                'inline_data' => [
                    'mime_type' => $mimeType,
                    'data' => $imageBase64
                ]
            ];
        }

        // Metin ekle
        $requestBody['contents'][0]['parts'][] = [
            'text' => $prompt
        ];

        // Gemini API'ye istek at
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestBody));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($httpCode === 200 && !$curlError) {
            $result = json_decode($response, true);
            
            if (isset($result['candidates'][0]['content']['parts'])) {
                // Tüm parts'lardan metni birleştir
                $parts = $result['candidates'][0]['content']['parts'];
                $text = '';
                foreach ($parts as $part) {
                    if (isset($part['text'])) {
                        $text .= $part['text'] . ' ';
                    }
                }
                $text = trim($text);
                
                if ($text) {
                    // Kategoriyi normalize et (mobil uygulamadaki gibi)
                    $detectedCategory = $this->normalizeCategory($text, $categoryOptions);
                    
                    if ($detectedCategory) {
                        // Sadece kategori adını döndür (mobil uygulamayla uyumlu)
                        return [
                            'type' => $detectedCategory, // Kategori adı direkt type olarak
                            'name' => $detectedCategory,  // Aynı kategori adı
                            'category' => $detectedCategory, // Orijinal kategori adı
                            'confidence' => 0.9
                        ];
                    }
                }
            }
        } else {
            \Log::error('Gemini API Hatası: HTTP ' . $httpCode . ' - ' . $curlError);
            if ($response) {
                \Log::error('Gemini Response: ' . $response);
            }
        }

        return null;
    }

    private function normalizeCategory($text, $categoryOptions)
    {
        // Metni normalize et
        $normalized = mb_strtolower(trim($text), 'UTF-8');

        // Her kategoriyi kontrol et
        foreach ($categoryOptions as $category) {
            $categoryLower = mb_strtolower($category, 'UTF-8');
            
            // Kategori adı metinde geçiyorsa
            if (strpos($normalized, $categoryLower) !== false) {
                return $category;
            }
        }

        // Direkt tam kategori ismi eşleşmesi
        foreach ($categoryOptions as $category) {
            if (mb_strtolower($category, 'UTF-8') === $normalized) {
                return $category;
            }
        }

        return null;
    }

    private function detectUnitByKeywords($description)
    {
        $description = mb_strtolower($description, 'UTF-8');
        
        // Mobil uygulamadaki kategorilere göre keyword mapping
        $keywords = [
            'Tesisatçı' => ['su', 'musluk', 'lavabo', 'klozet', 'duş', 'batarya', 'boru', 'tıkanıklık', 'su kaçağı', 'su basması', 'tesisat', 'su tesisatı'],
            'Elektrikçi' => ['elektrik', 'priz', 'sigorta', 'kablo', 'ampul', 'ışık', 'elektrik kesintisi', 'kısa devre', 'elektrikçi'],
            'Boyacı' => ['boya', 'boyacı', 'badana', 'duvar boyası', 'boyama'],
            'Doğalgazcı' => ['doğalgaz', 'doğalgazcı', 'gaz', 'kalorifer', 'kombi', 'radyatör', 'petek'],
            'Mobilyacı' => ['mobilya', 'mobilyacı', 'dolap', 'masa', 'sandalye', 'koltuk', 'yatak'],
            'Klima Servisi' => ['klima', 'soğutma', 'ısıtma', 'hava', 'termostat', 'klima servisi'],
            'Camcı' => ['cam', 'camcı', 'pencere', 'cam değişimi', 'cam tamiri'],
            'Çilingir' => ['çilingir', 'kilit', 'anahtar', 'kapı kilidi', 'asma', 'kilit açma']
        ];

        foreach ($keywords as $category => $kwList) {
            foreach ($kwList as $keyword) {
                if (strpos($description, $keyword) !== false) {
                    return [
                        'type' => $category,
                        'name' => $category
                    ];
                }
            }
        }

        // Varsayılan kategori
        return [
            'type' => 'Tesisatçı',
            'name' => 'Tesisatçı'
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required',
            'phone_number' => 'required',
            'problem_description' => 'required',
            'image' => 'nullable|image|max:2048',
            'unitType' => 'nullable|string'
        ]);

        $imagePath = null;
        $imageBase64 = null;
        $mimeType = null;
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('plumber_requests', 'public');
            $imagePath = url('storage/' . $path); // FULL URL olarak kaydet
            
            // Gemini için base64 hazırla
            $fullImagePath = storage_path('app/public/' . $path);
            if (file_exists($fullImagePath)) {
                $imageData = file_get_contents($fullImagePath);
                $imageBase64 = base64_encode($imageData);
                $mimeType = mime_content_type($fullImagePath);
            }
        }

        // Eğer unitType yoksa Gemini ile otomatik tespit yap
        $detectedCategory = $request->unitType ?? null;
        
        if (!$detectedCategory) {
            try {
                $geminiResult = $this->detectWithGemini(
                    $request->problem_description, 
                    $imageBase64, 
                    $mimeType
                );
                
                if ($geminiResult) {
                    // Gemini'den gelen kategori adını kullan
                    $detectedCategory = $geminiResult['category'] ?? $geminiResult['type'];
                } else {
                    // Gemini başarısız olursa keyword bazlı tespit
                    $keywordResult = $this->detectUnitByKeywords($request->problem_description);
                    $detectedCategory = $keywordResult['type'];
                }
            } catch (\Exception $e) {
                \Log::error('Store sırasında AI tespit hatası: ' . $e->getMessage());
                // Keyword bazlı tespit
                $keywordResult = $this->detectUnitByKeywords($request->problem_description);
                $detectedCategory = $keywordResult['type'];
            }
        }

        PlumberRequest::create([
            'id' => Str::uuid(),
            'userId' => Auth::id(),
            'address' => $request->address,
            'phoneNumber' => $request->phone_number,
            'problemDescription' => $request->problem_description,
            'status' => 'pending',
            'image' => $imagePath,
            'unitType' => $request->unitType ?? $detectedCategory,
            'detectedCategory' => $detectedCategory // Kategori adını direkt kaydet
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Tesisat talebiniz alındı'
            ], 201);
        }

        return redirect()->route('plumber_requests.index')->with('success', 'Tesisat talebiniz alındı');
    }

    public function index()
    {
        $user = Auth::user();
        $requests = PlumberRequest::where('userId', $user->id)
            ->orderByDesc('createdAt')
            ->get();

        return view('plumber_requests.index', [
            'requests' => $requests,
            'categories' => self::CATEGORY_OPTIONS
        ]);
    }

    public function review(Request $request, PlumberRequest $plumberRequest)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string'
        ]);

        if ($plumberRequest->userId !== Auth::id() || $plumberRequest->status !== 'completed') {
            return back()->with('error', 'Bu talebe değerlendirme yapamazsınız');
        }

        $plumberRequest->update([
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Değerlendirmeniz kaydedildi');
    }

    public function adminIndex()
    {
        $requests = PlumberRequest::with('user')
            ->orderByDesc('createdAt')
            ->get();

        return view('plumber_requests.admin', [
            'requests' => $requests,
            'categories' => self::CATEGORY_OPTIONS
        ]);
    }
}
