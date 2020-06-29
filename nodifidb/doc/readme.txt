SET UP GLOBAL VARIABLES IN POSTMAN

1) Go to Manage Environments (The gear icon on the upper left)
2) Click "Globals" 
3) Add the following:
    variable:       initial value:                                  
    dat_protocol    http                                            
    dat_domain      {tenant.domain e.g. dev.nodifidb.test}          
    dat_path        {tenancy namespace. for now just put api/v1}
4) Save

NOTE: If you want to change any of the variables' value in the future, just change the "current value"