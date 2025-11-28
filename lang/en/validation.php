<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'The :attribute must be accepted.',
    'accepted_if' => 'The :attribute must be accepted when :other is :value.',
    'active_url' => 'The :attribute is not a valid URL.',
    'after' => 'The :attribute must be a date after :date.',
    'after_or_equal' => 'The :attribute must be a date after or equal to :date.',
    'alpha' => 'The :attribute must only contain letters.',
    'alpha_dash' => 'The :attribute must only contain letters, numbers, dashes and underscores.',
    'alpha_num' => 'The :attribute must only contain letters and numbers.',
    'array' => 'The :attribute must be an array.',
    'before' => 'The :attribute must be a date before :date.',
    'before_or_equal' => 'The :attribute must be a date before or equal to :date.',
    'between' => [
        'numeric' => 'The :attribute must be between :min and :max.',
        'file' => 'The :attribute must be between :min and :max kilobytes.',
        'string' => 'The :attribute must be between :min and :max characters.',
        'array' => 'The :attribute must have between :min and :max items.',
    ],
    'boolean' => 'The :attribute field must be true or false.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'current_password' => 'The password is incorrect.',
    'date' => 'The :attribute is not a valid date.',
    'date_equals' => 'The :attribute must be a date equal to :date.',
    'date_format' => 'The :attribute does not match the format :format.',
    'declined' => 'The :attribute must be declined.',
    'declined_if' => 'The :attribute must be declined when :other is :value.',
    'different' => 'The :attribute and :other must be different.',
    'digits' => 'The :attribute must be :digits digits.',
    'digits_between' => 'The :attribute must be between :min and :max digits.',
    'dimensions' => 'The :attribute has invalid image dimensions.',
    'distinct' => 'The :attribute field has a duplicate value.',
    'email' => 'The :attribute must be a valid email address.',
    'ends_with' => 'The :attribute must end with one of the following: :values.',
    'enum' => 'The selected :attribute is invalid.',
    'exists' => 'The selected :attribute is invalid.',
    'file' => 'The :attribute must be a file.',
    'filled' => 'The :attribute field must have a value.',
    'gt' => [
        'numeric' => 'The :attribute must be greater than :value.',
        'file' => 'The :attribute must be greater than :value kilobytes.',
        'string' => 'The :attribute must be greater than :value characters.',
        'array' => 'The :attribute must have more than :value items.',
    ],
    'gte' => [
        'numeric' => 'The :attribute must be greater than or equal to :value.',
        'file' => 'The :attribute must be greater than or equal to :value kilobytes.',
        'string' => 'The :attribute must be greater than or equal to :value characters.',
        'array' => 'The :attribute must have :value items or more.',
    ],
    'image' => 'The :attribute must be an image.',
    'in' => 'The selected :attribute is invalid.',
    'in_array' => 'The :attribute field does not exist in :other.',
    'integer' => 'The :attribute must be an integer.',
    'ip' => 'The :attribute must be a valid IP address.',
    'ipv4' => 'The :attribute must be a valid IPv4 address.',
    'ipv6' => 'The :attribute must be a valid IPv6 address.',
    'json' => 'The :attribute must be a valid JSON string.',
    'lt' => [
        'numeric' => 'The :attribute must be less than :value.',
        'file' => 'The :attribute must be less than :value kilobytes.',
        'string' => 'The :attribute must be less than :value characters.',
        'array' => 'The :attribute must have less than :value items.',
    ],
    'lte' => [
        'numeric' => 'The :attribute must be less than or equal to :value.',
        'file' => 'The :attribute must be less than or equal to :value kilobytes.',
        'string' => 'The :attribute must be less than or equal to :value characters.',
        'array' => 'The :attribute must not have more than :value items.',
    ],
    'mac_address' => 'The :attribute must be a valid MAC address.',
    'max' => [
        'numeric' => 'The :attribute must not be greater than :max.',
        'file' => 'The :attribute must not be greater than :max kilobytes.',
        'string' => 'The :attribute must not be greater than :max characters.',
        'array' => 'The :attribute must not have more than :max items.',
    ],
    'mimes' => 'The :attribute must be a file of type: :values.',
    'mimetypes' => 'The :attribute must be a file of type: :values.',
    'min' => [
        'numeric' => 'The :attribute must be at least :min.',
        'file' => 'The :attribute must be at least :min kilobytes.',
        'string' => 'The :attribute must be at least :min characters.',
        'array' => 'The :attribute must have at least :min items.',
    ],
    'multiple_of' => 'The :attribute must be a multiple of :value.',
    'not_in' => 'The selected :attribute is invalid.',
    'not_regex' => 'The :attribute format is invalid.',
    'numeric' => 'The :attribute must be a number.',
    'password' => 'The password is incorrect.',
    'present' => 'The :attribute field must be present.',
    'prohibited' => 'The :attribute field is prohibited.',
    'prohibited_if' => 'The :attribute field is prohibited when :other is :value.',
    'prohibited_unless' => 'The :attribute field is prohibited unless :other is in :values.',
    'prohibits' => 'The :attribute field prohibits :other from being present.',
    'regex' => 'The :attribute format is invalid.',
    'required' => 'The :attribute field is required.',
    'required_array_keys' => 'The :attribute field must contain entries for: :values.',
    'required_if' => 'The :attribute field is required when :other is :value.',
    'required_unless' => 'The :attribute field is required unless :other is in :values.',
    'required_with' => 'The :attribute field is required when :values is present.',
    'required_with_all' => 'The :attribute field is required when :values are present.',
    'required_without' => 'The :attribute field is required when :values is not present.',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same' => 'The :attribute and :other must match.',
    'size' => [
        'numeric' => 'The :attribute must be :size.',
        'file' => 'The :attribute must be :size kilobytes.',
        'string' => 'The :attribute must be :size characters.',
        'array' => 'The :attribute must contain :size items.',
    ],
    'starts_with' => 'The :attribute must start with one of the following: :values.',
    'string' => 'The :attribute must be a string.',
    'timezone' => 'The :attribute must be a valid timezone.',
    'unique' => 'The :attribute has already been taken.',
    'uploaded' => 'The :attribute failed to upload.',
    'url' => 'The :attribute must be a valid URL.',
    'uuid' => 'The :attribute must be a valid UUID.',
    'email_already_registered_please_login' => 'Email is already registered with another account.',
    'phone_already_registered_please_login' => 'The phone number is already registered. Please log in.',
    'profile_completed_message' => "Whether you're looking for companionship, love, or a lifelong bond, our platform is designed to help you connect with like-minded individuals who share your values, aspirations, and dreams.",
    'profile_update_message'=>'profile updated successfully',
    'data_fetched_message'=>'Data fetched successfully',
    'invalid_page'=>'page not found',
    'connection_request_sent'=>'Connection request sent',
    'update_connection_blocked'=>'Connection blocked successfully',
    'connection_request_accepted'=>'Connection request accepted',
    'report_connection_message'=>'Profile reported',
    'invalid_connection_request'=>'You cannot send request to yourself',
    'already_friend'=>'Users are already friend',
    'user_block_request'=>'Cannot send request. One of the users is blocked.',
    'update_connection_message'=>'Setting updated successfully',
    'unmatch_connection_status'=>'Connection unmatched successfully',
    'notification_setting_updated_message'=>'Notification setting updated successfully',
    'preference_updated_message'=>'preference updated successfully',
    'preference_fetched'=>'preference fetched successfully',
    'user_id_required' => 'The user ID is required.',
    'otp_required' => 'The OTP is required.',
    'validation_error_occured' => 'A validation error occurred.',
    'invalid_user' => 'The user is invalid.',
    'code_does_not_match_you_can_request_for_resending_the_code' => 'The code does not match. You can request to resend the code.',
    'password_required' => 'The password is required.',
    'email_required' => 'The email is required.',
    'valid_email' => 'Please provide a valid email address.',
    'fcm_token_required' => 'The FCM token is required.',
    'device_type_required' => 'The device type is required.',
    'account_deactivated_please_contact_admin_for_more_information' => 'The account has been deactivated. Please contact the administrator for more information.',
    'email_not_verified' => 'The email has not been verified.',
    'invalid credentials' => 'The provided credentials are invalid.',
    'invalid_credentials' => 'The provided credentials are invalid.',
    'account_verified_successfully' => 'The account has been verified successfully.',
    'verification_code_is_sent_again' => 'The verification code has been sent again.',
    'successfully_logged_in' => 'You have successfully logged in.',
    'not_allowed_to_reset_password_for_social_login_account' => 'Password reset is not allowed for social login accounts.',
    'we_have_e_mailed_an_otp_to_reset_your_password_please_check_your_inbox' => 'We have emailed an OTP to reset your password. Please check your inbox.',
    'we_have_sent_otp_to_your_phone_number_please_check_your_inbox' => 'We have sent an OTP to your phone number. Please check your inbox.',
    'something_went_wrong' => 'Something went wrong. Please try again.',
    'user_not_exist' => 'The user does not exist.',
    'password_reset_code_required' => 'The password reset code is required.',
    'invalid_otp' => 'The provided OTP is invalid.',
    'password_confirmed' => 'The password has been confirmed.',
    'password_confirmation_required' => 'Password confirmation is required.',
    'password_updated_successfully' => 'The password has been updated successfully.',
    'user_image_deleted' => 'User image deleted',
    'user_image_not_found_for_this_user' => 'Image not found for this user',
    'check_signup_successfully' => 'Email and phone verified to signup',
    'can_not_change_request_status' => 'Can not change status of this request.',
    'connection_request_rejected' => 'Connection request rejected successfully',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
