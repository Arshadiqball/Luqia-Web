@extends('layouts.admin')
@section('content') 

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
            <h4 class="mb-sm-0">Create Plan</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Ad Plan</a></li>
                    <li class="breadcrumb-item active">{{ (!empty($plan->id)) ? 'Update Plan' : 'Create Plan'  }}</li>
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
                <form class="tablelist-form {{ !empty($plan->id) ? 'edit-form' : '' }}" autocomplete="off" name="cityForm" id="cityForm" method="post" novalidate enctype="multipart/form-data" action="{{ route('admin.plans.store') }}">
                <input type="hidden" name="id" id="id" value="{{ (!empty($plan->id)) ? $plan->id : '' }}" />
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Plan Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter Plan Name" required value="{{ (!empty($plan->name)) ? $plan->name : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Plan Name (Arabic)</label>
                            <input type="text" id="name_ar" name="name_ar" dir="rtl" class="form-control" placeholder="Enter Plan Name" required value="{{ (!empty($plan->name_ar)) ? $plan->name_ar : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Duration</label>
                            <select class="form-select js-example-basic-single status-select" id="duration" name="duration">
                                <option value="">Select Duration Type</option>
                                <option value="monthly" {{ (!empty($plan->duration) && $plan->duration == 'monthly') ? 'selected' : '' }}>Monthly</option>
                                <option value="quarterly" {{ (!empty($plan->duration) && $plan->duration == 'quarterly') ? 'selected' : '' }}>Quarterly</option>
                                <option value="yearly" {{ (!empty($plan->duration) && $plan->duration == 'yearly') ? 'selected' : '' }}>Yearly</option>
                            </select>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Type</label>
                            <select class="form-select js-example-basic-single status-select"  id="type" name="type">
                                <option value="">Select Type</option>
                                <option value="free" {{ (!empty($plan->type) && $plan->type == 'free') ? 'selected' : '' }}>Free</option>
                                <option value="basic" {{ (!empty($plan->type) && $plan->type == 'basic') ? 'selected' : '' }}>Basic</option>
                                <option value="premium" {{ (!empty($plan->type) && $plan->type == 'premium') ? 'selected' : '' }}>Premium</option>
                            </select>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Price</label>
                            <input type="text" id="price" name="price" class="form-control" placeholder="Enter Plan Price" required value="{{ (!empty($plan->price)) ? $plan->price : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Currency</label>
                            <input type="text" id="currency" name="currency" class="form-control" placeholder="Enter Plan Currency" required value="{{ (!empty($plan->currency)) ? $plan->currency : '' }}" />
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label for="customername-field" class="form-label">Description</label>
                            <textarea  id="content" name="description" class="form-control" required>{{ $plan->description??'' }}</textarea>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label for="customername-field" class="form-label">Description (Arabic)</label>
                            <textarea  id="content_ar" name="description_ar" class="form-control" required>{{ $plan->description_ar??'' }}</textarea>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Status</label> 
                            <select class="form-select js-example-basic-single status-select"  id="status" name="status">
                                <option value=""></option>
                                <option value="1" {{ (!empty($plan->status) && $plan->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (!empty($plan->status) && $plan->status == 0) ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="hstack gap-2 justify-content-between"> 
                       <a href="{{ route('admin.plans') }}" class="btn btn-success">Back</a>
                        <button type="submit" class="btn btn-success" id="submitBtn">{{ (!empty($plan->id)) ? 'Update Plan' : 'Create Plan'  }}</button>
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
    <script src="{{ asset('assets/libs/%40ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>
<script type="text/javascript" language="javascript">
    $(document).ready(function () {
       
        $("#cityForm").validate({
            rules: {
                name: {
                    required: true,
                    minlength: 3,
                },
                duration: {
                    required: true,
                },
                price: {
                    required: true,
                },
                currency: {
                    required: true,
                },
                status: {
                    required: true,
                },
            },
            messages: {
                name: {
                    required: "Please enter the emirate name.",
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
                                window.location.href = "{{ route('admin.plans') }}"; // Redirect to company list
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
    // Initialize CKEditor
  let editor;
  ClassicEditor.create(document.querySelector('#content'))
    .then(newEditor => {
      editor = newEditor;

      // Listen for changes to the editor content
      editor.model.document.on('change:data', function () {
        // Enable the update button when content is changed
        var submitButton = document.getElementById('submitBtn');
        if (submitButton.disabled) {
            submitButton.disabled = false;  
        }

      });
    })
    .catch(error => {
      console.error('Error initializing CKEditor:', error);
    });
    let editor_ar;
    ClassicEditor.create(document.querySelector('#content_ar'))
    .then(newEditor => {
        editor_ar = newEditor;

      // Listen for changes to the editor content
      editor.model.document.on('change:data', function () {
        // Enable the update button when content is changed
        var submitButton = document.getElementById('submitBtn');
        if (submitButton.disabled) {
            submitButton.disabled = false;  
        }

      });
    })
    .catch(error => {
      console.error('Error initializing CKEditor:', error);
    });
</script>
    
@endsection
