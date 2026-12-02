@extends('templates.front.main')
@section('customcss')
<link rel="stylesheet" href="/assets/css/front/gallery.css" />
<title>Gallery | NextGen Impact</title>
<style>
.main-banner-pages img{
    object-position: center !important;
}
</style>
@endsection
@section('body')
@inject('cms', 'App\Services\HomeCms')
<x-mainbanner :name="$cms->get('gallery','banner_title','Our Gallery')" :para="$cms->get('gallery','banner_text','Moments of Hope, Compassion & Change..')" :imgs="$cms->get('gallery','banner_image','/assets/imgs/3/2%20(50).webp')" />

@php
    $gImgs = $cms->items('gallery.images');
    $gCats = $gImgs->pluck('category')->filter()->unique()->values();
@endphp

<section class="gallery-section">
    <div class="container">
       <div class="about-clm text-center">
            <div class="title ct-tooltip" data-animate="fade-left">{{ $cms->get('gallery','tag','Our Gallery') }}</div>
            <h2 data-animate="fade-right">{{ $cms->get('gallery','heading','Stories Through') }} <span> {{ $cms->get('gallery','heading_span','Pictures') }}</span></h2>
            <p class="theme-para" data-animate="fade-right" data-delay="2">{{ $cms->get('gallery','para') }}</p>
        </div>
        <div class="gallery-filters mt-4">
            <button class="gallery-filter active" data-filter="all">All</button>
            @foreach($gCats as $cat)
            <button class="gallery-filter" data-filter="{{ \Illuminate\Support\Str::slug($cat) }}">{{ $cat }}</button>
            @endforeach
        </div>
        <div class="gallery-grid" id="galleryGrid">
        @foreach($gImgs as $g)
            <div class="gallery-item" data-category="{{ \Illuminate\Support\Str::slug($g->category) }}" data-title=""
                data-description="{{ $g->category }}"
                data-image="{{ $g->image }}">

                <img src="{{ $g->image }}" alt="{{ $g->alt ?: 'Gallery photo' }}" loading="lazy">

                <div class="gallery-zoom">
                    <i class="bi bi-zoom-in"></i>
                </div>

                <div class="gallery-content">
                    <span>{{ $g->tag }}</span>
                </div>
            </div>
        @endforeach
        </div>
    </div>
</section>

@include('partials.office-cta', ['ctaClass' => 'other-cta-section'])

<div class="modal fade gallery-modal" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-body">

                <button type="button" class="lightbox-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>


                <button type="button" class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Previous image">
                    <i class="bi bi-chevron-left"></i>
                </button>


                <img id="lightboxImage" class="lightbox-image" src="" alt="">


                <button type="button" class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Next image">
                    <i class="bi bi-chevron-right"></i>
                </button>


                <div class="lightbox-caption">

                    <h5 id="lightboxTitle"></h5>

                    <p id="lightboxDescription"></p>

                </div>

            </div>

        </div>

    </div>

</div>



<script>
document.addEventListener("DOMContentLoaded", function() {

    const galleryItems = Array.from(
        document.querySelectorAll(".gallery-item")
    );

    const filterButtons = document.querySelectorAll(
        ".gallery-filter"
    );

    const modalElement = document.getElementById(
        "galleryModal"
    );

    const galleryModal = new bootstrap.Modal(
        modalElement
    );

    const lightboxImage = document.getElementById(
        "lightboxImage"
    );

    const lightboxTitle = document.getElementById(
        "lightboxTitle"
    );

    const lightboxDescription = document.getElementById(
        "lightboxDescription"
    );

    const prevButton = document.getElementById(
        "lightboxPrev"
    );

    const nextButton = document.getElementById(
        "lightboxNext"
    );

    let visibleItems = [...galleryItems];
    let currentIndex = 0;


    filterButtons.forEach(function(button) {
        button.addEventListener("click", function() {
            const filter = this.dataset.filter;
            filterButtons.forEach(function(btn) {
                btn.classList.remove("active");
            });

            this.classList.add("active");

            visibleItems = [];

            galleryItems.forEach(function(item) {

                const category =
                    item.dataset.category;

                if (
                    filter === "all" ||
                    category === filter
                ) {
                    item.style.display = "";
                    visibleItems.push(item);
                } else {
                    item.style.display = "none";
                }
            });
        });
    });



    galleryItems.forEach(function(item) {

        item.addEventListener("click", function() {

            const index = visibleItems.indexOf(this);

            if (index === -1) {
                return;
            }

            currentIndex = index;

            showImage(currentIndex);

            galleryModal.show();

        });

    });



    function showImage(index) {

        if (!visibleItems.length) {
            return;
        }

        if (index < 0) {
            index = visibleItems.length - 1;
        }

        if (index >= visibleItems.length) {
            index = 0;
        }

        currentIndex = index;

        const item = visibleItems[currentIndex];

        const image =
            item.dataset.image;

        const title =
            item.dataset.title;

        const description =
            item.dataset.description;


        lightboxImage.src = image;

        lightboxImage.alt = title;

        lightboxTitle.textContent = title;

        lightboxDescription.textContent =
            description;

    }



    prevButton.addEventListener("click", function(event) {

        event.stopPropagation();

        showImage(currentIndex - 1);

    });



    nextButton.addEventListener("click", function(event) {

        event.stopPropagation();

        showImage(currentIndex + 1);

    });



    document.addEventListener("keydown", function(event) {

        if (!modalElement.classList.contains("show")) {
            return;
        }

        if (event.key === "ArrowLeft") {
            showImage(currentIndex - 1);
        }

        if (event.key === "ArrowRight") {
            showImage(currentIndex + 1);
        }

        if (event.key === "Escape") {
            galleryModal.hide();
        }

    });



    modalElement.addEventListener(
        "hidden.bs.modal",
        function() {

            lightboxImage.src = "";

        }
    );

});
</script>

@endsection