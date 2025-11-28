@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
            <h4 class="mb-sm-0">Create Country</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Country</a></li>
                    <li class="breadcrumb-item active">{{ (!empty($country->id)) ? 'Update Country' : 'Create Country' }}</li>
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
                <form class="tablelist-form {{ !empty($country->id) ? 'edit-form' : '' }}" autocomplete="off" name="countryForm" id="countryForm" method="post" novalidate enctype="multipart/form-data" action="{{ route('admin.countries.store') }}">
                   <input type="hidden" name="id" id="id" value="{{ (!empty($country->id)) ? $country->id : '' }}" />
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Country Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter Country Name" required value="{{ (!empty($country->name)) ? $country->name : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Country Name (Arabic)</label>
                            <input type="text" id="name_ar" name="name_ar" dir="rtl" class="form-control" placeholder="Enter Country Name" required value="{{ (!empty($country->name_ar)) ? $country->name_ar : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Dial Code</label>
                            <input type="text" id="dial_code" name="dial_code" class="form-control" placeholder="Enter Country Code" maxlength="5" required value="{{ (!empty($country->dial_code)) ? $country->dial_code : '' }}" />
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Status</label>
                            <select class="form-select js-example-basic-single status-select" data-placeholder="Select Status" name="status" id="status">
                                <option value=""></option>
                                <option value="1" {{ (!empty($country->status) && $country->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (!empty($country->status) && $country->status == 0) ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="profile_image" class="form-label">Flag Icon</label>
                            <input type="file" id="flag_icon" name="flag_icon"  class="form-control icon-image-field" accept="image/jpeg, image/jpg, image/png" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <img src="{{ !empty($country->flag_icon) ? $country->flag_icon : asset('assets/images/camera_placeholder.png') }}" class="img-fluid icon-image-preview" alt="profile image" style="height: 100px; width: 100px;">
                        </div>
                    </div>

                    <div class="hstack gap-2 justify-content-between">
                    <a href="{{ route('admin.countries') }}" class="btn btn-success">Back</a>
                        <button type="submit" class="btn btn-success" id="submitBtn">{{ (!empty($country->id)) ? 'Update Country' : 'Create Country' }} </button>
                        <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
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
            $.validator.addMethod("countryCoderule", function (value, element) {
            
            return this.optional(element) || /^\+\d{1,5}$/.test(value);  // Modify regex as needed
        }, "Please enter a valid country code (e.g., +1, +91).");
            $("#countryForm").validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 3,
                    },
                    dial_code: { 
                        required: true,
                        countryCoderule: true,
                        minlength: 2,
                        maxlength: 5,
                    },
                    status: {
                        required: true,
                    },
                },
                messages: {
                    name: {
                        required: "Please enter the country name.",
                        minlength: "Company name must be at least 3 characters.",
                    },
                    dial_code: {
                        required: "Please enter the dial code.",
                        countryCode: "Please enter a valid country code starting with '+' followed by digits.",
                        minlength: "Phone number must be at least 2 digits.",
                        maxlength: "Phone number cannot exceed 5 digits.",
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
                               // title: "Success!",
                                text: response.message,
                                confirmButtonText: "OK",
                                customClass: {
                                    confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                }
                            }).then(() => {
                                window.location.href = "{{ route('admin.countries') }}"; // Redirect to company list
                            });
                            // Show success message with Swal
                           
                        },
                        error: function (xhr) {
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;

                                // Display validation errors from the server
                                $.each(errors, function (key, value) {
                                    let field = $(`[name="${key}"]`);
                                    field.addClass("error"); // Add error class to the field
                                    field.after(`<label class="error">${value[0]}</label>`); // Add error message
                                });
                            } else {
                                Swal.fire({
                                    text: "Something went wrong. Please try later",
                                    iconHtml: `<img src="{{ asset('assets/images/error-circle.svg') }}" class="img-fluid">`,
                                    confirmButtonText: "OK", // Optional: Change the text of the button
                                    customClass: {
                                        confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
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
            $(document).on('change', '#flag_icon', function () {
                    $('#submitBtn').prop('disabled', false);
                });
            });
    </script>
    
@endsection
