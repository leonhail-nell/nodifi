<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Sample PDF</title>	
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/css/styles-pdf.css') }}" />
        
       
    </head>
    <body style="height: 1320px">
        <div class="primary">
            <div class="container">
                {{ print_r($pdfData) }}
            </div>
        </div>
        
        <footer>
            <div class="container">                
                <div class="row">
                    <div class="col-sm-12 col-md-12">

                        <div class="text-center">
                            <p class="disclaimer">
                                The information provided in this document is provided by a third-party service. <br>Nodifi takes no responsibility for the accuracy of the information or for how the information is used.</p>
                        </div>

                    </div>
                </div>
            </div>
        </footer>


    </body>
</html>
