@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
            <h4 class="mb-sm-0">{{ (!empty($notification->id)) ? 'Update Make' : 'Create Make' }}</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Make</a></li>
                    <li class="breadcrumb-item active">{{ (!empty($notification->id)) ? 'Update Make' : 'Create Make' }}</li>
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
                <form class="tablelist-form {{ !empty($notification->id) ? 'edit-form' : '' }}" autocomplete="off" name="countryForm" id="countryForm" method="post" novalidate enctype="multipart/form-data" action="{{ route('admin.motor_makes.store') }}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ (!empty($notification->id)) ? $notification->id : '' }}" />
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter Make Name" required value="{{ (!empty($notification->name)) ? $notification->name : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="icon" class="form-label">Icon</label>
                            <input type="file" id="icon" name="icon"  class="form-control icon-image-field" accept="image/jpeg, image/jpg, image/png" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <img src="{{ !empty($notification->icon) ? $notification->icon : asset('assets/images/camera_placeholder.png') }}" class="img-fluid icon-image-preview" alt="icon" style="height: 100px; width: 100px;">
                        </div>

                    </div>

                    <div class="hstack gap-2 justify-content-between">
                    <a href="{{ route('admin.motor_makes') }}" class="btn btn-success">Back</a>
                        <button type="submit" class="btn btn-success" id="submitBtn">{{ (!empty($notification->id)) ? 'Update Make' : 'Create Make' }} </button>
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

        $(document).on('change', '.icon-image-field', function () {
                $('#submitBtn').prop('disabled', false);
            });


        $.validator.addMethod("countryCoderule", function (value, element) {
            return this.optional(element) || /^\+\d{1,5}$/.test(value);  // Modify regex as needed
        }, "Please enter a valid country code (e.g., +1, +91).");

        
            $("#countryForm").validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 3,
                    },
                    status: {
                        required: true,
                    },
                },
                messages: {
                    name: {
                        required: "Please enter the make name.",
                        minlength: "Company name must be at least 3 characters.",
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
                                window.location.href = "{{ route('admin.motor_makes') }}"; // Redirect to company list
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
        });
    </script>
    
@endsection
