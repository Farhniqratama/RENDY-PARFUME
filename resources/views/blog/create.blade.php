@extends('layouts.default')
@section('title', __( 'Tambah Blog' ))
@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<div class="nk-content-inner">
    <div class="nk-content-body">
        <div class="components-preview wide-md mx-auto">
            <div class="nk-block nk-block-lg">
                <div class="nk-block-head">
                    <div class="nk-block-head-content">
                        <h4 class="title nk-block-title">Tambah Blog</h4>
                        @include('layouts.partials.notification')
                    </div>
                </div>
                <div class="card card-bordered card-preview" style="padding: 30px;">
                    <div class="card-inner">
                        <div class="preview-block">
                            <form id="bannerForm" method="POST" action="{{ URL::to('/do-add-blog') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-4">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Judul (Title)</label>
                                            <div class="form-control-wrap">
                                                <input type="text" name="title" id="titleInput" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Deskripsi (Description)</label>
                                            <div class="form-control-wrap">
                                                <textarea name="description" id="descInput" class="form-control" required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">Upload Gambar (Opsional)</label>
                                            <div class="form-control-wrap">
                                                <input type="file" id="imageInput" class="form-control" accept="image/*">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <img id="preview" style="display:none;max-width: 100%; margin-top: 10px;"
                                            alt="Preview Image">
                                    </div>

                                    <div class="col-sm-12" style="margin-top: 15px;">
                                        <div class="form-group">
                                            <button type="button" id="cropButton"
                                                class="btn btn-secondary" style="display: none;">Crop</button>
                                        </div>
                                    </div>

                                    <!-- Crop Image Area -->
                                    <div class="col-sm-12" id="cropArea" style="margin-top: 20px; display: none;">
                                        <img id="cropImage" style="width: 100%; max-height: 400px;" alt="Crop Image">
                                    </div>

                                    <!-- Save Crop -->
                                    <div class="col-sm-12" id="saveCropArea" style="margin-top: 20px;">
                                        <button type="button" id="saveCrop" class="btn btn-primary">Simpan Blog</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    let cropper;
    const imageInput = document.getElementById('imageInput');
    const preview = document.getElementById('preview');
    const cropImage = document.getElementById('cropImage');
    const cropArea = document.getElementById('cropArea');
    const saveCropArea = document.getElementById('saveCropArea');
    const saveCrop = document.getElementById('saveCrop');
    const cropButton = document.getElementById('cropButton');
    
    const titleInput = document.getElementById('titleInput');
    const descInput = document.getElementById('descInput');
    let isImageSelected = false;

    // Display preview and initialize Cropper.js
    imageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            isImageSelected = true;
            cropButton.style.display = 'inline-block';
            const reader = new FileReader();
            reader.onload = (event) => {
                preview.style.display = 'none';

                // Set the image source for both preview and cropping
                preview.src = event.target.result;
                preview.style.display = 'block';
                cropImage.src = event.target.result;
                cropArea.style.display = 'block';
                // saveCropArea.style.display = 'none';

                // Destroy existing cropper instance if any
                if (cropper) {
                    cropper.destroy();
                }

                // Initialize Cropper.js with high-quality settings
                cropper = new Cropper(cropImage, {
                    aspectRatio: 1.5,
                    viewMode: 1,
                    scalable: true,
                    zoomable: true,
                    responsive: true,
                    restore: false,
                    checkCrossOrigin: false,
                    checkOrientation: false,
                    imageSmoothingEnabled: true,  // Ensures smooth edges
                });
            };
            reader.readAsDataURL(file);
        } else {
            isImageSelected = false;
        }
    });

    // Crop Image & Maintain High Quality
    cropButton.addEventListener('click', () => {
        const canvas = cropper.getCroppedCanvas({
            width: 1200,  
            height: 800, 
            imageSmoothingEnabled: true, // Ensures better quality
        });

        // saveCropArea.style.display = 'block';

        // Convert canvas to Blob to maintain quality
        canvas.toBlob((blob) => {
            const url = URL.createObjectURL(blob);
            preview.src = url;
        }, "image/jpeg", 1.0); // Maximum quality
    });

    // Save & Upload the Cropped Image
    saveCrop.addEventListener('click', () => {
        const formData = new FormData();
        formData.append('title', titleInput.value);
        formData.append('description', descInput.value);
        formData.append('_token', '{{ csrf_token() }}');

        if(isImageSelected) {
            const croppedCanvas = cropper.getCroppedCanvas({
                width: 1200, 
                height: 800,
                imageSmoothingEnabled: true,
            });

            croppedCanvas.toBlob((blob) => {
                formData.append('image', blob, 'blog.jpg');
                submitForm(formData);
            }, "image/jpeg", 1.0); 
        } else {
            submitForm(formData);
        }
    });

    function submitForm(formData) {
        fetch('{{ URL::to('/do-add-blog') }}', {
            method: 'POST',
            body: formData,
        })
        .then((response) => response.json())
        .then((data) => {
            window.location.href = '/blog';
        })
        .catch((error) => {
            console.error('Error:', error);
        });
    }
</script>



@endsection