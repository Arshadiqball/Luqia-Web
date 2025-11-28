@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
            <h4 class="mb-sm-0">Create Dress Code</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dress Codes</a></li>
                    <li class="breadcrumb-item active">{{ (!empty($dressCode->id)) ? 'Update Dress Code' : 'Create Dress Code' }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-12">
        <div class="card" id="orderList">
            <div class="card-body">
                <form class="tablelist-form {{ !empty($dressCode->id) ? 'edit-form' : '' }}" autocomplete="off" name="dressCodeForm" id="dressCodeForm" method="post" novalidate enctype="multipart/form-data" action="{{ route('admin.dress_codes.store') }}">
                   <input type="hidden" name="id" id="id" value="{{ (!empty($dressCode->id)) ? $dressCode->id : '' }}" />
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label for="name-field" class="form-label">Dress Code Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter Dress Code Name" required value="{{ (!empty($dressCode->name)) ? $dressCode->name : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="name_ar-field" class="form-label">Dress Code Name (Arabic)</label>
                            <input type="text" id="name_ar" name="name_ar" dir="rtl" class="form-control" placeholder="Enter Dress Code Name" required value="{{ (!empty($dressCode->name_ar)) ? $dressCode->name_ar : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="status-field" class="form-label">Status</label>
                            <select class="form-select js-example-basic-single status-select" data-placeholder="Select Status" name="status" id="status">
                                <option value=""></option>
                                <option value="1" {{ (!empty($dressCode->id) && $dressCode->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (!empty($dressCode->id) && $dressCode->status == 0) ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="image" class="form-label">Gender</label>
                            <select class="form-select js-example-basic-single status-select" data-placeholder="Select Gender" name="gender" id="gender">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ (!empty($dressCode->id) && $dressCode->gender == 'Male') ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ (!empty($dressCode->id) && $dressCode->gender == 'Female') ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" id="image_field" name="image"  class="form-control icon-image-field" accept="image/jpeg, image/jpg, image/png" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <img src="{{ !empty($dressCode->image) ? $dressCode->image : asset('assets/images/camera_placeholder.png') }}" class="img-fluid icon-image-preview" alt="profile image" style="height: 100px; width: 100px;">
                        </div>
                    </div>

                    <div class="hstack gap-2 justify-content-between">
                    <a href="{{ route('admin.dress_codes') }}" class="btn btn-success">Back</a> 
                        <button type="submit" class="btn btn-success" id="submitBtn">{{ (!empty($dressCode->id)) ? 'Update Dress Code' : 'Create Dress Code' }} </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> 

@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>
    <script type="text/javascript" language="javascript">
        $(document).ready(function () {
            $("#dressCodeForm").validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 3,
                    },
                    name_ar: {
                        required: true,
                        minlength: 3,
                    },
                    status: {
                        required: true,
                    },
                },
                messages: {
                    name: {
                        required: "Please enter the dress code name.",
                        minlength: "Dress code name must be at least 3 characters.",
                    },
                    name_ar: {
                        required: "Please enter the dress code name in Arabic.",
                        minlength: "Dress code name in Arabic must be at least 3 characters.",
                    },
                    status: {
                        required: "Please select the status.",
                    },
                },
                onkeyup: function (element) {
                    $(element).valid(); // Real-time validation on keyup
                },
                onfocusout: function (element) {
                    $(element).valid(); // Validate when focus is lost
                },
                errorPlacement: function (error, element) {
                    if (element.is("select")) {
                        error.insertAfter(element.next('.select2')); 
                    } else {
                        error.insertAfter(element);
                    }
                },
                submitHandler: function (form) {
                    let formData = new FormData(form);

                    // AJAX submission
                    $.ajax({
                        url: form.action,
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        success: function (response) {
                            Swal.fire({
                                iconHtml: `<img src="{{ asset('assets/images/success-circle.svg') }}" class="img-fluid">`,
                                text: response.message,
                                confirmButtonText: "OK",
                                customClass: {
                                    confirmButton: 'custom-ok-button-class w-sm'
                                }
                            }).then(() => {
                                window.location.href = "{{ route('admin.dress_codes') }}";
                            });
                        },
                        error: function (xhr) {
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;

                                // Display validation errors from the server
                                $.each(errors, function (key, value) {
                                    let field = $(`[name="${key}"]`);
                                    field.addClass("error");
                                    field.after(`<label class="error">${value[0]}</label>`);
                                });
                            } else {
                                Swal.fire({
                                    text: "Something went wrong. Please try later",
                                    iconHtml: `<img src="{{ asset('assets/images/error-circle.svg') }}" class="img-fluid">`,
                                    confirmButtonText: "OK",
                                    customClass: {
                                        confirmButton: 'custom-ok-button-class w-sm'
                                    }
                                });
                            }
                        }
                    });

                    return false; // Prevent default form submission
                },
                invalidHandler: function(event, validator) {
                    var firstInvalidField = $(validator.errorList[0].element);
                    
                    $('html, body').animate({
                        scrollTop: firstInvalidField.offset().top - 100 
                    }, 500); 
                }
            });
            $('.icon-image-field').change(function() {
                var file = this.files[0];
                var fileType = file.type;
                var validImageTypes = ['image/png', 'image/jpeg', 'image/png'];

                if (validImageTypes.includes(fileType)) {
                    var reader = new FileReader();

                    reader.onload = function(event) {
                        $('.icon-image-preview').attr('src',event.target.result);
                    }

                    reader.readAsDataURL(file);
                }
            });
            $(document).on('change', '#image_field', function () {
                    $('#submitBtn').prop('disabled', false);
                });
        });
    </script>
@endsection
