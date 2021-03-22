# Resources
##### JSON API / Resources

## Creating a New Resource

If the model and table don't already exist, you will need to create them before you can create the resource. See the **New Model and Table** section. If they do already exist, you can skip ahead to the **New Resource** section.

## New Model and Table

1. Create a new model and database migration. This can be done with a `artisan make:...` command but you may have to move the model file and adjust namespaces to keep things organised.
   1. You can look at the existing models and migrations for further hints on what these files should contain.
2. Add your model to this file: `nodifidb/app/Models/models.php`

## New Resource

1. Add resource to API Route
2. Add resource to config - `json-api-v1.php`
3. Create files `Schema`, `Adapter`, `Validator`
   1. Just copy over one of the resources and update.
   
