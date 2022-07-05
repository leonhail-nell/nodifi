# Deployments

Current deployments steps are:
1. SSH into the server and `cd ~/dat/nodifidb`
2. Backup the master branch e.g. `git branch master-backup-{YYYY}-{MM}-{DD}`
3. Backup the central database, for now, at least on production you can run: 
```bash
sh ~/dat/nodifidb/db/export-central-database.sh
```
This will create a `mysqldump` at `~/dat/nodifidb/db/prod/{timestamp}/nodifidata_central.sql`.
4. Backup the tenant databases - see "Importing and Exporting Tenant Databases" in [Console Commands](/{{route}}/{{version}}/commands).
5. Pull master branch (assuming you have already merged the update to master branch and pushed to the repo)
6. Run Deploy script - A `deploy.sh` script that has been configured for the specific environment.
7. Update Tenants - Use the `/tenant-admin` UI to migrate and seed tenants. 

>{info}
> **Production Focus**
>
> These steps (particularly the 'backup' steps) are mainly for production. You aren't obligated to do these on your local.
>
> ---
>
> **Future Automation**
>
> In future, we will likely move all 3 steps of the above (along with unit tests and other additional deployment concerns) to all be done via the deploy script. When we do this, we will update the docs here.

## Creation and running of the deploy script

Deploy scripts are specific to the environment, so they are not tracked by git. This means you have to create the file on your environment. Create the file at `~/dat/nodifidb/deploy.sh`

When you want to run the script you can do so by running `sh ~/dat/nodifidb/deploy.sh`

## Configuring the Deploy script

Your deploy script will depend on your environment.

### Local/Development Environments
This is an example of the deploy script for a **local** development environment:
```bash
# Install/update composer dependecies
composer install --no-interaction --prefer-dist

# Migrate central
php artisan migrate --database=central --force 

# Seed central users
php artisan db:seed --database=central --class=CentralUserSeeder --force

# Cache
php artisan config:clear

# Print to console
echo 'Deployment complete'
```
### Production Environments
This is an example of the deploy script for a **production** environment:
```bash

# Install/update composer dependecies
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# Migrate central
php artisan migrate --database=central --force 

# Seed central users
php artisan db:seed --database=central --class=CentralUserSeeder --force

# Cache
php artisan config:cache

# Print to console
echo 'Deployment complete'
```
### Important Differences Between Environments
1. Composer `--no-dev` option. This MUST always be included on production. It tells Composer not to install the `require-dev` dependencies like `phpunit`. This not only optimises the deployment, but it also prevents potentially desctructive or insecure processes that are used for development, from running on production.
2. Composer `--optimize-autoloader` option. As per [composer docs](https://getcomposer.org/doc/articles/autoloader-optimization.md#autoloader-optimization), this is recommended to be used on production, to speed up deployments, but to be left off for local development as it can cause issues around class/file recognition.
3. Artisan `cache` vs `clear`. Use `cache` on production, use `clear` on local/development, for similar reasons as the  `--optimize-autoloader` option on Composer.
