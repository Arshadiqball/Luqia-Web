@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
            <h4 class="mb-sm-0">Create Language</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Language</a></li>
                    <li class="breadcrumb-item active">{{ (!empty($language->id)) ? 'Update Language' : 'Create Language' }}</li>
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
                <form class="tablelist-form {{ !empty($country->id) ? 'edit-form' : '' }}" autocomplete="off" name="languageForm" id="languageForm" method="post" novalidate enctype="multipart/form-data" action="{{ route('admin.languages.store') }}">
                   <input type="hidden" name="id" id="id" value="{{ (!empty($language->id)) ? $language->id : '' }}" />
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Language Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter Language Name" required value="{{ (!empty($language->name)) ? $language->name : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Language Name (Arabic)</label>
                            <input type="text" id="name_ar" name="name_ar" dir="rtl" class="form-control" placeholder="Enter Language Name" required value="{{ (!empty($language->name_ar)) ? $language->name_ar : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Language Code</label>
                            <input type="text" id="code" name="code" class="form-control" placeholder="Enter Language Code" maxlength="5" required value="{{ (!empty($language->code)) ? $language->code : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Status</label>
                            <select class="form-select js-example-basic-single status-select" data-placeholder="Select Status" name="status" id="status">
                                <option value=""></option>
                                <option value="1" {{ (!empty($language->id) && $language->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (!empty($language->id) && $language->status == 0) ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="hstack gap-2 justify-content-between">
                    <a href="{{ route('admin.languages') }}" class="btn btn-success">Back</a> 
                        <button type="submit" class="btn btn-success" id="submitBtn">{{ (!empty($language->id)) ? 'Update Language' : 'Create Language' }} </button>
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
            $.validator.addMethod("languageCodeRule", function (value, element) {
                // The regex matches 2 to 5 lowercase letters for language codes like 'en', 'fr', 'es', etc.
                return this.optional(element) || /^[a-z]{2,5}$/.test(value);
            }, "Please enter a valid language code (e.g., en, fr, es).");
            $.validator.addMethod("decimalRule", function (value, element) {
                return this.optional(element) || /^\d+(\.\d{1,2})?$/.test(value);
            }, "Please enter a valid price (e.g., 10.50)");
            $("#languageForm").validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 3,
                    },
                    name_ar: {
                        required: true,
                        minlength: 3,
                    },
                    code: { 
                        required: true,
                        languageCodeRule: true,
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
                    code: {
                        required: "Language code is required.",
                        countryCode: "Please enter a valid language code starting with .", 
                        minlength: "Language code must be at least 2 characters long.",
                        maxlength: "Language code cannot exceed 5 characters.",
                    },
                    // translation_price: {
                    //     required: "Please enter the translation price.",
                    //     decimalRule: "Enter a valid price (e.g., 10.50).",
                    //     min: "Translation price cannot be negative.",
                    // },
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
                            // Show success message with Swal

                            Swal.fire({
                                iconHtml: `<img src="{{ asset('assets/images/success-circle.svg') }}" class="img-fluid">`,
                               // title: "Success!",
                                text: response.message,
                                confirmButtonText: "OK",
                                customClass: {
                                    confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                }
                            }).then(() => {
                                window.location.href = "{{ route('admin.languages') }}"; // Redirect to company list
                            });
                          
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
