@extends('layouts.app', ['title' => __('Galerie photo')])
@section('content')
<x-hero-band :img="$photos->first()?->url() ?? asset('assets/img/photos/galerie-8k2a0148-1280.webp')" :eyebrow="__('Galerie photo')" :title="__('Le Trôofê Festival en images.')"
  :lead="__('Danse, musique, cuisine et rencontres : revivez les temps forts du festival, côté scène comme côté village.')"
  :stats="[[$photos->count(), __('photos')], [$categories->count(), __('thèmes')]]" />
<section class="section"><div class="wrap gutter">
  @if ($photos->isEmpty())
    <x-empty icon="bi-images" :text="__('La galerie arrive bientôt.')" />
  @else
    @if ($categories->count() > 1)
    <div class="chip-row mb-4" role="group" aria-label="{{ __('Filtrer les photos') }}" data-gallery-filters>
      <button type="button" class="chip on" data-filter="all" aria-pressed="true">{{ __('Toutes') }}</button>
      @foreach ($categories as $key => $label)
        <button type="button" class="chip" data-filter="{{ $key }}" aria-pressed="false">{{ $label }}</button>
      @endforeach
    </div>
    @endif
    <div class="gallery-grid" data-gallery>
      @foreach ($photos as $i => $photo)
        <figure class="gallery-item" data-category="{{ $photo->category }}">
          <button type="button" class="gallery-open" data-gallery-index="{{ $i }}" aria-label="{{ __('Agrandir : :caption', ['caption' => $photo->tr('caption')]) }}">
            <img src="{{ $photo->url() }}" alt="{{ $photo->tr('caption') }}" @if ($photo->width && $photo->height) width="{{ $photo->width }}" height="{{ $photo->height }}" @endif loading="{{ $i < 3 ? 'eager' : 'lazy' }}" decoding="async">
          </button>
          <figcaption><span class="eyebrow">{{ $photo->categoryLabel() }}</span>{{ $photo->tr('caption') }}</figcaption>
        </figure>
      @endforeach
    </div>
  @endif
</div></section>

@if ($photos->isNotEmpty())
<div class="modal fade gallery-modal" id="gallery-lightbox" tabindex="-1" aria-label="{{ __('Galerie photo') }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl"><div class="modal-content">
    <button type="button" class="btn-close btn-close-white gallery-close" data-bs-dismiss="modal" aria-label="{{ __('Fermer') }}"></button>
    <figure class="m-0">
      <img src="" alt="" data-lightbox-img>
      <figcaption class="d-flex justify-content-between align-items-center gap-3"><span data-lightbox-caption></span><span class="small" data-lightbox-count></span></figcaption>
    </figure>
    <button type="button" class="gallery-nav prev" data-lightbox-step="-1" aria-label="{{ __('Photo précédente') }}"><i class="bi bi-chevron-left"></i></button>
    <button type="button" class="gallery-nav next" data-lightbox-step="1" aria-label="{{ __('Photo suivante') }}"><i class="bi bi-chevron-right"></i></button>
  </div></div>
</div>
<script type="application/json" id="gallery-data">{!! json_encode($photos->map(fn ($p) => ['src' => $p->url(), 'caption' => $p->tr('caption')])->values()->all(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endif
@endsection
