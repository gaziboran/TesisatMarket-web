@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark font-weight-bold">Tesisatçı Çağır</div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('plumber_requests.store') }}" method="POST" enctype="multipart/form-data" id="plumberRequestForm">
                        @csrf
                        <input type="hidden" name="unitType" id="unitType" value="">
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Adres</label>
                            <input type="text" name="address" id="address" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Telefon Numarası</label>
                            <input type="text" name="phone_number" id="phone_number" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="problem_description" class="form-label">Sorununuz</label>
                            <textarea name="problem_description" id="problem_description" class="form-control" rows="4" required></textarea>
                            <small class="text-muted">Sorununuzu yazdıktan sonra "AI ile Tespit Et" butonuna tıklayarak hangi birim gerektiğini öğrenebilirsiniz.</small>
                        </div>
                        <div class="mb-3">
                            <button type="button" id="detectUnitBtn" class="btn btn-info mb-2">
                                <i class="fas fa-robot"></i> AI ile Tespit Et
                            </button>
                            <div id="detectionResult" class="alert alert-info d-none mt-2">
                                <strong>Tespit Edilen Birim:</strong> <span id="detectedUnitName"></span>
                                <br>
                                <small>Güven: <span id="detectionConfidence"></span>%</small>
                            </div>
                            <div id="detectionLoading" class="d-none">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Yükleniyor...</span>
                                </div>
                                <span class="ms-2">AI analiz ediyor...</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Fotoğraf (isteğe bağlı)</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <small class="text-muted">Fotoğraf yükleyerek daha doğru tespit yapabilirsiniz.</small>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">Tesisatçı Çağır</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const detectBtn = document.getElementById('detectUnitBtn');
    const problemDescription = document.getElementById('problem_description');
    const imageInput = document.getElementById('image');
    const detectionResult = document.getElementById('detectionResult');
    const detectionLoading = document.getElementById('detectionLoading');
    const detectedUnitName = document.getElementById('detectedUnitName');
    const detectionConfidence = document.getElementById('detectionConfidence');
    const unitTypeInput = document.getElementById('unitType');

    detectBtn.addEventListener('click', function() {
        const description = problemDescription.value.trim();
        const imageFile = imageInput.files[0];

        if (!description && !imageFile) {
            alert('Lütfen sorun açıklaması yazın veya fotoğraf yükleyin.');
            return;
        }

        // Loading göster
        detectionLoading.classList.remove('d-none');
        detectionResult.classList.add('d-none');
        detectBtn.disabled = true;

        // FormData oluştur
        const formData = new FormData();
        if (description) {
            formData.append('problem_description', description);
        }
        if (imageFile) {
            formData.append('image', imageFile);
        }

        // CSRF token ekle
        formData.append('_token', '{{ csrf_token() }}');

        // API'ye istek at
        fetch('{{ route("plumber_requests.detect_unit") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('HTTP error! status: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            detectionLoading.classList.add('d-none');
            detectBtn.disabled = false;

            console.log('AI Tespit Sonucu:', data);

            if (data.status === 'success' && data.data) {
                const unitName = data.data.unitName || 'Genel Tesisat';
                const confidence = Math.round((data.data.confidence || 0.7) * 100);
                const unitType = data.data.unitType || 'genel';

                detectedUnitName.textContent = unitName;
                detectionConfidence.textContent = confidence;
                unitTypeInput.value = unitType;

                detectionResult.classList.remove('d-none');
                detectionResult.classList.remove('alert-danger');
                detectionResult.classList.add('alert-success');
            } else {
                // Hata durumunda bile keyword bazlı tespit sonucunu göster
                detectionResult.classList.remove('d-none');
                detectionResult.classList.remove('alert-success');
                detectionResult.classList.add('alert-warning');
                detectedUnitName.textContent = 'Tespit yapılamadı - Lütfen tekrar deneyin';
                detectionConfidence.textContent = '0';
            }
        })
        .catch(error => {
            console.error('AI Tespit Hatası:', error);
            detectionLoading.classList.add('d-none');
            detectBtn.disabled = false;
            detectionResult.classList.remove('d-none');
            detectionResult.classList.remove('alert-success');
            detectionResult.classList.add('alert-danger');
            detectedUnitName.textContent = 'Bağlantı hatası - Keyword bazlı tespit kullanılıyor';
            detectionConfidence.textContent = '0';
        });
    });
});
</script>
@endsection 