# Deployments

- [Digital Pacific](#deploy-digital-pacific)
- [Amazon Web Services (AWS)](#deploy-aws)
    - [Directory structure](#deploy-aws-directory-structure)
    - [Setup](#deploy-aws-setup)
    - [Deploy](#deploy-aws-deploy)
    - [List Releases](#deploy-aws-list-releases)
    - [Rollback](#deploy-aws-rollback)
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
  [--centralDatabase={dat_central}]
```

Deployment to AWS should take place from your local machine only. The application servers are only available via SSH key authentication via the Bastion server. The configuration of this is beyond the scope of this document. Please see [AWS access](/{{route}}/{{version}}/aws_access).

<a name="deploy-aws-directory-structure"></a>
### Directory structure

By deploying releases into discrete folders, and using symlinks to point at a specific release we facilitate zero-downtime deployment _as well as_ the ability to easily rollback in the event of errors by simply updating the symlink for the current release.

This folder structure also enables us to deploy different versions of the same - or different - applications to the same host. On the staging environment, for example, we can deploy `3nodifidata` and `2nodifidata` with different versions and their own persistence, without interfering with each other.

```shell
|-- 2nodifidata -> /home/deploy/releases/2nodifidata/20220612011848/nodifidb/
|-- 3nodifidata -> /home/deploy/releases/3nodifidata/20220621011848/nodifidb/
|-- persistent
|   `-- 3nodifidata
|       |-- .env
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
|   `-- nodifidb
|-- 20220621011822
|   `-- nodifidb
`-- 20220621011848
`-- nodifidb
```

From the above, we can see that `2nodifidata` and `3nodifidata` are pointing at different releases, though they both reside on the same physical host.

<a name="deploy-aws-setup"></a>
### Setup

Setup is used for configuration of new environments or servers, or to handle executing of new tasks to existing environments. This enables a consistent state for our applications, irrespective of where or on how many servers they are deployed.

This story is responsible for ensuring the directory structure exists, SSH and git are configured, that composer is installed, and that our central (and `dummy`) databases are configured. This stage is non-destructive, that is to say if configuration or databases already exist, they will not be overridden.

If not present i.e. on the first run of the `setup` story, Passport keys are generated.

> {info}
> For a group of servers, the Passport keys are configured on the primary server only - that is to say, the first server defined in the environment's `$servers` array. For any other servers in the group, you will need to manually copy across the keys.

In addition, tasks that are supervised under systemd are configured as part of the deployment setup with the `setup workers` task.

Once this occurs, the remaining steps are the same as for `deploy`.

<a name="deploy-aws-deploy"></a>
### Deploy

Once we have a baseline state, we clone the repository, configure our application (symlinking the `.env` file), setup storage by replacing the `storage` directory in our release with a symlink that points to the relevant storage directory within the `persistent` storage folder.

Any migrations against the `central` database _only_ are run automatically at this point.

We then mark the release, joining the generated release ID (`YmdHis`) and the currently git SHA and writing it to `public/release.txt`. The release is then linked to the document root, and optimisation tasks take place, before reloading PHP-FPM.

> {info}
> It is important to note that part of the deploy process is to optimise the application - clearing views, caching routes and config - and remove any files not critical to the production code.
>
> As a result, it is imperative that the `env` helper is not used in application code, as all values will return `null`.
>
> This friction is intentional, in order to minimise the temptation to twinker with configuration values in production.
>
> When making configuration changes to `.env` values, you will need to run a new deploy in order to cache the values into the application.

Lastly, a cleanup of old releases is carried out. This preserves all but the three most recent releases on the server, allowing for simple rollback, allowing for simple rollback.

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
> vendor/bin/envoy run seed-tenant --tenant=4f280310-e92f-47e0-8e5a-bbe018db202 --class=NodifiDatabaseSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Running tenant seeder with class NodifiDatabaseSeeder...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding specified tenants...
[deploy@primary1.stg.nodifi-anchorbuild.com]: There are 1 tenants to be seeded...
[deploy@primary1.stg.nodifi-anchorbuild.com]: Tenant: 4f280310-e92f-47e0-8e5a-bbe018db202
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeds\Tenant\Nodifi\Seeders\OrganisationsTableSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeds\Tenant\Nodifi\Seeders\OrganisationsTableSeeder (0.01 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeds\Tenant\Nodifi\Seeders\ClientSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeds\Tenant\Nodifi\Seeders\ClientSeeder (0.02 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeds\Tenant\Nodifi\Seeders\ThemesTableSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeds\Tenant\Nodifi\Seeders\ThemesTableSeeder (0.07 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeds\Tenant\Nodifi\Seeders\GroupsTableSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeds\Tenant\Nodifi\Seeders\GroupsTableSeeder (0.04 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeding: Database\Seeds\Tenant\Nodifi\Seeders\UsersTableSeeder
[deploy@primary1.stg.nodifi-anchorbuild.com]: Seeded:  Database\Seeds\Tenant\Nodifi\Seeders\UsersTableSeeder (5.58 seconds)
[deploy@primary1.stg.nodifi-anchorbuild.com]: Database seeding completed successfully.
```
<a name="deploy-aws-seed-flex-for-tenants"></a>

### Seeding Flex for tenants

Each tenant will have their own respective `{Tenant}DatabaseSeeder` class, as demonstrated above for the `NodifiDatabaseSeeder`.

These classes call all other seeders required to initialise a new tenant, or update an existing one, provided their respective `{Tenant}DatabaseSeeder` class and linked classes have been configured in the codebase. Read more about that [here](/{{route}}/{{version}}/tenants/database).

The Flex seeders are not included in these `{Tenant}DatabaseSeeder` classes, as they don't change often and they contain intensive processes that can take a while to run. They can be run via envoy as separate seeders:
```bash
envoy run seed-tenant --class=FlexSeeder --tenant=TENANTGUID
envoy run seed-tenant --class=FlowSeeder --tenant=TENANTGUID
```
In the above `TENANTGUID` is your tenant guid.

<a name="deploy-aws-generate-flow-configs-for-tenants"></a>

### Generating flow configs for tenants

There is also 1 additional command that must be run to generate the `config` field json values for the above seeded flow records. ATM, there is no task for this command in the current envoy configuration. So for the time being, it can be run by sshing into any of the servers for the environment and running:
```bash
php74 artisan flow:config --tenants=TENANTGUID --id=FLOWID
```
In the above `TENANTGUID` is your tenant guid, `FLOWID` is the id of the flow record you wish to generate the `config` value for.

You can generate the `config` values for all flows with the following command:
```bash
for i in {1..FLOWCOUNT}; do php74 artisan flow:config --tenants=TENANTGUID --id="$i"; done
```
In the above `TENANTGUID` is your tenant guid, `FLOWCOUNT` is the record count in the tenant's `flx1_flows` table e.g. where

`FLOWCOUNT` = 127

`TENANTGUID` = 11111111-2222-3333-4444-555555555555:

```bash
for i in {1..127}; do php74 artisan flow:config --tenants=11111111-2222-3333-4444-555555555555 --id="$i"; done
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
