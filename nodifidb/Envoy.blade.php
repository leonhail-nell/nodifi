@setup
# The following may be passed via the envoy command i.e. vendor/bin/envoy --branch= --user= --env=
$branch ??= 'master';
$user ??= 'deploy';
$repo ??= 'git@bitbucket.org:pgadevs/dat.git';
$dummyDatabase ??= 'dummy';
$centralDatabase ??= 'central';
$environment ??= 'stg';

if (! in_array($environment, $validEnvironments = ['stg', 'prod', 'local'])) {
  die('Invalid environment. Choose one of `'.implode('`, `', $validEnvironments));
}

$PHP_VERSION='php74';
$PHP="/usr/bin/{$PHP_VERSION}";
$composerPath='$HOME/bin';

switch (true) {
  case $environment === 'local';
    if (! isset($baseDir)) {
      die('You must define --baseDir= for local deployment');
    }
    $application ??= 'nd';
    $docRoot = "{$baseDir}/{$application}/current";
    break;

  case $environment === 'stg': 
    $baseDir = '/home/deploy';
    $application ??= '3nodifidata';
    $docRoot = "{$baseDir}/{$application}";
    $servers = [
      'primary1.stg.nodifi-anchorbuild.com',
      'admin1.stg.nodifi-anchorbuild.com',
    ]; 
    break;

  case $environment === 'prod': 
    $baseDir = '/home/deploy';
    $application ??= 'nodifidata';
    $docRoot = "{$baseDir}/{$application}";
    $servers = [
      'primary1.prod.nodifi-anchorbuild.com',
      'primary2.prod.nodifi-anchorbuild.com',
      'admin1.prod.nodifi-anchorbuild.com',
    ]; 
    break;
}

# Override remote server definition for local deployment
$servers = $environment === 'local' 
  ? ['127.0.0.1'] 
  : array_map(fn ($server) => "{$user}@{$server}", $servers ?? []);

# By default, the workers and servers are the same group, but allow separation
$workers ??= $servers;

# For actions, such as migrations, that should always be run from one server
$primaryServer = $servers[0];

# Release configuration
$releasesDir = "{$baseDir}/releases/{$application}";
$releaseName = date('YmdHis');
$releaseDir = "{$releasesDir}/{$releaseName}";
$persistence = "{$baseDir}/persistent/{$application}";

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
  clean up
  mark release
  link release
  bless release
  setup workers
  reload fpm
  clean old releases
@endstory

@story('deploy')
  clone repo
  run composer
  configure app
  migrate central database
  clean up
  mark release
  link release
  bless release
  reload fpm
  reload workers
  clean old releases
@endstory

@story('rollback')
  prepare rollback
  bless release
  reload fpm
  reload workers
@endstory

@story('reload-workers')
  reload workers
@endstory

@task('ensure directories exist', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Ensuring persistent data structure exists...') }}

  [ -d {{ $releasesDir }} ] || mkdir -pv {{ $releasesDir }}
  [ -d {{ $persistence }} ] || mkdir -pv {{ $persistence }}

  if [[ ! -f {{ $persistence }}/.env ]]; then
    echo ".env file does not exist in {{ $persistence }}. Please remedy."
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

  git clone --depth 1 --single-branch -b {{ $branch }} {{ $repo }} {{ $releaseDir }}

  cd {{ $releaseDir }}

  git config core.sparsecheckout true
  echo "*" > .git/info/sparse-checkout
  echo "!storage" >> .git/info/sparse-checkout
  git read-tree -mu HEAD
@endtask

@task('setup storage', ['on' => 'remote', 'parallel' => true])
  cd {{ $persistence }}

  if [[ ! -d storage ]]; then
    {{ logMessage("Creating persistent storage structure in {$persistence}...") }}

    cp -R {{ $releaseDir }}/nodifidb/storage .

    # We won't need the testing directory in production
    rm -rf storage/framework/testing
  fi
@endtask

@task('run composer', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Installing project dependencies...') }}

  cd {{ $releaseDir }}/nodifidb

  {{ $PHP }} {{ $composerPath }}/composer install --no-interaction --no-scripts --no-progress --no-dev --prefer-dist -q -o
@endtask

@task('configure app', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Configuring application...') }}

  cd {{ $releaseDir }}

  ln -sfn {{ $persistence }}/.env nodifidb/.env
  ln -sfn {{ $persistence }}/box_private_key.pem nodifidb/box_private_key.pem

  # Remove the versioned storage structure and replace it with a symlink to persistence
  rm -rf nodifidb/storage
  ln -sfn {{ $persistence }}/storage nodifidb
@endtask

@task('migrate central database', ['on' => 'primary'])
  {{ logMessage('Migrating central database...') }}

  cd {{ $releaseDir }}/nodifidb

  {{ $PHP }} artisan migrate --force --database=central
  {{ $PHP }} artisan db:seed --force --database=central --class=CentralUserSeeder
@endtask

@task('passport keys', ['on' => 'primary'])
  {{ logMessage('Ensuring passport keys exist...') }}

  cd {{ $releaseDir }}/nodifidb

  if [[ ! -f "storage/oauth-public.key" && ! -f "storage/oauth-private.key" ]]; then
    {{ logMessage('Creating passport keys on primary server...') }}

    {{ $PHP }} artisan passport:keys

    {{ logMessage('You must ensure these keys are on all servers manually!') }}
  else 
    {{ logMessage('Passport keys already exist on this server...') }}
  fi
@endtask

@task('clean up', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Cleaning up release...') }}

  # Remove files not needed in deployed application
  files=(
    composer.lock
    composer_master.lock
    Envoy.blade.php
    package.json
    phpunit.example.xml
    readme.md
    server.php
    tests
    webpack.mix.js
    yarn.lock
  )

  for i in "${files[@]}"; do
    rm -rf "{{ $releaseDir }}/nodifidb/$i"
  done
@endtask

@task('mark release', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Marking release...') }}

  cd {{ $releaseDir }}

  revision=`git rev-parse HEAD | tr -d '\n'`
  branch=`git rev-parse --abbrev-ref HEAD | tr -d '\n'`
  release="{{ $releaseName }}.$branch-$revision"

  echo "Release is $release"

  echo "$release" > nodifidb/public/release.txt
@endtask

@task('link release', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Linking release...') }}

  if [[ ! -L "{{ $docRoot }}" && -d "{{ $docRoot }}" ]]; then
    {{ logMessage("{$docRoot} exists. Moving...") }}

    mv {{ $docRoot }} {{ $docRoot }}.bak
  fi

  ln -sfn {{ $releaseDir }}/nodifidb {{ $docRoot }}
@endtask

@task('bless release', ['on' => 'remote', 'parallel' => true])
  {{ logMessage('Blessing release...') }}

  cd {{ $docRoot }}

  {{ $PHP }} artisan optimize
  
  # Once the app is optimised, configuration is cached, and the config directory is no longer needed.
  rm -rf config
@endtask

@task('reload fpm', ['on' => 'remote', 'parallel' => true])
  {{ logMessage("Reloading {$PHP_VERSION}-fpm...") }}

  # Reload FPM to force nginx to pick up the new symlink
  sudo systemctl reload {{ $PHP_VERSION }}-php-fpm.service
@endtask

@task('reload workers', ['on' => 'workers', 'parallel' => false])
  {{ logMessage("Reloading supervised workers...") }}

  systemctl --user daemon-reload

  @foreach ($supervised as $worker => $configuration)
    @for ($i = 1; $i <= $configuration['processes']; $i++)
      @php
        $workerName = "{$worker}-{$i}.service"
      @endphp

      echo 'Reloading {{ $workerName }}...'
      systemctl --user restart {{ $worker }}-{{ $i }}
    @endfor
  @endforeach
@endtask

@task('setup workers', ['on' => 'workers', 'parallel' => false])
  @php
    $configDir="{$baseDir}/.config/systemd/user";
  @endphp

  echo 'Ensuring configuration base dir exists at {{ $configDir }}...'

  [ -d "{{ $configDir }}" ] || mkdir -pv {{ $configDir }}

  @foreach($supervised as $worker => $configuration)
    @for ($i = 1; $i <= $configuration['processes']; $i++)
      @php
        $workerName = "{$worker}-{$i}";
        $configPath = "{$configDir}/{$workerName}.service";

        $template = str_replace([
          '##unit_description##',
          '##service_restart##',
          '##service_working_dir##',
          '##service_command##',
          '##install_wanted_by##',
        ], [
          $configuration['description'],
          'always',
          $docRoot,
          $configuration['command'],
          'default.target',
        ], file_get_contents(__DIR__.'/deploy/worker.stub'));
      @endphp

      echo 'Configuring systemd worker {{ $workerName }} for {{ $application }}...'

      configExists=$([ -f "{{ $configPath }}" ]; echo $?)

      echo '{{ $template }}' > {{ $configPath }}

      if [ "$configExists" -eq "0" ]; then
        echo 'Existing configuration detected. Reloading...'
        systemctl --user daemon-reload
      else
        # Start and enable the service
        systemctl --user enable --now {{ $workerName }}
      fi

      echo '{{ str_repeat('=', 120) }}'
      systemctl --user status {{ $workerName }}
      echo '{{ str_repeat('=', 120) }}'
    @endfor
  @endforeach
@endtask

@task('clean old releases', ['on' => 'remote', 'parallel' => true])
    {{ logMessage('Cleaning old releases...') }}

    ls -dt {{ $releasesDir }}/* | tail -n +4 | xargs rm -rf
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

  ln -sfn {{ $releasesDir }}/{{ $release }}/nodifidb {{ $docRoot }}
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
    releaseFile="{{ $releasesDir }}/$release/nodifidb/public/release.txt"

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

@task('worker-status', ['on' => 'workers', 'parallel' => false])
  {{ logMessage('Checking status of supervised workers...') }}

  @foreach ($supervised as $worker => $configuration)
    @for ($i = 1; $i <= $configuration['processes']; $i++)
      @php
        $workerName = "{$worker}-{$i}.service";
      @endphp

      echo '{{ str_repeat('=', 120) }}'
      systemctl --user status {{ $workerName }}
    @endfor
  @endforeach
@endtask

{{-- Tenant-related tasks --}}

@task('list-tenants', ['on' => 'primary'])
  cd {{ $docRoot }}

  {{ $PHP }} artisan tenants:list
@endtask

@task('create-tenant', ['on' => 'primary'])
  if [[ -z "{{ $host }}" ]]; then
    echo 'You must pass --host=<host>'
    exit 1
  fi

  {{ logMessage("Creating new tenant {$tenant}...") }}

  cd {{ $docRoot }}

  {{ $PHP }} artisan tenants:create -d {{ $host }}
@endtask

@task('migrate-tenant', ['on' => 'primary'])
  if [[ -z "{{ $tenant }}" ]]; then
    echo 'You must pass --tenant=<tenant>'
    exit 1
  fi

  cd {{ $docRoot }}

  if [[ "{{ $tenant }}" = "all" ]]; then
    {{ logMessage("Migrating all tenants...") }}

    tenants=""
    readarray -t list < <({{ $PHP }} artisan tenants:list | tail -n +2)
    count="${#list[@]}"

    for tenant in "${list[@]}"; do
      tenant=$(echo "$tenant" | cut -d " " -f 3)
      tenants+="--tenants=${tenant} "
    done
  else
    {{ logMessage("Migrating specified tenants...") }}

    tenants="--tenants={{ implode(' --tenants=', array_map(fn ($tenant) => trim($tenant), explode(',', $tenant))) }}"
    count={{ count(explode(',', $tenant)) }}
  fi

  echo "There are $count tenants to be migrated..."

  {{ $PHP }} artisan tenants:migrate $tenants --force
@endtask

@task('seed-tenant', ['on' => 'primary'])
  if [[ -z "{{ $tenant }}" || -z "{{ $class }}" ]]; then
    echo 'You must pass --tenant=<tenant> --class=<class>'
    exit 1
  fi

  cd {{ $docRoot }}

  {{ logMessage("Running tenant seeder with class {$class}...") }}

  if [[ "{{ $tenant }}" = "all" ]]; then
    {{ logMessage("Seeding all tenants...") }}

    tenants=""
    readarray -t list < <({{ $PHP }} artisan tenants:list | tail -n +2)
    count="${#list[@]}"

    for tenant in "${list[@]}"; do
      tenant=$(echo "$tenant" | cut -d " " -f 3)
      tenants+="--tenants=${tenant} "
    done
  else
    {{ logMessage("Seeding specified tenants...") }}

    tenants="--tenants={{ implode(' --tenants=', array_map(fn ($tenant) => trim($tenant), explode(',', $tenant))) }}"
    count={{ count(explode(',', $tenant)) }}
  fi

  echo "There are $count tenants to be seeded..."

  {{ $PHP }} artisan tenants:seed $tenants --class={{ $class }} --force
@endtask

{{-- End tenant-related tasks --}}
