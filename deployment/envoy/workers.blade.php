{{-- Worker-related tasks --}}

@task('reload workers', ['on' => 'workers', 'parallel' => false])
  {{ logMessage("Reloading supervised workers...") }}
  
  if ! command -v systemctl &> /dev/null; then
    echo "systemd not present. Skipping."
    exit 0
  fi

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
  if ! command -v systemctl &> /dev/null; then
    echo "systemd not present. Skipping."
    exit 0
  fi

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
        ], file_get_contents(__DIR__.'/deployment/envoy/stubs/worker.stub'));
      @endphp

      echo 'Configuring systemd worker {{ $workerName }} for {{ $application }}...'

      configExists=$([ -f "{{ $configPath }}" ]; echo $?)

      echo '{{ $template }}' > {{ $configPath }}

      if [ "$configExists" -eq "0" ]; then
        echo 'Existing configuration detected. Reloading...'
        systemctl --user daemon-reload
        systemctl --user restart {{ $workerName }}
      else
        # Start and enable the service
        systemctl --user enable --now {{ $workerName }}
      fi

      # Give the task a chance to start up
      sleep 1

      echo '{{ str_repeat('=', 120) }}'
      systemctl --user status {{ $workerName }}
      echo '{{ str_repeat('=', 120) }}'
    @endfor
  @endforeach
@endtask

@task('worker-status', ['on' => 'workers', 'parallel' => false])
  {{ logMessage('Checking status of supervised workers...') }}

  if ! command -v systemctl &> /dev/null; then
    echo "systemd not present. Skipping."
    exit 0
  fi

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

@task('worker-logs', ['on' => 'workers', 'parallel' => false])
  {{ logMessage('Checking logs for supervised workers...') }}

  if ! command -v journalctl &> /dev/null; then
    echo "systemd not present. Skipping."
    exit 0
  fi

  @foreach ($supervised as $worker => $configuration)
    @for ($i = 1; $i <= $configuration['processes']; $i++)
      @php
        $workerName = "{$worker}-{$i}.service";
      @endphp

      echo '{{ str_repeat('=', 120) }}'
      echo 'Fetching logs for {{ $workerName }}...'
      echo '{{ str_repeat('=', 120) }}'
      journalctl --user -u {{ $workerName }}
    @endfor
  @endforeach
@endtask
