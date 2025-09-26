<?php
define('FIRM_NAME', 'Kepto Fintech');

define('IS_STAGING', 1);

// user_types
define('SUPER_ADMIN', 'super_admin');
define('SUB_ADMIN', 'sub_admin');
define('USER', 'user');

// status text
define('STATUS_ACTIVATED', 'activated');
define('STATUS_DEACTIVATED', 'deactivated');

// transaction status
define('TRANSACTION_STATUS_PENDING', 'pending');
define('TRANSACTION_STATUS_SUCCESS', 'success');
define('TRANSACTION_STATUS_FAILED', 'failed');
define('TRANSACTION_STATUS_REFUND_REQUESTED', 'refund_requested');
define('TRANSACTION_STATUS_REFUNDED', 'refunded');

// transaction types
define('TRANSACTION_TYPE_CREDIT_CARD_BILL', 'credit_card_bill');
define('TRANSACTION_TYPE_ELECTRICITY_BILL', 'electricity_bill');
define('TRANSACTION_TYPE_GAS_BILL', 'gas_bill');
define('TRANSACTION_TYPE_BROADBAND_BILL', 'broadband_bill');
define('TRANSACTION_TYPE_DTH_RECHARGE', 'dth_recharge');
define('TRANSACTION_TYPE_RENT_PAYMENT', 'rent_payment');
define('TRANSACTION_TYPE_VENDOR_PAYMENT', 'vendor_payment');
define('TRANSACTION_TYPE_MOBILE_RECHARGE', 'mobile_recharge');
define('TRANSACTION_TYPE_WATER_BILL', 'water_bill');
define('TRANSACTION_TYPE_LANDLINE_BILL', 'landline_bill');
define('TRANSACTION_TYPE_LOAN_PAYMENT', 'loan_payment');
define('TRANSACTION_TYPE_INSURANCE_PAYMENT', 'insurance_payment');

// send mail
define('ENABLE_WELCOME_MAIL', 0);

// EMAIL TEMPLATES TYPE
define('EMAIL_TEMPLATE_FORGOT_PASSWORD_RESET_OTP', "forgot_password_reset_otp");
define('EMAIL_TEMPLATE_SEND_ACCOUNT_CREDENTIALS', "send_account_credentials");
