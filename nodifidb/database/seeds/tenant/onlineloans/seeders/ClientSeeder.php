<?php

namespace Database\Seeds\Tenant\Onlineloans\Seeders;

use Database\Seeds\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            // add new clients (string) e.g. 'client29', 'client007'
            'onlineloans-com-au',
	        'jitterbit',
	        'salesforce',
	        'process-pga-shared-com-au',
        ];
    }
}
