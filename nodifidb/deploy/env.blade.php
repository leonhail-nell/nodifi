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
  {{--
    When deploying a release, there are four scenarios for which we should identify the correct .env file
      1. An existing tag that has been deployed to this server before
      2. An existing tag that has been deployed to this server before, outside of the environment retention period
      3. An existing tag that has *not* been deployed to this server before, i.e. deploying to production after deploying to staging
      4. A tag that is being deployed for the first time on any environment

    When deploying a tag;
      - If the tag and .env.<releaseName> file exist, use it
      - If the tag and .env.<releaseName> file doesn't exist, use the canonical environment file

    When deploying a branch;
      - If the canonical environment file exists, use it

    Lastly, if the canonical environment file doesn't exist, exit with error
  --}}

  {{ logMessage('Checking environment file exists...') }}

  @if ($tag)
    if [[ -f {{ $environmentPath }} ]]; then
      echo "Environment file from previous deploy exists at {{ $environmentPath }}"
      exit 0
    fi

    echo "Environment file from previous deploy of this tag does not exist. Checking for fallback."
  @endif

  if [[ ! -f {{ $canonicalEnvPath }} ]]; then
    echo "Environment file does not exist at {{ $canonicalEnvPath }}."
    exit 1
  fi

  echo "Using canonical environment file at {{ $canonicalEnvPath }}"
@endtask
