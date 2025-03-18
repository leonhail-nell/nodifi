<?php

return [
    'online_loans' => [
        'leads_quote' => "Hi :name,\nThank you for requesting a finance quote. One of the team members from Online Loans Team will be in touch with you shortly to discuss.",
    ],

    'nodifi' => [
        'invite_applicant' => "Hi :firstName,\nPlease click the link below to start your application.\n:url\nRegards,\n:sender",
    ],

    'privacy' => [
        'consumer' => "Hi :name,\nThe link below will take you to our privacy consent, credit guide and quote form to sign securely. Please sign both sections to accept the terms. If you have any questions, you can reach out to your broker directly.\n:url",
        'commercial' => "Hi :name,\nThe link below will take you to our privacy consent form to sign securely. Please sign the document to accept the terms. If you have any questions, you can reach out to your broker directly.\n:url",
    ],

    'broker_acknowledgement' => "Hi :name,\nThe link below will take you to our Broker Acknowledgement document to sign securely. If you have any questions, you can reach out to your broker directly.\n:url",

    'templates' => [
        'Lead' => [
            'Attempted 1' => "Hi :first_name, \nThis is :broker_name from :broker_group. I just tried contacting you in regards to your loan enquiry. Please give me a call on :broker_phone number to discuss your options, alternatively please let me know a time that best suits you vie email to :broker_email. I look forward to speaking with you!",
            'Attempted 2' => "Hi :first_name, \n:broker_name from :broker_group here, just following up on the finance enquiry you made. Please give me a call back on :broker_phone to get things moving.",
            'Attempted 3' => 'Hey :first_name, do you have a few minutes today to have a chat about your finance enquiry? Please let me know a time that best suits via email to :broker_email. :broker_name from :broker_group',
            'Attempted 4' => "Hey there :first_name, \nI'm trying to get in touch to continue your finance enquiry. \nFeel free to respond send any queries you have to :broker_email. :broker_name from :broker_group.",
            'Attempted 5' => "Hi :first_name, unfortunately we've been unable to reach you to help with your enquiry for finance, I would love to assist in any way I can. Are you still interested? Please respond Yes/No to the email I have just sent to advise.",
        ],
        'Application' => [
            'Please Call - Generic' => "Hi :first_name, \nI just tried contacting you regarding your loan application. \nPlease call me back when you have a chance to discuss. \n:broker_name from :broker_group :broker_phone",
            'Please Call - Great News' => "Hi :first_name, \nI have some GREAT NEWS! \nWhen you have a moment, please give me a call to discuss. \n:broker_name from :broker_group \n:broker_phone",
            'Submitted To Lender' => 'Great news - just a quick message to let you know that your application has been submitted to the lender. We will be in touch as soon as we have an update.',
            'Submission Follow Up' => "Hi :first_name, \nI just tried to call you to discuss your loan application, please give me a call back to discuss on :broker_phone. \n:broker_name from :broker_group",
            'Approved - Call Back' => "Congratulations! Your loan application is approved. \nPlease give me a call back on :broker_phone to discuss the details and next steps. \n:broker_name from :broker_group",
            'Approved - Follow Up 1' => "Hi :first_name, \nI have tried to contact you regarding your loan approval. Please call me back on\n:broker_phone so we can have the loan settled for you ASAP. \n:broker_name from :broker_group",
            'Approved - Follow Up 2' => "Hi :first_name,\nI have tried to contact you regarding your loan approval. Please feel free to respond via email to :broker_email with any queries you may have. I look forward to helping you finalise your loan.\n:broker_name from :broker_group\n:broker_phone",
            'Expiring Approval - Call Back' => "Hi :first_name, \nWe have not heard back from you in regards to your approval. The approval is about to expire, can you please urgently call me back on :broker_phone to hold your approval open.\n:broker_name from :broker_group",
            'Asset Search 1' => "Hi :first_name, \nJust checking in after your loan approval. Have you found anything you like? Please let me know if you need any assistance at all.\n \n:broker_name from :broker_group \n:broker_phone",
            'Asset Search 2' => "Hi :first_name, \nJust following up to see how your asset search is going? Do you need any assistance at all? Please give me a call for assistance any time on :broker_phone .\n:broker_name from :broker_group",
            'Tax Invoice Requested - Dealer' => "Hi :first_name, just letting you know I have requested your tax invoice from the supplier. As soon as I receive this, we can move to loan documents and settlement. I'll be in touch as soon as I receive it.",
            'Private Sale Documents Requested' => "Hi :first_name, just letting you know I have contacted the private vendor and have requested the information needed. As soon as I receive this, we can move to loan documents and settlement. I'll be in touch as soon as I receive it.",
            'Pre Loan Documents' => 'Hi :first_name, I am preparing your Loan Documents and will be in touch shortly to guide you through the final steps.',
            'Loan Documents Sent' => "Hi :first_name, \nA quick message to let you know that your loan documents are in your email inbox for signing. Please read the instructions carefully and reach out any time if there are any questions.\n \n:broker_name from :broker_group \n:broker_phone",
            'Loan Documents - Follow Up 1' => "Hi :first_name, just following up on your loan documents. Please let me know if you have any questions or need any assistance at all.\n \n:broker_name from :broker_group \n:broker_phone",
            'Loan Documents - Follow Up 2' => "Hi :first_name, Im ready to have your loan settled! Can you please advise via return email to :broker_email when we can expect the signed loan documents? \nAlternatively, please feel free to call me on :broker_phone for any assistance.\n:broker_name from :broker_group",
            'Sent for Settlement' => "Hi :first_name, \nA quick message to advise your loan has been submitted to the lender for settlement. \nWe will be in contact with any updates.",
            'Settled - Call Back' => "Hi :first_name, \nCongratulations, your loan is now Settled! Please give me a call back when you are free to discuss the next steps. \n:broker_name from :broker_group \n:broker_phone",
            'Settled - Call Back w/ Review' => "Hi :first_name, \nCongratulations, your loan is now Settled! If you could kindly leave a review on the link below that would be appreciated. :review_link Thank you again for your business.",
            'Loan Documents Sent w/ Broker Acknowledgement' => 'Hi :first_name, Your loan documents have now been sent to you along with our Broker Acknowledgement form via SMS. Please read the instructions carefully and reach out any time if there are any questions. :broker_name from :broker_group"
',
        ],
        'Supporting Documents' => [
            'Follow Up 1' => "Hi :first_name, just following up on the documents I requested for your loan approval. \nPlease let me know if you have any issues or questions. \n \n:broker_name from :broker_group \n:broker_phone",
            'Follow Up 2' => "Hi :first_name, any luck with those supporting documents I requested for your loan approval? Please let me know if there’s anything I can do to assist. \n:broker_name from :broker_group \n:broker_phone",
            'Follow Up 3' => "Hi :first_name, I'm ready to assist with your finance approval as soon as I have your supporting documents. Please return them today so we can lock in your approval! Give me a call anytime if you have any queries at all.\n  \n:broker_name from :broker_group \n:broker_phone",
            'Follow Up 4' => "Hi :first_name, just following up on the documents that I require to help with your finance approval. If you no longer require the loan, please send an email to :broker_email to advise, and I will close your application for you.\n \n:broker_name from :broker_group \n:broker_phone",
        ],
        'Bank Statements' => [
            '3 Months Personal' => "Hi :first_name \nAs part of your loan assessment, we require 3 months bank statements from all personal transaction accounts. This can be completed easily by following the secure link below and following the prompts.\n \nPlease email us at :broker_email if you have any questions.\n \n:bankstatements_3_months_personal \nRegards, :broker_name \n:broker_group",
            '6 Months Personal' => "Hi :first_name \nAs part of your loan assessment, we require 6 months bank statements from all personal transaction accounts. This can be completed easily by following the secure link below and following the prompts.\n \nPlease email us at :broker_email if you have any questions.\n \n:bankstatements_6_months_personal \nRegards, :broker_name \n:broker_group",
            '3 Months Business' => "Hi :first_name \nAs part of your loan assessment, we require 3 months bank statements from all business transaction accounts. This can be completed easily by following the secure link below and following the prompts.\n \nPlease email us at :broker_email if you have any questions.\n \n:bankstatements_3_months_business \nRegards, :broker_name \n:broker_group",
            '6 Months Business' => "Hi :first_name \nAs part of your loan assessment, we require 6 months bank statements from all business transaction accounts. This can be completed easily by following the secure link below and following the prompts.\n \nPlease email us at :broker_email if you have any questions.\n \n:bankstatements_6_months_business \nRegards, :broker_name \n:broker_group",
        ],
    ],
];
