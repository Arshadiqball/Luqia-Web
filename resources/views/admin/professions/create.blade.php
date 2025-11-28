@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
            <h4 class="mb-sm-0">Create Profession</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Profession</a></li>
                    <li class="breadcrumb-item active">{{ (!empty($profession->id)) ? 'Update Profession' : 'Create Profession' }}</li>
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
                <form class="tablelist-form {{ !empty($profession->id) ? 'edit-form' : '' }}" autocomplete="off" name="professionForm" id="professionForm" method="post" novalidate enctype="multipart/form-data" action="{{ route('admin.professions.store') }}">
                   <input type="hidden" name="id" id="id" value="{{ (!empty($profession->id)) ? $profession->id : '' }}" />
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Profession Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter Profession Name" required value="{{ (!empty($profession->name)) ? $profession->name : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Profession Name (Arabic)</label>
                            <input type="text" id="name_ar" name="name_ar" dir="rtl" class="form-control" placeholder="Enter Profession Name" required value="{{ (!empty($profession->name_ar)) ? $profession->name_ar : '' }}" />
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label for="customername-field" class="form-label">Status</label>
                            <select class="form-select js-example-basic-single status-select" data-placeholder="Select Status" name="status" id="status">
                                <option value=""></option>
                                <option value="1" {{ (!empty($profession->id) && $profession->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (!empty($profession->id) && $profession->status == 0) ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="hstack gap-2 justify-content-between">
                    <a href="{{ route('admin.professions') }}" class="btn btn-success">Back</a> 
                        <button type="submit" class="btn btn-success" id="submitBtn">{{ (!empty($profession->id)) ? 'Update Profession' : 'Create Profession' }} </button>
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
            $("#professionForm").validate({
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
                        required: "Please enter the profession name.",
                        minlength: "Profession name must be at least 3 characters.",
                    },
                    name_ar: {
                        required: "Please enter the profession name in Arabic.",
                        minlength: "Profession name in Arabic must be at least 3 characters.",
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
                                window.location.href = "{{ route('admin.professions') }}";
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
        });
    </script>
@endsection
