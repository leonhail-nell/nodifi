@task('env-pull', ['on' => 'local'])
  @php
    $destination = ".env.{$environment}";
    $envFile = $currentEnv ? $currentEnvPath : $canonicalEnvPath;
    $source = ! $currentEnv ? 'canonical' : 'current';
  @endphp

  {{ logMessage("Fetching {$source} environment file in {$envFile} from primary server...") }}

  scp {{ $primaryServer }}:{{ $envFile }} {{ $destination }}

  {{ logMessage("Environment file has been saved in {$destination}") }}
@endtask

@task('push environment', ['on' => 'local'])
  @php
    $source = "./.env.{$environment}";
    $pushed = "{$environmentDir}/.env.pushed";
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
  @php
    $comparison = $currentEnv ? $currentEnvPath: $canonicalEnvPath;
    $source = ! $currentEnv ? 'canonical' : 'current';
  @endphp

  if [ -f "{{ $comparison }}" ]; then
    {{ logMessage("Comparing with {$source} environment in {$comparison}...") }}

    diff -u --suppress-common-lines -d {{ $comparison }} {{ $environmentDir }}/.env.pushed || :
  else
    {{ logMessage("Nothing to compare. {$comparison} does not exist...") }}
  fi
@endtask

@task('sync environment', ['on' => 'remote', 'parallel' => false])
  @unless($dryRun)
    {{ logMessage('Syncing pushed environment file...') }}

    mv {{ $environmentDir }}/.env.pushed {{ $canonicalEnvPath }}
  @endunless

  rm -rf {{ $environmentDir }}/.env.pushed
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
