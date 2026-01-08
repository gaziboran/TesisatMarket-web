@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-dark font-weight-bold">Tesisat Taleplerim</div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <a href="{{ route('plumber_requests.create') }}" class="btn btn-warning mb-3">Yeni Tesisatçı Çağır</a>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Adres</th>
                                    <th>Telefon</th>
                                    <th>Açıklama & Fotoğraf & AI Tespit</th>
                                    <th>Birim</th>
                                    <th>Durum</th>
                                    <th>Fotoğraf</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $request)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $request->address }}</td>
                                        <td>{{ $request->phoneNumber }}</td>
                                        <td>
                                            <div>{{ $request->problemDescription }}</div>
                                            @if($request->image)
                                                <div class="mt-2">
                                                    <img src="{{ $request->image }}" alt="Talep Fotoğrafı" 
                                                         class="img-thumbnail request-image" 
                                                         style="max-width: 150px; max-height: 150px; cursor: pointer;"
                                                         onclick="openImageModal('{{ $request->image }}')">
                                                </div>
                                            @endif
                                            @php
                                                // detectedCategory veya unitType'dan kategoriyi al
                                                $categoryName = $request->detectedCategory ?? $request->unitType;
                                                
                                                // Geçerli kategori kontrolü (sadece tanımlı kategorilerden biri olmalı)
                                                if ($categoryName && in_array($categoryName, $categories ?? [])) {
                                                    $displayCategory = $categoryName;
                                                } else {
                                                    $displayCategory = null;
                                                }
                                            @endphp
                                            @if($displayCategory)
                                                <div class="mt-2">
                                                    <span class="badge ai-badge" style="background-color: #8e44ad; color: white; padding: 6px 12px; border-radius: 6px; box-shadow: 0 2px 4px rgba(142, 68, 173, 0.3); font-weight: 500;">
                                                        🤖 AI Tespit: {{ $displayCategory }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $category = $request->detectedCategory ?? $request->unitType;
                                            @endphp
                                            @if($category && in_array($category, $categories ?? []))
                                                <span class="badge bg-info">{{ $category }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($request->status == 'pending')
                                                <span class="badge bg-secondary">Beklemede</span>
                                            @elseif($request->status == 'approved')
                                                <span class="badge bg-primary">Onaylandı</span>
                                            @elseif($request->status == 'rejected')
                                                <span class="badge bg-danger">Reddedildi</span>
                                            @elseif($request->status == 'completed')
                                                <span class="badge bg-success">Tamamlandı</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($request->image)
                                                <img src="{{ $request->image }}" alt="Talep Fotoğrafı" 
                                                     class="img-thumbnail request-image" 
                                                     style="max-width: 80px; max-height: 80px; cursor: pointer;"
                                                     onclick="openImageModal('{{ $request->image }}')">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($request->status == 'completed' && $request->rating === null)
                                                <form action="{{ route('plumber_requests.review', $request->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <div class="input-group">
                                                        <select name="rating" class="form-select" required>
                                                            <option value="">Puan</option>
                                                            @for($i=1;$i<=5;$i++)
                                                                <option value="{{ $i }}">{{ $i }}</option>
                                                            @endfor
                                                        </select>
                                                        <input type="text" name="comment" class="form-control" placeholder="Yorumunuz" required>
                                                        <button type="submit" class="btn btn-success">Gönder</button>
                                                    </div>
                                                </form>
                                            @elseif($request->rating)
                                                <span class="text-success">Puan: {{ $request->rating }}<br>Yorum: {{ $request->comment }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center">Henüz talebiniz yok.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Talep Fotoğrafı</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Talep Fotoğrafı" class="img-fluid" style="max-height: 70vh;">
            </div>
        </div>
    </div>
</div>

<style>
    .ai-badge {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: inline-block;
    }
    .ai-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(142, 68, 173, 0.4) !important;
    }
    .request-image {
        transition: transform 0.2s ease;
    }
    .request-image:hover {
        transform: scale(1.1);
    }
</style>

<script>
function openImageModal(imageUrl) {
    document.getElementById('modalImage').src = imageUrl;
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
}
</script>
@endsection 