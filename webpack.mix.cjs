let mix = require("laravel-mix");

mix
  .sass("resources/sass/app.scss", "./public/assets/css")
  .sass("resources/sass/pdf/app-pdf.scss", "./public/assets/css")
  .sass("resources/sass/pdf/customer-quote-pdf.scss", "./public/assets/css")
  .sass("resources/sass/pdf/morris-submission-pdf.scss", "./public/assets/css")
  .sass("resources/sass/pdf/bid.scss", "./public/assets/css")
  .sass("resources/sass/documents/pdf.scss", "./public/assets/css");
