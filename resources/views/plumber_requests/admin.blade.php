@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning text-dark font-weight-bold">Tesisat Talepleri - Admin Paneli</div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Kullanıcı</th>
                                    <th>Adres</th>
                                    <th>Telefon</th>
                                    <th>Açıklama</th>
                                    <th>AI Tespit</th>
                                    <th>Durum</th>
                                    <th>Fotoğraf</th>
                                    <th>Tarih</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $request)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if($request->user)
                                                {{ $request->user->fullName ?? $request->user->email }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $request->address }}</td>
                                        <td>{{ $request->phoneNumber }}</td>
                                        <td>{{ Str::limit($request->problemDescription, 50) }}</td>
                                        <td>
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
                                                <span class="badge ai-badge" style="background-color: #8e44ad; color: white; padding: 6px 12px; border-radius: 6px; box-shadow: 0 2px 4px rgba(142, 68, 173, 0.3); font-weight: 500;">
                                                    🤖 AI Tespit: {{ $displayCategory }}
                                                </span>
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
                                                     class="img-thumbnail" 
                                                     style="max-width: 100px; max-height: 100px; cursor: pointer;"
                                                     onclick="openImageModal('{{ $request->image }}')">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $request->createdAt ? $request->createdAt->format('d.m.Y H:i') : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Henüz tesisat talebi yok.</td>
                                    </tr>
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
    }
    .ai-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(142, 68, 173, 0.4) !important;
    }
    .img-thumbnail {
        transition: transform 0.2s ease;
    }
    .img-thumbnail:hover {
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

