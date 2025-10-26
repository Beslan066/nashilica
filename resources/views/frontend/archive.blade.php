@extends('layouts.app')

@section('content')
    <section class="pt-65 pb-65">
        <div class="container">
            <div class="archive-header pb-65">
                <div class="archive-header-title">
                    <h1 class="font-heading mb-30">Design System
                    </h1>
                    <p class="mb-0">Style Guide</p>
                </div>
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow">Home</a>
                    <span></span> Design
                </div>
            </div>
            <div class="hr"></div>
        </div>
    </section>
    <section class="pt-65">
        <div class="container">
            <h3 class="font-heading mb-50">Color Brand</h3>
            <div class="color-box-cover">
                <div class="color-box hover-up-3">
                    <div class="color-preview bg-brand-1"></div>
                    <div class="color-info">
                        <h5 class="mb-0">Brand 1</h5>
                        <h6 class="text-grey-100">#ffcda3</h6>
                    </div>
                </div>
                <div class="color-box hover-up-3">
                    <div class="color-preview bg-brand-2"></div>
                    <div class="color-info">
                        <h5 class="mb-0">Brand 2</h5>
                        <h6 class="text-grey-100">#fce2ce</h6>
                    </div>
                </div>
                <div class="color-box hover-up-3">
                    <div class="color-preview bg-brand-3"></div>
                    <div class="color-info">
                        <h5 class="mb-0">Brand 3</h5>
                        <h6 class="text-grey-100">#ffede5</h6>
                    </div>
                </div>
                <div class="color-box hover-up-3">
                    <div class="color-preview bg-brand-4"></div>
                    <div class="color-info">
                        <h5 class="mb-0">Brand 4</h5>
                        <h6 class="text-grey-100">#fff5ef</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
