{
    "data": {
        "application"    : "8ef87663-3e94-0374-237d-dd06556eb64a",                                     // must be existing app guid
        "email"          : "vianca.aquino+may9testa@nodifi.com.au",                                    // required
        "redirect-url"   : "https://nodifi.1nodificloud.com/nodifi/applications/invite-landing",       // optional
        "first-name"     : "MayNineA",                                                                 // required
        "last-name"      : "PGATest",                                                                  // required
        "mobile-phone"   : "0484371494",                                                               // required if the sms-template is not empty
        "email-template" : "tenant-default",                                                           // always present and must be existing to the above list of email templates
        "sms-template"   : null                                                                        // always present and must be existing to the above list of sms templates
    }
}