{
    "data": {
        "application" : "{app guid}",                       // must be existing app guid
        "email"       : "{applicant email}",                // required
        "redirect-url": "{redirect url}",                   // optional
        "first-name"  : "{applicant first name}",           // optional
        "last-name"   : "{applicant last name}",            // optional
        "email-template" : "tenant-default",                // always present and must be existing to the above list of email templates
        "sms-template" : null                               // always present and must be existing to the above list of sms templates
    }
}