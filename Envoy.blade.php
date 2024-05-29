@setup
# The following may be passed via the envoy command i.e. vendor/bin/envoy --branch= --user= --env=
$branch ??= $tag ?: 'master';
$user ??= 'deploy';
$repo ??= 'git@github.com:positivegroup/nodifi-data.git';
$dummyDatabase ??= 'dummy';
$centralDatabase ??= 'central';
$environment ??= 'stg';
$currentEnv ??= false;

# GitHub API configuration.
$ghToken ??= '';
$ghApiUrl = 'https://api.github.com/repos/positivegroup/nodifi-data';

if (! in_array($environment, $validEnvironments = ['stg', 'prod', 'local'])) {
  die('Invalid environment. Choose one of `'.implode('`, `', $validEnvironments));
}

$PHP_VERSION = $phpVersion ?: 'php82';
$PHP = $php ?: "/usr/bin/{$PHP_VERSION}";
$composerPath ??= '$HOME/bin';

switch (true) {
  case $environment === 'local';
    if (! isset($baseDir)) {
      die('You must define --baseDir= for local deployment');
    }
    $application ??= 'nd';
    break;

  case $environment === 'stg':
    $baseDir = '/home/deploy';
    $application ??= '3nodifidata';
    $servers = [
      'primary1.stg.nodifi-anchorbuild.com',
      'admin1.stg.nodifi-anchorbuild.com',
    ];
    break;

  case $environment === 'prod':
    $baseDir = '/home/deploy';
    $application ??= 'nodifidata';
    $servers = [
      'primary1.prod.nodifi-anchorbuild.com',
      'primary2.prod.nodifi-anchorbuild.com',
      'admin1.prod.nodifi-anchorbuild.com',
    ];
    break;
}

$docRoot ??= "{$baseDir}/{$application}";

# Override remote server definition for local deployment
$servers = $environment === 'local'
  ? ['127.0.0.1']
  : array_map(fn ($server) => "{$user}@{$server}", $servers ?? []);

# By default, the workers and servers are the same group, but allow separation
$workers ??= array_filter($servers, fn ($server) => str_contains($server, 'admin') === false);

# For actions, such as migrations, that should always be run from one server
$primaryServer = $servers[0];

# Release configuration
$releasesDir = "{$baseDir}/releases/{$application}";
$releaseName = $tag ?: date('YmdHis');
$releaseDir = "{$releasesDir}/{$releaseName}";
$persistence = "{$baseDir}/persistent/{$application}";

# Environment configuration
$environmentDir = "{$persistence}/environment";
$canonicalEnvPath = "{$environmentDir}/.env";
$currentEnvPath = "{$docRoot}/.env";
$environmentPath = "{$persistence}/environment/.env.{$releaseName}";

# Commands that should be supervised by systemd
$supervised = [
  "{$application}-worker" => [
    'description' => "Run the default queue worker for {$application}",
    'processes' => 2,
    'command' => "{$PHP} artisan queue:work database --sleep=10 --tries=3 --stop-when-empty"
  ],
];

function logMessage($message) {
  return "echo '\033[32m" .$message. "\033[0m';\n";
}
@endsetup

@servers(['local' => '127.0.0.1', 'remote' => $servers, 'primary' => [$primaryServer], 'workers' => $workers])

@story('setup')
  ensure directories exist
  ensure ssh configured
  ensure git configured
  ensure composer exists
  ensure central database exists
  clone repo
  setup storage
  run composer
  configure app
  migrate central database
  passport keys
  mark release
  tag release
  bless release
  clean up
  link release
  setup workers
  datadog env
  restart fpm
  clean old releases
  clean old environment files
  display summary
@endstory

@story('deploy')
  ensure environment config exists
  clone repo
  run composer
  configure app
  migrate central database
  mark release
  tag release
  bless release
  clean up
  link release
  datadog env
  restart fpm
  reload workers
  clean old releases
  clean old environment files
  display summary
@endstory

@story('deploy-release')
    ensure environment config exists
    download release
    configure app
    migrate central database
    mark release
    bless release
    clean up
    link release
    datadog env
    restart fpm
    reload workers
    clean old releases
    clean old environment files
    display summary
@endstory

@story('rollback')
  prepare rollback
  reload fpm
  reload workers
@endstory

@story('reload-workers')
  reload workers
@endstory

@story('env-push')
  push environment
  diff environment
  sync environment
  show environment warning
@endstory

@task('ensure directories exist', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Ensuring persistent data structure exists...') }}

  [ -d {{ $releasesDir }} ] || mkdir -pv {{ $releasesDir }}
  [ -d {{ $persistence }} ] || mkdir -pv {{ $persistence }}
  [ -d {{ $environmentDir }} ] || mkdir -pv {{ $environmentDir }}

  if [[ ! -f {{ $canonicalEnvPath }} ]]; then
    echo ".env file does not exist at {{ $canonicalEnvPath }}. Please remedy."
    exit 1
  fi

  if [[ ! -f {{ $persistence }}/box_private_key.pem ]]; then
    echo "box_private_key.pem file does not exist in {{ $persistence }}. Please remedy."
    exit 1
  fi
@endtask

@task('ensure ssh configured', ['on' => 'remote', 'parallel' => true])
  {{ logMessage("Ensuring ssh is configured...") }}

  ip=`dig -t a +short bitbucket.org`

  # Only keyscan bitbucket.org if known_hosts doesn't exist or it's missing
  if ! grep -q bitbucket.org $HOME/.ssh/known_hosts 2&> /dev/null; then
    ssh-keyscan -t rsa bitbucket.org >> $HOME/.ssh/known_hosts
  fi

  # Only keyscan bitbucket.org's IP address if it's missing
  if ! grep -q "$ip" $HOME/.ssh/known_hosts 2&> /dev/null; then
    ssh-keyscan -t rsa "$ip" >> $HOME/.ssh/known_hosts
  fi

  # Only add bitbucket.org SSH config if the ssh config doesn't exist or it's missing
  if ! grep -q "Host bitbucket.org" $HOME/.ssh/config 2&> /dev/null; then
    echo "Host bitbucket.org" >> $HOME/.ssh/config
    echo "    IdentityFile ~/.ssh/deploy" >> $HOME/.ssh/config
    echo "    IdentitiesOnly yes" >> $HOME/.ssh/config
  fi
@endtask

@task('ensure git configured', ['on' => 'remote', 'parallel' => true])
  {{ logMessage("Ensuring {$repo} is accessible...") }}

  accessible=$(git ls-remote {{ $repo }} {{ $branch }} 2> /tmp/accessible-repo | cut -f 1)
  output=$(cat /tmp/accessible-repo)

  rm -rf /tmp/accessible-repo

  if [ -n "$output" ]; then
    echo 'Unable to access {{ $repo }}. Check ssh configuration.'
    exit 1
  fi
@endtask

@task('ensure composer exists', ['on' => 'remote', 'parallel' => true])
  {{ logMessage("Ensuring composer exists...") }}

  if [[ ! -f "{{ $composerPath }}/composer" ]]; then
    {{ logMessage("Installing composer...") }}

    mkdir -p {{ $composerPath }}

    {{ $PHP }} -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    {{ $PHP }} -r "if (hash_file('sha384', 'composer-setup.php') === '55ce33d7678c5a611085589f1f3ddf8b3c52d662cd01d4ba75c0ee0459970c2200a51f492d557530c71c15d8dba01eae') { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); } echo PHP_EOL;"
    {{ $PHP }} composer-setup.php --install-dir={{ $composerPath }} --filename=composer
    {{ $PHP }} -r "unlink('composer-setup.php');"
  fi
@endtask

@task('ensure central database exists', ['on' => 'primary'])
  {{ logMessage("Ensuring {$centralDatabase} and {$dummyDatabase} databases exist...") }}

  # If the mysql binary is in $PATH, use it, otherwise enable it via scl
  if command -v mysql &> /dev/null; then
    mysql=(mysql)
  else
    mysql=(scl enable rh-mysql57 -- mysql)
  fi

  "${mysql[@]}" -e "create database if not exists {{ $dummyDatabase }}; create database if not exists {{ $centralDatabase }};"
@endtask

@task('clone repo', ['on' => 'remote', 'parallel' => true])
  {{ logMessage("Cloning branch {$branch} from {$repo}...") }}

  # When deploying a tag, the release dir may already exist, so we can skip the clone
  if [[ -d {{ $releaseDir }} ]]; then
    echo "Release directory already exists. Skipping."
    exit 0
  fi

  git clone --depth 1 --single-branch --branch {{ $branch }} {{ $repo }} {{ $releaseDir }}

  cd {{ $releaseDir }}

  git config core.sparsecheckout true
  echo "*" > .git/info/sparse-checkout
  echo "!storage" >> .git/info/sparse-checkout
  git read-tree -mu HEAD
@endtask

@task('download release', ['on' => 'remote', 'parallel' => true])
    {{ logMessage("Downloading release {$branch} from {$ghApiUrl}...") }}

    if [[ -d {{ $releaseDir }} ]]; then
      echo "Release directory already exists. Skipping."
      exit 0
    fi

    if [[ -z "{{ $tag }}" ]]; then
      echo 'Cannot download release. You must pass --tag=<tag>'
      exit 1
    fi

    if [[ -z "{{ $ghToken }}" ]]; then
      echo 'Cannot download release. You must pass a GitHub API auth token using --ghToken=<token>'
      exit 1
    fi

    if [[ -f release.tar.gz ]]; then
        echo 'The release asset from a previous release has not been removed. This could mean something is wrong with the script cleanup process.'
        exit 1
    fi

    # Download release asset.
    ASSET_URI=$(curl -s {{ $ghApiUrl }}/releases/tags/{{ $tag }} --header "Authorization: token {{ $ghToken }}" | grep "releases/assets" | sed -E 's/.*"([^"]+)".*/\1/')
    curl -s $ASSET_URI --header "Authorization: token {{ $ghToken }}" --header "Accept: application/octet-stream" -o release.tar.gz -L

    if [[ ! -f release.tar.gz ]]; then
        echo 'Failed to download release!'
        exit 1
    fi

    # Extract to $releaseDir.
    mkdir {{ $releaseDir }}
    tar -xf release.tar.gz -C {{ $releaseDir }} --strip-components 1

    # Delete release asset.
    rm release.tar.gz
@endtask

@task('setup storage', ['on' => 'remote', 'parallel' => true])
  cd {{ $persistence }}

  if [[ ! -d storage ]]; then
    {{ logMessage("Creating persistent storage structure in {$persistence}...") }}

    cp -R {{ $releaseDir }}/storage .

    # We won't need the testing directory in production
    rm -rf storage/framework/testing
  fi
@endtask

@task('run composer', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Installing project dependencies...') }}

  cd {{ $releaseDir }}

  if [[ -d vendor ]]; then
    echo "Composer dependencies already exist. Skipping."
    exit 0
  fi

  {{ $PHP }} {{ $composerPath }}/composer install --no-interaction --no-scripts --no-progress --no-dev --prefer-dist -q -o
@endtask

@task('configure app', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Configuring application...') }}

  if [[ -d $environmentPath ]]; then
    echo "Application already configured. Skipping."
    exit 0
  fi

  # Copy the canonical .env file from persistence to the release-tagged copy.
  # This allows us to deploy any past release, with the environment as it
  # was at the time of the release, within the given retention window.
  cp {{ $canonicalEnvPath }} {{ $environmentPath }}

  cd {{ $releaseDir }}

  ln -sfn {{ $environmentPath }} .env
  ln -sfn {{ $persistence }}/box_private_key.pem box_private_key.pem

  # Remove the versioned storage structure and replace it with a symlink to persistence
  rm -rf storage
  ln -sfn {{ $persistence }}/storage
@endtask

@task('migrate central database', ['on' => 'primary'])
  {{ logMessage('Migrating central database...') }}

  cd {{ $releaseDir }}

  {{ $PHP }} artisan migrate --force --database=central
  {{ $PHP }} artisan db:seed --force --database=central --class="Database\Seeders\Central\CentralUserSeeder"
@endtask

@task('passport keys', ['on' => 'primary'])
  {{ logMessage('Ensuring passport keys exist...') }}

  cd {{ $releaseDir }}

  if [[ ! -f "storage/oauth-public.key" && ! -f "storage/oauth-private.key" ]]; then
    {{ logMessage('Creating passport keys on primary server...') }}

    {{ $PHP }} artisan passport:keys

    {{ logMessage('You must ensure these keys are on all servers manually!') }}
  else
    {{ logMessage('Passport keys already exist on this server...') }}
  fi
@endtask

@task('mark release', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Marking release...') }}

  cd {{ $releaseDir }}

  if [ -f public/release.txt ]; then
    echo 'Release already exists. Skipping.'
    exit 0
  fi

  release="{{ $releaseName }} ({{ $branch }})"

  echo "Release is $release"

  echo "$release" > public/release.txt
@endtask

@task('tag release', ['on' => 'local'])
  {{ logMessage('Tagging release...') }}

  if [ $(git tag -l "{{ $releaseName }}") ]; then
    echo "Tag for {{ $releaseName }} already exists. Skipping."
    exit 0
  fi

  git tag {{ $releaseName }} -m "Release of branch {{ $branch }} deployed to {{ join(', ', $servers) }} by {{ get_current_user() }}"
  git push --tags
@endtask

@task('bless release', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Blessing release...') }}

  cd {{ $releaseDir }}

  if [ -f bootstrap/cache/config.php ]; then
    echo "Application already blessed. Skipping."
    exit 0
  fi

  {{ $PHP }} artisan optimize
@endtask

@task('clean up', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Cleaning up release...') }}

  # Remove files not needed in deployed application
  files=(
    config
    deploy
    tests
    .editorconfig
    .env.example
    .gitattributes
    .gitignore
    .php_cs
    .rnd
    .styleci.yml
    Envoy.blade.php
    composer.lock
    composer_master.lock
    package.json
    package-lock.json
    phpunit.example.xml
    readme.md
    server.php
    webpack.mix.js
    yarn.lock
  )

  for i in "${files[@]}"; do
    rm -rf "{{ $releaseDir }}/$i"
  done

  # No need to track git history in the release
  rm -rf "{{ $releaseDir }}/.git"
  rm -rf "{{ $releaseDir }}/.gitignore"
@endtask

@task('link release', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Linking release...') }}

  if [[ ! -L "{{ $docRoot }}" && -d "{{ $docRoot }}" ]]; then
    {{ logMessage("{$docRoot} exists. Moving...") }}

    mv {{ $docRoot }} {{ $docRoot }}.bak
  fi

  ln -sfn {{ $releaseDir }} {{ $docRoot }}
@endtask

@task('reload fpm', ['on' => 'remote', 'parallel' => true])
  {{ logMessage("Reloading {$PHP_VERSION}-fpm...") }}

  if ! command -v systemctl &> /dev/null; then
    echo "systemd not present. Skipping."
    exit 0
  fi

  # Reload FPM to force nginx to pick up the new symlink
  sudo systemctl reload {{ $PHP_VERSION }}-php-fpm.service
@endtask

@task('restart fpm', ['on' => 'remote', 'parallel' => true])
  {{ logMessage("Restarting {$PHP_VERSION}-fpm...") }}

  if ! command -v systemctl &> /dev/null; then
    echo "systemd not present. Skipping."
    exit 0
  fi

  # Reload FPM to force nginx to pick up the new symlink
  sudo systemctl restart {{ $PHP_VERSION }}-php-fpm.service
@endtask

@task('clean old releases', ['on' => 'remote', 'parallel' => true])
    {{ logMessage('Cleaning old releases...') }}

    ls -dt {{ $releasesDir }}/* | tail -n +4 | xargs rm -rf
@endtask

@task('clean old environment files', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Cleaning environment files older than 7 days...') }}

  cd {{ $environmentDir }}

  # Find .env.* files - to ensure we don't delete the canonical .env - older than 7 days
  find . -maxdepth 1 -type f -name ".env.*" -mtime +7 -print | xargs rm -rf
@endtask

@task('display summary', ['on' => 'local'])
  @php
    $message = vsprintf("Deployment of release `%s` to %d `%s` %s successfully completed!", [
      $releaseName,
      count($servers),
      $environment,
      count($servers) != 1 ? 'servers' : 'server',
    ]);
  @endphp

  {{ logMessage(str_repeat('-', strlen($message))) }}
  {{ logMessage($message) }}
  {{ logMessage(str_repeat('-', strlen($message))) }}
@endtask

@task('prepare rollback', ['on' => 'remote'])
  if [[ -z "{{ $release }}" ]]; then
    echo 'Cannot complete rollback. You must pass --release=<release>'
    exit 1
  fi

  if [[ ! -d {{ $releasesDir }}/{{ $release }} ]]; then
    echo 'Release directory {{ $releasesDir }}/{{ $release }} does not exist.'
    exit 1
  fi

  {{ logMessage('Rolling back to previous release...') }}

  ln -sfn {{ $releasesDir }}/{{ $release }} {{ $docRoot }}
@endtask

@task('list-releases', ['on' => 'primary'])
  {{ logMessage("Looking for {$environment} releases...") }}

  releases=({{ $releasesDir }}/*)

  if [[ "${#releases[@]}" -eq 1 ]]; then
    echo 'There are no releases on the {{ $environment }} environment'
    exit 0
  fi

  current=$(basename $(dirname $(readlink -f {{ $docRoot }})))
  description="The current release is $current"

  printf '=%.0s' $(seq 1 "${#description}")
  echo ''
  echo $description
  echo ''
  printf '=%.0s' $(seq 1 "${#description}")
  echo ''

  for release in "${releases[@]}"; do
    name=""
    release=`basename $release`
    releaseFile="{{ $releasesDir }}/$release/public/release.txt"

    if [[ -f "$releaseFile" ]]; then
      name=`cat $releaseFile | tr -d '\n'`

      echo -n "$space$release ($name)"
    else
      echo -n "$space$release"
    fi

    if [[ "$current" -eq "$release" ]]; then
      echo ' *'
    else
      echo ''
    fi
  done
@endtask

@task('jobs-list-failed', ['on' => 'primary'])
  {{ logMessage("Displaying failed jobs on {$environment}...") }}

  cd {{ $docRoot }}

  {{ $PHP }} artisan queue:failed
@endtask

@task('jobs-retry-failed', ['on' => 'primary'])
  @if (! isset($jobId))
      echo 'You must define --jobId='
      exit 1
  @endif

  {{ logMessage("Retrying failed job {$jobId} on {$environment}...") }}

  cd {{ $docRoot }}

  {{ $PHP }} artisan queue:retry {{ $jobId }}
@endtask

@task('datadog env', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Setting up DataDog environment...') }}

  cd {{ $releaseDir }}

  if [ -f datadog.env ]; then
    echo 'Datdog env already exists. Skipping.'
    exit 0
  fi

  release="{{ $releaseName }}"
  environment="{{ $environment }}"

  echo "DD_ENV=$environment" >> datadog.env
  echo "DD_VERSION=$release" >> datadog.env
  echo "DD_SERVICE=laravel" >> datadog.env
@endtask

@import('deployment/envoy/tenants.blade.php')
@import('deployment/envoy/workers.blade.php')
@import('deployment/envoy/env.blade.php')
