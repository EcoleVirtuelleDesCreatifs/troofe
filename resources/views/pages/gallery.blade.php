@extends('layouts.app', ['title' => __('Galerie photo')])
@section('content')
<x-hero-band :img="$photos[0]['src']" :eyebrow="__('Galerie photo')" :title="__('Le Trôofê Festival en images.')"
  :lead="__('Danse, musique, cuisine et rencontres : revivez les temps forts du festival, côté scène comme côté village.')"
  :stats="[[count($photos), __('photos')], [count($categories), __('thèmes')]]" />
<section class="section"><div class="wrap gutter">
  <div class="chip-row mb-4" role="group" aria-label="{{ __('Filtrer les photos') }}" data-gallery-filters>
    <button type="button" class="chip on" data-filter="all" aria-pressed="true">{{ __('Toutes') }}</button>
    @foreach ($categories as $key => $label)
      <button type="button" class="chip" data-filter="{{ $key }}" aria-pressed="false">{{ __($label) }}</button>
    @endforeach
  </div>
  <div class="gallery-grid" data-gallery>
    @foreach ($photos as $i => $photo)
      <figure class="gallery-item" data-category="{{ $photo['category'] }}">
        <button type="button" class="gallery-open" data-gallery-index="{{ $i }}" aria-label="{{ __('Agrandir : :caption', ['caption' => $photo['caption']]) }}">
          <img src="{{ $photo['src'] }}" srcset="{{ $photo['srcset'] }}" sizes="(max-width:575px) 100vw, (max-width:991px) 50vw, 33vw" alt="{{ $photo['caption'] }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" loading="{{ $i < 3 ? 'eager' : 'lazy' }}" decoding="async">
        </button>
        <figcaption><span class="eyebrow">{{ __($categories[$photo['category']]) }}</span>{{ $photo['caption'] }}</figcaption>
      </figure>
    @endforeach
  </div>
</div></section>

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
<script type="application/json" id="gallery-data">{!! json_encode(collect($photos)->map(fn ($p) => ['src' => $p['src'], 'caption' => $p['caption']])->all(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection
