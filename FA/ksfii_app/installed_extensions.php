<?php

/* List of installed additional extensions. If extensions are added to the list manually
	make sure they have unique and so far never used extension_ids as a keys,
	and $next_extension_id is also updated. More about format of this file yo will find in 
	FA extension system documentation.
*/

$next_extension_id = 72; // unique id for next installed extension

$installed_extensions = array (
  1 => 
  array (
    'package' => 'ksf_FA_RBAC',
    'name' => 'ksf_FA_RBAC',
    'version' => '2.4.4',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_RBAC',
    'active' => true,
  ),
  2 => 
  array (
    'package' => 'ksf_FA_HRM',
    'name' => 'ksf_FA_HRM',
    'version' => '2.4.4',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_HRM',
    'active' => true,
  ),
  3 => 
  array (
    'package' => 'ksf_FA_Calendar',
    'name' => 'ksf_FA_Calendar',
    'version' => '2.4.4',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Calendar',
    'active' => true,
  ),
  4 => 
  array (
    'package' => 'FA_ProductAttributes',
    'name' => 'FA_ProductAttributes',
    'version' => '2.4.4',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/FA_ProductAttributes',
    'active' => false,
  ),
  5 => 
  array (
    'package' => 'ksf_FA_CRM',
    'name' => 'ksf_FA_CRM',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM',
    'active' => false,
  ),
  6 => 
  array (
    'package' => 'ksf_FA_CRM_Dashboard',
    'name' => 'ksf_FA_CRM_Dashboard',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Dashboard',
    'active' => false,
  ),
  7 => 
  array (
    'package' => 'ksf_FA_DataIntegrity',
    'name' => 'ksf_FA_DataIntegrity',
    'version' => '2.4.3-1',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_DataIntegrity',
    'active' => false,
  ),
  8 => 
  array (
    'package' => 'ksf_FA_Notes',
    'name' => 'ksf_FA_Notes',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Notes',
    'active' => false,
  ),
  9 => 
  array (
    'package' => 'ksf_FA_Logging',
    'name' => 'ksf_FA_Logging',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Logging',
    'active' => false,
  ),
  10 => 
  array (
    'package' => 'ksf_FA_ImportStagingProcessing',
    'name' => 'ksf_FA_ImportStagingProcessing',
    'version' => '2.4.4',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_ImportStagingProcessing',
    'active' => false,
  ),
  11 => 
  array (
    'package' => 'ksf_FA_Woocommerce',
    'name' => 'ksf_FA_Woocommerce',
    'version' => '2.4.3-1',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Woocommerce',
    'active' => false,
  ),
  12 => 
  array (
    'package' => 'ksf_FA_Square',
    'name' => 'ksf_FA_Square',
    'version' => '2.4.4',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Square',
    'active' => false,
  ),
  13 => 
  array (
    'package' => 'ksf_FA_RelatedTo',
    'name' => 'ksf_FA_RelatedTo',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_RelatedTo',
    'active' => false,
  ),
  14 => 
  array (
    'package' => 'ksf_FA_Attachments',
    'name' => 'ksf_FA_Attachments',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Attachments',
    'active' => false,
  ),
  15 => 
  array (
    'package' => 'ksf_FA_Calendar_Webcal',
    'name' => 'ksf_FA_Calendar_Webcal',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Calendar_Webcal',
    'active' => false,
  ),
  16 => 
  array (
    'package' => 'ksf_FA_Mail',
    'name' => 'ksf_FA_Mail',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Mail',
    'active' => false,
  ),
  17 => 
  array (
    'package' => 'ksf_FA_MeetingBooking',
    'name' => 'ksf_FA_MeetingBooking',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_MeetingBooking',
    'active' => false,
  ),
  18 => 
  array (
    'package' => 'ksf_FA_QuickBudget',
    'name' => 'ksf_FA_QuickBudget',
    'version' => '2.4.3-1',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_QuickBudget',
    'active' => false,
  ),
  19 => 
  array (
    'package' => 'ksf_bank_import',
    'name' => 'ksf_bank_import',
    'version' => '2.4.3-1',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_bank_import',
    'active' => false,
  ),
  20 => 
  array (
    'package' => 'ksf_FA_CRM_Email',
    'name' => 'ksf_FA_CRM_Email',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Email',
    'active' => false,
  ),
  21 => 
  array (
    'package' => 'ksf_FA_CRM_Helpdesk',
    'name' => 'ksf_FA_CRM_Helpdesk',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Helpdesk',
    'active' => false,
  ),
  22 => 
  array (
    'package' => 'ksf_FA_HRM_TimeTrackingPayrollIntegration',
    'name' => 'ksf_FA_HRM_TimeTrackingPayrollIntegration',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_HRM_TimeTrackingPayrollIntegration',
    'active' => false,
  ),
  23 => 
  array (
    'package' => 'ksf_FA_SupportTickets',
    'name' => 'ksf_FA_SupportTickets',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_SupportTickets',
    'active' => false,
  ),
  24 => 
  array (
    'package' => 'ksf_FA_Upc2Item',
    'name' => 'ksf_FA_Upc2Item',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Upc2Item',
    'active' => false,
  ),
  25 => 
  array (
    'package' => 'ksf_formbuilder',
    'name' => 'ksf_formbuilder',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_formbuilder',
    'active' => false,
  ),
  26 => 
  array (
    'package' => 'ksf_FA_Amortization',
    'name' => 'ksf_FA_Amortization',
    'version' => '2.4.3-1',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Amortization',
    'active' => false,
  ),
  27 => 
  array (
    'package' => 'ksf_FA_Investments',
    'name' => 'ksf_FA_Investments',
    'version' => '2.4.3-1',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Investments',
    'active' => false,
  ),
  28 => 
  array (
    'package' => 'ksf_FA_Contacts',
    'name' => 'ksf_FA_Contacts',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Contacts',
    'active' => false,
  ),
  29 => 
  array (
    'package' => 'ksf_FA_Coupons',
    'name' => 'ksf_FA_Coupons',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Coupons',
    'active' => false,
  ),
  30 => 
  array (
    'package' => 'ksf_FA_Customer',
    'name' => 'ksf_FA_Customer',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Customer',
    'active' => false,
  ),
  31 => 
  array (
    'package' => 'ksf_FA_ExpenseReport',
    'name' => 'ksf_FA_ExpenseReport',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_ExpenseReport',
    'active' => false,
  ),
  32 => 
  array (
    'package' => 'ksf_FA_FormBuilder',
    'name' => 'ksf_FA_FormBuilder',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_FormBuilder',
    'active' => false,
  ),
  33 => 
  array (
    'package' => 'ksf_FA_Wallet',
    'name' => 'ksf_FA_Wallet',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Wallet',
    'active' => false,
  ),
  34 => 
  array (
    'package' => 'ksf_FA_CRM_CustomerTypes',
    'name' => 'ksf_FA_CRM_CustomerTypes',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_CustomerTypes',
    'active' => false,
  ),
  35 => 
  array (
    'package' => 'ksf_FA_CRM_Leads',
    'name' => 'ksf_FA_CRM_Leads',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Leads',
    'active' => false,
  ),
  36 => 
  array (
    'package' => 'ksf_FA_CRM_Marketing',
    'name' => 'ksf_FA_CRM_Marketing',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Marketing',
    'active' => false,
  ),
  37 => 
  array (
    'package' => 'ksf_FA_CRM_Meetings',
    'name' => 'ksf_FA_CRM_Meetings',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Meetings',
    'active' => false,
  ),
  38 => 
  array (
    'package' => 'ksf_FA_CRM_Opportunities',
    'name' => 'ksf_FA_CRM_Opportunities',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Opportunities',
    'active' => false,
  ),
  39 => 
  array (
    'package' => 'ksf_FA_CRM_Quotes',
    'name' => 'ksf_FA_CRM_Quotes',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Quotes',
    'active' => false,
  ),
  40 => 
  array (
    'package' => 'ksf_FA_CRM_Realms',
    'name' => 'ksf_FA_CRM_Realms',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Realms',
    'active' => false,
  ),
  41 => 
  array (
    'package' => 'ksf_FA_CRM_Tags',
    'name' => 'ksf_FA_CRM_Tags',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Tags',
    'active' => false,
  ),
  42 => 
  array (
    'package' => 'ksf_FA_CRM_Territories',
    'name' => 'ksf_FA_CRM_Territories',
    'version' => '-',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Territories',
    'active' => false,
  ),
  43 => 
  array (
    'package' => 'ksf_FA_Contact',
    'name' => 'ksf_FA_Contact',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Contact',
    'active' => false,
  ),
  44 => 
  array (
    'package' => 'ksf_FA_EmailManager',
    'name' => 'ksf_FA_EmailManager',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_EmailManager',
    'active' => false,
  ),
  45 => 
  array (
    'package' => 'ksf_FA_DynamicPricing',
    'name' => 'ksf_FA_DynamicPricing',
    'version' => '2.4.3',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_DynamicPricing',
    'active' => false,
  ),
  46 => 
  array (
    'package' => 'ksf_FA_ManageGL',
    'name' => 'ksf_FA_ManageGL',
    'version' => '2.4.3-1',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_ManageGL',
    'active' => false,
  ),
  47 => 
  array (
    'package' => 'ksf_FA_KnowledgeBase',
    'name' => 'ksf_FA_KnowledgeBase',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_KnowledgeBase',
    'active' => false,
  ),
  48 => 
  array (
    'package' => 'ksf_FA_Onboarding',
    'name' => 'ksf_FA_Onboarding',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Onboarding',
    'active' => false,
  ),
  49 => 
  array (
    'package' => 'ksf_FA_ProjectManagement',
    'name' => 'ksf_FA_ProjectManagement',
    'version' => '2.4.3-1',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_ProjectManagement',
    'active' => false,
  ),
  50 => 
  array (
    'package' => 'ksf_FA_SerialNumber',
    'name' => 'ksf_FA_SerialNumber',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_SerialNumber',
    'active' => false,
  ),
  51 => 
  array (
    'package' => 'ksf_FA_Workflow',
    'name' => 'ksf_FA_Workflow',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Workflow',
    'active' => false,
  ),
  52 => 
  array (
    'package' => 'ksf_FA_InvoiceAllocation',
    'name' => 'ksf_FA_InvoiceAllocation',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_InvoiceAllocation',
    'active' => false,
  ),
  53 => 
  array (
    'package' => 'ksf_FA_Forms',
    'name' => 'ksf_FA_Forms',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Forms',
    'active' => false,
  ),
  54 => 
  array (
    'package' => 'ksf_FA_Fleet',
    'name' => 'ksf_FA_Fleet',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Fleet',
    'active' => false,
  ),
  55 => 
  array (
    'package' => 'ksf_FA_GPG',
    'name' => 'ksf_FA_GPG',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_GPG',
    'active' => false,
  ),
  56 => 
  array (
    'package' => 'ksf_FA_HRM_Performance',
    'name' => 'ksf_FA_HRM_Performance',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_HRM_Performance',
    'active' => false,
  ),
  57 => 
  array (
    'package' => 'ksf_FA_HRM_Onboarding',
    'name' => 'ksf_FA_HRM_Onboarding',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_HRM_Onboarding',
    'active' => false,
  ),
  58 => 
  array (
    'package' => 'ksf_FA_HRM_Training',
    'name' => 'ksf_FA_HRM_Training',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_HRM_Training',
    'active' => false,
  ),
  59 => 
  array (
    'package' => 'ksf_FA_HRM_Contracts',
    'name' => 'ksf_FA_HRM_Contracts',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_HRM_Contracts',
    'active' => false,
  ),
  60 => 
  array (
    'package' => 'ksf_FA_HRM_Employee',
    'name' => 'ksf_FA_HRM_Employee',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_HRM_Employee',
    'active' => false,
  ),
  61 => 
  array (
    'package' => 'ksf_FA_JobDescriptions',
    'name' => 'ksf_FA_JobDescriptions',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_JobDescriptions',
    'active' => false,
  ),
  62 => 
  array (
    'package' => 'ksf_FA_Marketing',
    'name' => 'ksf_FA_Marketing',
    'version' => '2.4.19-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Marketing',
    'active' => false,
  ),
  63 => 
  array (
    'package' => 'ksf_FA_OrgChart',
    'name' => 'ksf_FA_OrgChart',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_OrgChart',
    'active' => false,
  ),
  64 => 
  array (
    'package' => 'ksf_FA_Performance',
    'name' => 'ksf_FA_Performance',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Performance',
    'active' => false,
  ),
  65 => 
  array (
    'package' => 'ksf_FA_Roster',
    'name' => 'ksf_FA_Roster',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Roster',
    'active' => false,
  ),
  66 => 
  array (
    'package' => 'ksf_FA_Training',
    'name' => 'ksf_FA_Training',
    'version' => '2.4.3-0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_Training',
    'active' => false,
  ),
  67 => 
  array (
    'package' => 'ksf_FA_product_import',
    'name' => 'ksf_FA_product_import',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_product_import',
    'active' => false,
  ),
  68 => 
  array (
    'package' => 'ksf_fa_downloader',
    'name' => 'ksf_fa_downloader',
    'version' => '2.4.3-1',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_fa_downloader',
    'active' => false,
  ),
  69 => 
  array (
    'package' => 'ksf_FA_CRM_Activity',
    'name' => 'ksf_FA_CRM_Activity',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Activity',
    'active' => false,
  ),
  70 => 
  array (
    'package' => 'ksf_FA_CRM_Communications',
    'name' => 'ksf_FA_CRM_Communications',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Communications',
    'active' => false,
  ),
  71 => 
  array (
    'package' => 'ksf_FA_CRM_Contracts',
    'name' => 'ksf_FA_CRM_Contracts',
    'version' => '2.4.0',
    'available' => '',
    'type' => 'extension',
    'path' => 'modules/ksf_FA_CRM_Contracts',
    'active' => false,
  ),
);
