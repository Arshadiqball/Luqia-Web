@extends('layouts.admin')
@section('content') 

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
            <h4 class="mb-sm-0">Create Category Atribute</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Category Atributes</a></li>
                    <li class="breadcrumb-item active">{{ (!empty($categoryatribute->id)) ? 'Update Category Atribute' : 'Create Category Atribute'  }}</li>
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
                <form class="tablelist-form {{ !empty($categoryatribute->id) ? 'edit-form' : '' }}" autocomplete="off" name="categoryatributeForm" id="categoryatributeForm" method="post" novalidate enctype="multipart/form-data" action="{{ route('admin.category_atributes.store') }}">
                <input type="hidden" name="id" id="id" value="{{ (!empty($categoryatribute->id)) ? $categoryatribute->id : '' }}" />
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Category Name</label>
                            <select class="form-select js-example-basic-single" data-placeholder="Select Category" name="category_id" id="category_id">
                                <option value=""></option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (!empty($categoryatribute->category_id) && $categoryatribute->category_id == $category->id) ? 'selected' : '' }}>{{ $category->parent->name.' > '.$category->name }}</option>
                                @endforeach
                                
                            </select>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Category Atribute Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter Atribute Name" required value="{{ (!empty($categoryatribute->name)) ? $categoryatribute->name : '' }}" name="name" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Category Atribute Name (Arabic)</label>
                            <input type="text" id="name_ar" name="name_ar" dir="rtl" class="form-control" placeholder="Enter Atribute Name (Arabic)" required value="{{ (!empty($categoryatribute->name_ar)) ? $categoryatribute->name_ar : '' }}" name="name" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Status</label>
                            <select class="form-select js-example-basic-single status-select" data-placeholder="Select Status" id="status" name="status">
                                <option value=""></option>
                                <option value="1" {{ (!empty($categoryatribute->status) && $categoryatribute->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (!empty($categoryatribute->status) && $categoryatribute->status == 0) ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="hstack gap-2 justify-content-between">
                        <a href="{{ route('admin.category_atributes') }}" class="btn btn-success">Back</a>
                        <button type="submit" class="btn btn-success" id="submitBtn">{{ (!empty($categoryatribute->id)) ? 'Update Category Atribute' : 'Create Category Atribute'  }} </button>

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
            $("#categoryatributeForm").validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 3,
                    },
                    status: {
                        required: true,
                    },
                    category_id: {
                        required: true,
                    },
                },
                messages: {
                    name: {
                        required: "Please enter the emirate name.",
                        minlength: "Atribute name must be at least 3 characters.",
                    },
                    name_ar: {
                        required: "Please enter the emirate name.",
                        minlength: "Atribute name must be at least 3 characters.",
                    },
                    status: {
                        required: "Please select the status.",
                    },
                    category_id: {
                        required: "Please select the Category.",
                    },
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
                                window.location.href = "{{ route('admin.category_atributes') }}"; // Redirect to company list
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
