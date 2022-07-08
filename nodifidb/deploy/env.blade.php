@task('env-pull', ['on' => 'local'])
  {{ logMessage('Fetching environment file from primary server...') }}

  @php
    $destination = ".env.{$environment}";
  @endphp

  scp {{ $primaryServer }}:{{ $persistence }}/.env {{ $destination }}

  {{ logMessage("Environment file has been saved in {$destination}") }}
@endtask

@task('push environment', ['on' => 'local'])
  @php
    $source = "./.env.{$environment}";
    $pushed = "{$persistence}/.env.pushed";
    $target = "{$persistence}/.env";
  @endphp

  if [ ! -f "{{ $source }}" ]; then
    echo "Cannot find environment file {{ $source }} in this directory. Perhaps you need to run vendor/bin/envoy run env-pull first."
    exit 1
  fi

  {{ logMessage("Pushing environment to {$environment} servers...") }}

  @foreach ($servers as $server)
    echo "Pushing environment to {{ $server }}... "

    scp -q {{ $source }} {{ $server }}:"{{ $pushed }}"
  @endforeach
@endtask

@task('diff environment', ['on' => 'remote', 'parallel' => false])
  if [ -f "{{ $persistence }}/.env" ]; then
    {{ logMessage('Comparing pushed environment file...') }}

    diff -u --suppress-common-lines -d {{ $persistence }}/.env {{ $persistence }}/.env.pushed || :
  else
    {{ logMessage("Nothing to compare. {$persistence}/.env does not exist...") }}
  fi
@endtask

@task('sync environment', ['on' => 'remote', 'parallel' => false])
  @unless($dryRun)
    {{ logMessage('Syncing pushed environment file...') }}

    mv {{ $persistence }}/.env.pushed {{ $persistence }}/.env
  @endunless

  rm -rf {{ $persistence }}/.env.pushed
@endtask

@task('show environment warning', ['on' => 'local'])
  @unless($dryRun)
    {{ logMessage(str_repeat('-', 51 + strlen($environment)))}}
    {{ logMessage("You should delete the .env.{$environment} file from your machine.")}}
    {{ logMessage(str_repeat('-', 51 + strlen($environment)))}}
  @else
    {{ logMessage('Done') }}
  @endunless
@endtask

@task('ensure environment config exists', ['on' => 'remote', 'parallel' => false])
  @php
    // When deploying a tag, we expect a tagged .env file to exist, otherwise we expect the canonical .env to exist
    $expected = $tag ? $environmentPath : $canonicalEnvPath;
  @endphp

  {{ logMessage("Checking environment exists at {$expected}") }}

  if [[ ! -f {{ $expected }} ]]; then
    echo "Configuration file does not exist at {{ $expected }}"
    exit 1
  fi
@endtask
