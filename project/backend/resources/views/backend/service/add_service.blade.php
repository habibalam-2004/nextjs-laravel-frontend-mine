@extends('admin.master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">Add Service</h4>
                </div>

            </div>

            <!-- Form Validation -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Add Service</h5>
                        </div><!-- end card header -->

                        <div class="card-body">

                            {{-- ------------------------------------ Form-------------------------------------------------------------- --}}
                            {{-- <form class="row g-3"> --}}
                            <form id="myForm" action="{{ route('store.service') }}" method="post" class="row g-3"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-6">
                                    <label for="validationDefault01" class="form-label">Service Name</label>
                                    <input type="text" name="service_name" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label for="validationDefault01" class="form-label">Icon</label>
                                    <input type="text" name="icon" class="form-control">
                                </div>


                                <div class="col-md-12">
                                    <label for="validationDefault01" class="form-label">Service Short Description</label>
                                    <textarea name="service_short" class="form-control" placeholder="Add Service Short Description"></textarea>
                                </div>
                                {{-- -----------------------------Quill--------------------------------------------------------------- --}}
                                <div class="col-md-12">
                                    <label for="validationDefault01" class="form-label">Service Description</label>
                                    <div id="quill-editor" style="height: 200px;"></div>
                                    <input type="hidden" name="service_desc" id="service_desc">
                                </div>
                                {{-- ------------------------------------------------------------------------------------------------------------- --}}

                                <div class="col-md-6">
                                    <label for="validationDefault01" class="form-label">Service Image</label>
                                    <input type="file" name="image" class="form-control" id="image">
                                </div>

                                <div class="col-md-6">
                                    <img id="showImage" src="{{ url('upload/no_image.jpg') }}"
                                        class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">
                                </div>


                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">Save Changes</button>
                                </div>
                            </form>

                            {{-- -------------------------------------------------------------------------------------------------- --}}

                        </div> <!-- end card-body -->
                    </div> <!-- end card-->
                </div> <!-- end col -->



            </div> <!-- container-fluid -->

        </div>



        {{-- -------------------------------- Quill------------------------------------------------------- --}}


        <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

        <!-- Include Quill JavaScript -->
        <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

        <script>
            // Initialize Quill editor
            var quill = new Quill('#quill-editor', {
                theme: 'snow'
            });

            // On form submission, update the hidden input value with the editor content
            document.getElementById('myForm').onsubmit = function() {
                document.getElementById('service_desc').value = quill.root.innerHTML;
            };
        </script>







        {{-- ------------------------------------------------------------------------------- --}}

        <script>
            const imageInput = document.getElementById('image');
            const showImage = document.getElementById('showImage');
            const originalSrc = showImage.src; // stores the original image path
            const pendingImage = null; // to track the pending image

            imageInput.addEventListener('change', function(event) {
                const file = event.target.files[0];

                if (file) {
                    showImage.src = URL.createObjectURL(file);
                    pendingImage = file; // store the pending image
                    console.log(pendingImage.src);

                    return; // ✅ Ye kaam karega kyunki callback function ke andar ho
                }

                showImage.src = originalSrc;
            });
        </script>


        {{-- <script>
            const imageInput = document.getElementById('image');
            const showImage = document.getElementById('showImage');

            const originalSrc = showImage.src; // By default from DB (like: /storage/images/user123.jpg)
            let selectedImageFile = null; // This will track the latest selected file

            imageInput.addEventListener('change', function(event) {
                const file = event.target.files[0];

                if (file) {
                    selectedImageFile = file; // Store the selected image
                    showImage.src = URL.createObjectURL(file); // Show preview
                } else if (selectedImageFile) {
                    // If no new file selected, but there was a previous selection
                    // This will keep the last selected image in preview
                    imageInput.t = selectedImageFile; // Reset input value to the last selected file name

                    // This will keep the last selected image in preview
                    // If user cancels file dialog without choosing new image
                    showImage.src = URL.createObjectURL(selectedImageFile);
                } else {
                    // Nothing selected, revert to original
                    showImage.src = originalSrc;
                }
            });

            // Optional: you can access `selectedImageFile` in your form submission logic
        </script> --}}
    @endsection
