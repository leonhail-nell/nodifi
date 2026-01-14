# Deployments

> **DEPRECATED**: This documentation is outdated and refers to Laravel 6.x with stancl/tenancy 2.x.
> The current project uses **Laravel 11** and does **NOT** use stancl/tenancy or tenant databases.
> Please refer to `CLAUDE.md` for current deployment and architecture information.

- [Digital Pacific](#deploy-digital-pacific)
- [Amazon Web Services (AWS)](#deploy-aws)
    - [Directory structure](#deploy-aws-directory-structure)
    - [Setup](#deploy-aws-setup)
    - [Deploy](#deploy-aws-deploy)
      - [Deploying tags](#deploy-aws-deploy-tag)
    - [List Releases](#deploy-aws-list-releases)
    - [Rollback](#deploy-aws-rollback)
    - [Environment](#deploy-aws-environment)
      - [Pull](#deploy-aws-environment-pull)
      - [Push](#deploy-aws-environment-push)
        - [Dry Run](#deploy-aws-environment-dry-run)
    - [Tenants](#deploy-aws-tenants)
      - [Creating Tenants](#deploy-aws-create-tenants)
      - [Listing Tenants](#deploy-aws-list-tenants)
      - [Migrating Tenants](#deploy-aws-migrate-tenants)
      - [Seeding Tenants](#deploy-aws-seed-tenants)
      - [Seeding Flex for Tenants](#deploy-aws-seed-flex-for-tenants)
      - [Generating Flow Configs for Tenants](#deploy-aws-generate-flow-configs-for-tenants)
    - [Supervised workers](#deploy-aws-supervised-workers)
      - [Reload workers](#deploy-aws-reload-workers)
      - [Worker status](#deploy-aws-worker-status)
      - [Worker logs](#deploy-aws-worker-logs)
      - [Removing supervised tasks](#deploy-aws-removing-tasks)


<a name="deploy-digital-pacific"></a>
## Digital Pacific

Current deployments steps are:
1. SSH into the server and `cd ~/dat`
2. Backup the master branch e.g. `git branch master-backup-{YYYY}-{MM}-{DD}`
3. Backup the central database, for now, at least on production you can run:
```bash
sh ~/dat/db/export-central-database.sh
```
This will create a `mysqldump` at `~/dat/db/prod/{timestamp}/nodifidata_central.sql`.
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

Deploy scripts are specific to the environment, so they are not tracked by git. This means you have to create the file on your environment. Create the file at `~/dat/deploy.sh`

When you want to run the script you can do so by running `sh ~/dat/deploy.sh`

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
php artisan db:seed --database=central --class="Database\Seeders\Central\CentralUserSeeder" --force

# Cache
php artisan config:clear

# Print to console
echo 'Deployment complete'
```
### Production Environments
This is an example of the deploy script for a **production** environment:
```bash

# Install/update composer dependecies
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev --no-scripts

# Migrate central
php artisan migrate --database=central --force

# Seed central users
php artisan db:seed --database=central --class="Database\Seeders\CentralUserSeeder" --force

# Cache
php artisan config:cache

# Print to console
echo 'Deployment complete'
```
### Important Differences Between Environments
1. Composer `--no-dev` option. This MUST always be included on production. It tells Composer not to install the `require-dev` dependencies like `phpunit`. This not only optimises the deployment, but it also prevents potentially desctructive or insecure processes that are used for development, from running on production.
2. Composer `--optimize-autoloader` option. As per [composer docs](https://getcomposer.org/doc/articles/autoloader-optimization.md#autoloader-optimization), this is recommended to be used on production, to speed up deployments, but to be left off for local development as it can cause issues around class/file recognition.
3. Composer `--no-scripts` option. This will prevent any issues around cached classes from previous Composer installs breaking the new Composer install.
4. Artisan `cache` vs `clear`. Use `cache` on production, use `clear` on local/development, for similar reasons as the  `--optimize-autoloader` option on Composer.


<a name="deploy-aws"></a>
## Amazon Web Services (AWS)

Deployment to our staging and production environments within AWS are handled by [Laravel Envoy](https://laravel.com/docs/6.x/envoy). Envoy ensures a consistent deployment strategy, without missing steps, and can be triggered manually from local hosts, and ultimately in an auotmated fashion via CI/CD.

There are two primary stories enabled via our configuration: [setup](#deploy-aws-setup) and [deploy](#deploy-aws-deploy).

All tasks that are defined within the `Envoy.blade.php` configuration file should be discrete tasks, responsible for one thing only. Wherever possible, these tasks should be idempotent, ensuring that repeated execution leads to the same end state.

> {info}
> When not specified, deployments will default to `--environment=stg`. Deployment to production is an intentional task.

```shell
vendor/bin/envoy run <task>
  [--environment={local,*stg*,prod}]
  [--branch={master}]
  [--user={deploy}]
  [--repo={git@bitbucket.org:pgadevs/dat.git}]
  [--central-database={dat_central}]
  [--current-env={false}]
  [--php-version={php74}]
  [--php={/usr/bin/<php-version>}]
  [--composer-path={$HOME/bin}]
  [--application={}]
```

Deployment to AWS should take place from your local machine only. The application servers are only available via SSH key authentication via the Bastion server. The configuration of this is beyond the scope of this document. Please see [AWS access](/{{route}}/{{version}}/aws_access).

<a name="deploy-aws-directory-structure"></a>
### Directory structure

By deploying releases into discrete folders, and using symlinks to point at a specific release we facilitate zero-downtime deployment _as well as_ the ability to easily rollback in the event of errors by simply updating the symlink for the current release.

This folder structure also enables us to deploy different versions of the same - or different - applications to the same host. On the staging environment, for example, we can deploy `3nodifidata` and `2nodifidata` with different versions and their own persistence, without interfering with each other.

```shell
|-- 2nodifidata -> /home/deploy/releases/2nodifidata/20220612011848/
|-- 3nodifidata -> /home/deploy/releases/3nodifidata/20220621011848/
|-- persistent
|   `-- 3nodifidata
|       |-- environment
|       |   |-- .env                # The canonical environment file
|       |   `-- .env.20220620011848 # The release-tagged environment file for a previous release
|       `-- storage
|           |-- app
|           |-- framework
|           |   |-- cache
|           |   |   `-- data
|           |   |-- sessions
|           |   `-- views
|           |-- logs
|           |-- oauth-private.key
|           `-- oauth-public.key
`-- releases
`-- 3nodifidata
|-- 20220621011744
|-- 20220621011822
`-- 20220621011848
```

From the above, we can see that `2nodifidata` and `3nodifidata` are pointing at different releases, though they both reside on the same physical host.

<a name="deploy-aws-setup"></a>
### Setup

Setup is used for configuration of new environments or servers, or to handle executing of new tasks to existing environments. This enables a consistent state for our applications, irrespective of where or on how many servers they are deployed.

This story is responsible for ensuring the directory structure exists, SSH and git are configured, that composer is installed, and that our central (and `dummy`) databases are configured. This stage is non-destructive, that is to say if configuration or databases already exist, they will not be overridden.

Tasks are idempotent, meaning that they can be run repeatedly without damaging the working state of a deployed application. This is imperative to be able to modify the environment of a deployed application, or to setup a new server in an environment pool

If not present i.e. on the first run of the `setup` story, Passport keys are generated.

> {info}
> For a group of servers, the Passport keys are configured on the primary server only - that is to say, the first server defined in the environment's `$servers` array. For any other servers in the group, you will need to manually copy across the keys.

In addition, tasks that are supervised under systemd are configured as part of the deployment setup with the `setup workers` task.

Once this occurs, the remaining steps are the same as for `deploy`.

<a name="deploy-aws-deploy"></a>
### Deploy

Once we have a baseline state, we clone the repository, configure our application (symlinking the `.env` file from environment persistence), setup storage by replacing the `storage` directory in our release with a symlink that points to the relevant storage directory within the `persistent` storage folder.

Any migrations against the `central` database _only_ are run automatically at this point.

We then mark the release, joining the generated release ID (`YmdHis`) and the currently git SHA, along with the deployed branch and writing it to `public/release.txt`.

A new git tag is created, which allows for rolling back to a particular release - within the current seven (7) day retention window - and tracks the branch that was deployed, the servers it was deployed to, and the user that made the deployment.

```shell
> git tag -l
20220708031511
20220708032016
20220708034545
20220708040400
20220708040546
20220708040628

> git show 20220708040628
tag 20220708040628
Tagger: Michael Dyrynda <michael@dyrynda.com.au>
Date:   Fri Jul 8 13:36:56 2022 +0930

Release of branch master deployed to deploy@primary1.stg.nodifi-anchorbuild.com, deploy@admin1.stg.nodifi-anchorbuild.com by pgambpro03

commit 0ef5b2d9a768350c3422117416e6aba7c1ac5f4c (tag: 20220708040628, origin/master, master)
Merge: aac1fb751 6ca9a8c89
Author: Michael Dyrynda <michael.dyrynda@nodifi.com.au>
Date:   Fri Jul 8 02:16:57 2022 +0000

    Add environment management to Envoy config
```

> {info}
> The newly created tag is pushed _immediately_ after it is created.

The release is then linked to the document root, and optimisation tasks take place, before reloading PHP-FPM.
<br>

```shell
20220708040628.0ef5b2d9a768350c3422117416e6aba7c1ac5f4c (master)
--------------|----------------------------------------|--------
    Release   |             Commit SHA                 | Branch
```

> {info}
> It is important to note that part of the deploy process is to optimise the application - clearing views, caching routes and config - and remove any files not critical to the production code.
>
> As a result, it is imperative that the `env` helper is not used in application code, as all values will return `null`.
>
> This friction is intentional, in order to minimise the temptation to twinker with configuration values in production.
>
> When making configuration changes to `.env` values, you will need to run a new deploy in order to cache the values into the application.

Next, a cleanup of old releases is carried out. This preserves all but the three most recent releases on the server, allowing for simple rollback.

Lastly, a cleanup of `.env.<release>` files _older than seven (7) days_ is carried out.
<br><br>

<a name="deploy-aws-deploy-tag"></a>
#### Deploying tags

Within the retention window - seven (7) days - it is possible to deploy older tagged releases, even if they have been previously cleaned up.

This is achieved using the `--tag=<tag>` argument of the `deploy` task.

```shell
vendor/bin/envoy run deploy --tag=20220621011848
```

This will ensure that the relevant `<persistence>/environment/.env.20220621011848` configuration file exists and proceed with the deploy.

> {info}
> When deploying a tag that is outside the retention period, the canonical environment file will be used.

Note that you may use `--tag` or `--branch`, with the latter taking precedence, for example:
<br>

```shell
# Will deploy the default branch (master)
envoy run deploy

# Will deploy the application tagged at 20220621011848, as long as the corresponding .env.20220621011848 file exists
envoy run deploy --tag=20220621011848

# Will deploy the chore/envoy-tag-support branch
envoy run deploy --branch=chore/envoy-tag-support

# Will deploy the chore/envoy-tag-support branch at its HEAD
envoy run deploy --branch=chore/envoy-tag-support --tag=20220621011848
```
<br>

For a tagged release within the retention window, deployment steps will be skipped as necessary to rollback the release.

Deploying tags is also extremely useful to target specific releases that were deployed on staging for production at a later date, ensuring that we have version parity between environments, without unexpected surprises.

> {info}
> When deploying a tag to a new environment, the canonical environment file will be used, given that the `.env.<releaseName>` file will not exist.

<a name="deploy-aws-list-releases"></a>
### Listing releases

To aid in the ability to rapidly rollback when necessary, there is a `list-releases` task. For any given `--environment`, this will show any releases as well as the current one.

```shell
> vendor/bin/envoy run list-releases --environment=prod
[deploy@primary1.prod.nodifi-anchorbuild.com]: Looking for prod releases...
[deploy@primary1.prod.nodifi-anchorbuild.com]: There are no releases on the prod environment

> vendor/bin/envoy run list-releases --environment=stg
[deploy@primary1.stg.nodifi-anchorbuild.com]: Looking for stg releases...
[deploy@primary1.stg.nodifi-anchorbuild.com]: =====================================
[deploy@primary1.stg.nodifi-anchorbuild.com]: The current release is 20220623055436
[deploy@primary1.stg.nodifi-anchorbuild.com]: =====================================
[deploy@primary1.stg.nodifi-anchorbuild.com]: 20220623055250 (20220623055250.add-envoy-deploy-c210d130bb313aa357b78af9057fe4b070b46c5c)
[deploy@primary1.stg.nodifi-anchorbuild.com]: 20220623055337 (20220623055337.add-envoy-deploy-c210d130bb313aa357b78af9057fe4b070b46c5c)
[deploy@primary1.stg.nodifi-anchorbuild.com]: 20220623055436 (20220623055436.add-envoy-deploy-c210d130bb313aa357b78af9057fe4b070b46c5c) *
```

<a name="deploy-aws-rollback"></a>
### Rollback

Should you need to rollback a release, the `rollback` story will handle swapping the active symlink and reloading PHP-FPM.

Once the release has been identified, you may initiate a rollback by passing the `--release=<release>` argument to Envoy.

> {info}
> Note that rollback will only update the release currently linked to the document root. This means that caution should be used when rolling back releases where code changes depend on changes in the database.

```shell
> vendor/bin/envoy run rollback --release=20220623055337
[deploy@primary1.stg.nodifi-anchorbuild.com]: Rolling back to previous release...
[deploy@admin1.stg.nodifi-anchorbuild.com]: Rolling back to previous release...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Blessing release...
[deploy@admin1.stg.nodifi-anchorbuild.com]: Blessing release...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Compiled views cleared!
[deploy@admin1.stg.nodifi-anchorbuild.com]: Compiled views cleared!
```

The `rollback` story does not restrict the direction you roll, so you may roll forward if necessary.

<a name="deploy-aws-environment"></a>
## Environment

As we deploy to AWS across multiple environments, and multiple servers per environment, managing environment files across them manually is a laborious task.

The following commands simplify the process of managing environment files in a safe, and consistent manner across all servers for each environment.

<a name="deploy-aws-environment-pull"></a>
## `env-pull`

This task is responsible for fetching the current _canonical_ `.env` file from the **primary** server in an environment pool.

The task will fetch the environment file using `scp` and store it on your local machine suffixed with the `environment` name.

```shell
# Fetches the canonical environment file from the default environment (staging) and saves it as `.env.stg`
vendor/bin/envoy run env-pull

# Fetches the canonical environment file from the prod environment and saves it as `.env.prod`
vendor/bin/envoy run env-pull --environment=prod
```

This will fetch the `.env` file from `<persistence>/.env` and save it locally as `.env.prod`.

It is also possible to fetch the environment file of the currently deployed release using the `--current-env` switch.

```shell
vendor/bin/envoy run env-pull --environment=prod --current-env
```

This will fetch the `.env` file from `<doc_root>/.env` and save it locally as `.env.prod`.

<a name="deploy-aws-environment-push"></a>
## `env-push`

This task allows you to push a local environment file to each server in an environment's pool as the _canonical_ `.env` file, which is stored in `<persistence>/.env`.

```shell
# Pushes `.env.stg` to each server in the stg server pool as `<persistence>/.env`
vendor/bin/envoy run env-push

# Pushes `.env.prod` to each server in the prod server pool as `<persistence>/.env`
vendor/bin/envoy run env-push --environment=prod
```

Whenever an environment file is pushed, a unified diff will be displayed of the file that was pushed and the existing canonical `.env` file.

> {info}
> **Note**: Pushing the environment file does **not** update the configuration of the current release. A subsequent <a href="#deploy-aws-deploy">deployment</a> must be completed for this to occur.

The combination of diff output and not overriding the current release's running config serves to mitigate against inadvertently breaking an en environment.

> {danger}
> After pushing an `.env.<environment>` file to the relevant environment, you will be warned to remove the local copy from your machine.

<a name="deploy-aws-environment-dry-run"></a>
### Dry run

It is also possible to pass the `--dry-run` switch to the `env-push` task, which will copy your local `.env.<environment>` file to the relevant environment and run a diff _without_ overriding the canonical reference.

Used in combination with the `--current-env` switch, you can quickly and easily compare differences between your local copy and the running and canonical environment configurations.

```shell
# Compare your local `.env.stg` file with the canonical version
> vendor/bin/envoy run env-push --dry-run
[127.0.0.1]: Pushing environment to stg servers...
[127.0.0.1]: Pushing environment to deploy@primary1.stg.nodifi-anchorbuild.com...
[127.0.0.1]: Pushing environment to deploy@admin1.stg.nodifi-anchorbuild.com...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Comparing with canonical environment in /home/deploy/persistent/3nodifidata/environment/.env...
[deploy@primary1.stg.nodifi-anchorbuild.com]: --- /home/deploy/persistent/3nodifidata/environment/.env  2022-07-08 11:51:37.953880186 +1000
[deploy@primary1.stg.nodifi-anchorbuild.com]: +++ /home/deploy/persistent/3nodifidata/environment/.env.pushed   2022-07-08 16:23:53.876412036 +1000
[deploy@primary1.stg.nodifi-anchorbuild.com]: @@ -3,9 +3,9 @@
[deploy@primary1.stg.nodifi-anchorbuild.com]: -APP_URL=https://3nodifidata.com/
[deploy@primary1.stg.nodifi-anchorbuild.com]: +APP_URL=https://not.3nodifidata.com/
[deploy@primary1.stg.nodifi-anchorbuild.com]: -APP_NODIFI_CLOUD_DOMAIN=3nodificloud.com
[deploy@primary1.stg.nodifi-anchorbuild.com]: +APP_NODIFI_CLOUD_DOMAIN=not.3nodificloud.com
[deploy@admin1.stg.nodifi-anchorbuild.com]: Comparing with canonical environment in /home/deploy/persistent/3nodifidata/environment/.env...
[deploy@admin1.stg.nodifi-anchorbuild.com]: --- /home/deploy/persistent/3nodifidata/environment/.env    2022-07-08 11:51:38.683968222 +1000
[deploy@admin1.stg.nodifi-anchorbuild.com]: +++ /home/deploy/persistent/3nodifidata/environment/.env.pushed     2022-07-08 16:23:54.600654401 +1000
[deploy@admin1.stg.nodifi-anchorbuild.com]: @@ -3,9 +3,9 @@
[deploy@admin1.stg.nodifi-anchorbuild.com]: -APP_URL=https://3nodifidata.com/
[deploy@admin1.stg.nodifi-anchorbuild.com]: +APP_URL=https://not.3nodifidata.com/
[deploy@admin1.stg.nodifi-anchorbuild.com]: -APP_NODIFI_CLOUD_DOMAIN=3nodificloud.com
[deploy@admin1.stg.nodifi-anchorbuild.com]: +APP_NODIFI_CLOUD_DOMAIN=not.3nodificloud.com
[127.0.0.1]: Done

# Compare your local `.env.stg` file with the current version
> vendor/bin/envoy run env-push --dry-run --current-env
[127.0.0.1]: Pushing environment to stg servers...
[127.0.0.1]: Pushing environment to deploy@primary1.stg.nodifi-anchorbuild.com...
[127.0.0.1]: Pushing environment to deploy@admin1.stg.nodifi-anchorbuild.com...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Comparing with current environment in /home/deploy/3nodifidata/.env...
[deploy@primary1.stg.nodifi-anchorbuild.com]: --- /home/deploy/3nodifidata/.env 2022-07-08 14:06:54.016339806 +1000
[deploy@primary1.stg.nodifi-anchorbuild.com]: +++ /home/deploy/persistent/3nodifidata/environment/.env.pushed   2022-07-08 16:25:16.492036717 +1000
[deploy@primary1.stg.nodifi-anchorbuild.com]: @@ -3,9 +3,9 @@
[deploy@primary1.stg.nodifi-anchorbuild.com]: -APP_URL=https://3nodifidata.com/
[deploy@primary1.stg.nodifi-anchorbuild.com]: +APP_URL=https://not.3nodifidata.com/
[deploy@primary1.stg.nodifi-anchorbuild.com]: -APP_NODIFI_CLOUD_DOMAIN=3nodificloud.com
[deploy@primary1.stg.nodifi-anchorbuild.com]: +APP_NODIFI_CLOUD_DOMAIN=not.3nodificloud.com
[deploy@admin1.stg.nodifi-anchorbuild.com]: Comparing with current environment in /home/deploy/3nodifidata/.env...
[deploy@admin1.stg.nodifi-anchorbuild.com]: --- /home/deploy/3nodifidata/.env   2022-07-08 14:06:54.011785825 +1000
[deploy@admin1.stg.nodifi-anchorbuild.com]: +++ /home/deploy/persistent/3nodifidata/environment/.env.pushed     2022-07-08 16:25:17.239131661 +1000
[deploy@admin1.stg.nodifi-anchorbuild.com]: @@ -3,9 +3,9 @@
[deploy@admin1.stg.nodifi-anchorbuild.com]: -APP_URL=https://3nodifidata.com/
[deploy@admin1.stg.nodifi-anchorbuild.com]: +APP_URL=https://not.3nodifidata.com/
[deploy@admin1.stg.nodifi-anchorbuild.com]: -APP_NODIFI_CLOUD_DOMAIN=3nodificloud.com
[deploy@admin1.stg.nodifi-anchorbuild.com]: +APP_NODIFI_CLOUD_DOMAIN=not.3nodificloud.com
[127.0.0.1]: Done
```

<a name="deploy-aws-tenants"></a>
## Tenants

<a name="deploy-aws-create-tenants"></a>
### Creating tenants

Creating tenants can be created via Envoy task, which will pass through to Artisan on the `primary` server (seeing as creating the same tenant on multiple hosts serves no purpose).

```shell
> vendor/bin/envoy run create-tenant --host=anchor.3nodifidata.com
[deploy@primary1.stg.nodifi-anchorbuild.com]: 4f280310-e92f-47e0-8e5a-bbe018db202d
```

<a name="deploy-aws-list-tenants"></a>
### Listing tenants

You may list all the configured tenants for the given environment using the `list-tenants` task.

```shell
> envoy run list-tenants
[deploy@primary1.stg.nodifi-anchorbuild.com]: Listing all tenants.
[deploy@primary1.stg.nodifi-anchorbuild.com]: [Tenant] id: 4f280310-e92f-47e0-8e5a-bbe018db202d @ nodifi.3nodifidata.com
```

<a name="deploy-aws-migrate-tenants"></a>
### Migrating tenants

You may migrate one or more tenants for the given environment using the `migrate-tenant` task.

You _must_ pass the `--tenant` option.

You may migrate:
* one tenant, by passing an individual GUID
* multiple tenants, by passing a comma-separated list of GUIDs
* all tenants, by passing `--tenant=all`

```shell
> vendor/bin/envoy run migrate-tenant --tenant=4f280310-e92f-47e0-8e5a-bbe018db202d
[deploy@primary1.stg.nodifi-anchorbuild.com]: Migrating specified tenants...
[deploy@primary1.stg.nodifi-anchorbuild.com]: There are 1 tenants to be migrated...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Tenant: 4f280310-e92f-47e0-8e5a-bbe018db202d
[deploy@primary1.stg.nodifi-anchorbuild.com]: Nothing to migrate.
```

<a name="deploy-aws-seed-tenants"></a>
### Seeding tenants

You may seed one or more tenants for the given environment using the `seed-tenant` task.

You _must_ pass both `--tenant` and `--class` options.

You may seed:
* one tenant, by passing an individual GUID
* multiple tenants, by passing a comma-separated list of GUIDs
* all tenants, by passing `--tenant=all`

```shell
> vendor/bin/envoy run seed-tenant --tenant=4f280310-e92f-47e0-8e5a-bbe018db202 --class="Database\Seeders\Tenant\Nodifi\NodifiDatabaseSeeder"
[deploy@primary1.stg.nodifi-anchorbuild.com]: Running tenant seeder with class NodifiDatabaseSeeder...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding specified tenants...
[deploy@primary1.stg.nodifi-anchorbuild.com]: There are 1 tenants to be seeded...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Tenant: 4f280310-e92f-47e0-8e5a-bbe018db202
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeders\Tenant\Nodifi\OrganisationsTableSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeders\Tenant\Nodifi\OrganisationsTableSeeder (0.01 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeders\Tenant\Nodifi\ClientSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeders\Tenant\Nodifi\ClientSeeder (0.02 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeders\Tenant\Nodifi\ThemesTableSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeders\Tenant\Nodifi\ThemesTableSeeder (0.07 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeders\Tenant\Nodifi\GroupsTableSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeders\Tenant\Nodifi\GroupsTableSeeder (0.04 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeders\Tenant\Nodifi\UsersTableSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeders\Tenant\Nodifi\UsersTableSeeder (5.58 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Database seeding completed successfully.
```
<a name="deploy-aws-seed-flex-for-tenants"></a>
### Seeding Flex for tenants

Each tenant will have their own respective `{Tenant}DatabaseSeeder` class, as demonstrated above for the `NodifiDatabaseSeeder`.

These classes call all other seeders required to initialise a new tenant, or update an existing one, provided their respective `{Tenant}DatabaseSeeder` class and linked classes have been configured in the codebase. Read more about that [here](/{{route}}/{{version}}/tenants/database).

The Flex seeders are not included in these `{Tenant}DatabaseSeeder` classes, as they don't change often and they contain intensive processes that can take a while to run. They can be run via envoy as separate seeders:
```bash
envoy run seed-tenant --class="Database\Seeders\Flex\V1\FlexSeeder" --tenant=TENANTGUID
envoy run seed-tenant --class="Database\Seeders\Flex\V1\Flows\FlowSeeder" --tenant=TENANTGUID
```
In the above `TENANTGUID` is your tenant guid.

<a name="deploy-aws-generate-flow-configs-for-tenants"></a>
### Generating flow configs for tenants

In order to generate the `config` field json values for the above seeded flow records, you may use the `flow-config` task.

This task requires two parameters, `--tenant=<guid>` and _one_ of either `--flow=<flow_id>` or `--count<flow_count>`.

When passed a flow using the `--flow` argument, configuration will be generated for that specific flow.

When passed a count using the `--count` argument, configurations between ID 1 and `--count` will be generated. For example, the below will generate configurations for ID 1 through 10.

```bash
> vendor/bin/envoy run flow-config --tenant=4f280310-e92f-47e0-8e5a-bbe018db202d --count=10
```

<a name="deploy-aws-queued-jobs"></a>
## Queued Jobs

Queued jobs are run by [Laravel's queue workers](https://laravel.com/docs/6.x/queues). The following Envoy tasks allow us to interact with them.

### Retrying failed jobs

Failed jobs can be listed:

```bash
vendor/bin/envoy run jobs-list-failed
```

Once the job you wish to retry has been identified you may rerun it:

```bash
vendor/bin/envoy run jobs-retry-failed --jobId=1
```

To retry all jobs you may pass `all` as the `jobId`:

```bash
vendor/bin/envoy run jobs-retry-failed --jobId=all
```

<a name="deploy-aws-supervised-workers"></a>
## Supervised workers

Supervised workers, which are managed by [`systemd`](https://en.wikipedia.org/wiki/Systemd) are configured during the setup of a new host.

Should the configuration of workers need to be changed, this may be done by running the `'setup workers'` task. This task will check for the existence of a worker configuration and reload it if need be, or setup and enable the new worker if it doesn't exist.

That is to say, by modifying the configuration of tasks defined within Envoy's `$supervised` array, we can modify the number of running processes, change the running command, etc.

> {info}
> Note that **removal** of supervised tasks must currently be completed manually.

<a name="deploy-aws-reload-workers"></a>
### Reload workers

Though typically part of the [`deploy`](#deploy-aws-deploy) story, you may trigger the reload of all configured workers with the `reload-workers` task.

This task _should_ be carried out any time code accessed by the workers changes. Do note, however, that the current configuration of these workers means they will automatically stop after a period of time when their queue is empty.

```shell
> vendor/bin/envoy run reload-workers
[deploy@primary1.stg.nodifi-anchorbuild.com]: Reloading supervised workers...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Reloading 3nodifidata-worker-1.service...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Reloading 3nodifidata-worker-2.service...
[deploy@admin1.stg.nodifi-anchorbuild.com]: Reloading supervised workers...
[deploy@admin1.stg.nodifi-anchorbuild.com]: Reloading 3nodifidata-worker-1.service...
[deploy@admin1.stg.nodifi-anchorbuild.com]: Reloading 3nodifidata-worker-2.service...
```

<a name="deploy-aws-worker-status"></a>
### Worker status

You may check the running worker status with the `worker-status` task.

```shell
> vendor/bin/run worker-status
[deploy@primary1.stg.nodifi-anchorbuild.com]: Checking status of supervised workers...
[deploy@primary1.stg.nodifi-anchorbuild.com]: ========================================================================================================================
[deploy@primary1.stg.nodifi-anchorbuild.com]: ● 3nodifidata-worker-1.service - Run the default queue worker for 3nodifidata
[deploy@primary1.stg.nodifi-anchorbuild.com]: Loaded: loaded (/home/deploy/.config/systemd/user/3nodifidata-worker-1.service; enabled; vendor preset: enabled)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Active: active (running) since Wed 2022-06-29 14:07:23 AEST; 10s ago
[deploy@primary1.stg.nodifi-anchorbuild.com]: Main PID: 24819 (php74)
[deploy@primary1.stg.nodifi-anchorbuild.com]: CGroup: /user.slice/user-1000.slice/user@1000.service/3nodifidata-worker-1.service
[deploy@primary1.stg.nodifi-anchorbuild.com]: └─24819 /usr/bin/php74 artisan queue:work database --sleep=10 --tries=3 --stop-when-empty
[deploy@primary1.stg.nodifi-anchorbuild.com]: Jun 29 14:07:23 primary1.stg.nodifi-anchorbuild.com systemd[25947]: Started Run the default queue worker for 3nodifidata.
<snip>
```

<a name="deploy-aws-worker-logs"></a>
### Worker logs

You may inspect the running workers' log files with the `worker-logs` task.

```shell
> vendor/bin/envoy run worker-logs
[deploy@primary1.stg.nodifi-anchorbuild.com]: Checking logs for supervised workers...
[deploy@primary1.stg.nodifi-anchorbuild.com]: ========================================================================================================================
[deploy@primary1.stg.nodifi-anchorbuild.com]: Fetching logs for 3nodifidata-worker-1.service...
[deploy@primary1.stg.nodifi-anchorbuild.com]: ========================================================================================================================
[deploy@primary1.stg.nodifi-anchorbuild.com]: -- No entries --
[deploy@primary1.stg.nodifi-anchorbuild.com]: ========================================================================================================================
[deploy@primary1.stg.nodifi-anchorbuild.com]: Fetching logs for 3nodifidata-worker-2.service...
[deploy@primary1.stg.nodifi-anchorbuild.com]: ========================================================================================================================
[deploy@primary1.stg.nodifi-anchorbuild.com]: -- No entries --
[deploy@admin1.stg.nodifi-anchorbuild.com]: Checking logs for supervised workers...
[deploy@admin1.stg.nodifi-anchorbuild.com]: ========================================================================================================================
[deploy@admin1.stg.nodifi-anchorbuild.com]: Fetching logs for 3nodifidata-worker-1.service...
[deploy@admin1.stg.nodifi-anchorbuild.com]: ========================================================================================================================
[deploy@admin1.stg.nodifi-anchorbuild.com]: -- No entries --
[deploy@admin1.stg.nodifi-anchorbuild.com]: ========================================================================================================================
[deploy@admin1.stg.nodifi-anchorbuild.com]: Fetching logs for 3nodifidata-worker-2.service...
[deploy@admin1.stg.nodifi-anchorbuild.com]: ========================================================================================================================
[deploy@admin1.stg.nodifi-anchorbuild.com]: -- No entries --
```

<a name="deploy-aws-removing-tasks"></a>
### Removing supervised tasks

This task must be completed manually on the remote server(s) in question.

```shell
systemctl --user stop <worker>.service
systemctl --user disable <worker>.service
rm -rf ~/.config/systemd/user/<worker>.service
systemctl --user daemon-reload
```

This will stop the running worker, remove it's configuration from systemd, prevent the configuration from being re-enabled, and lastly reload the user's systemd configuration.
