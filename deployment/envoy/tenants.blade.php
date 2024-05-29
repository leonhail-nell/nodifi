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
    echo 'You must pass --tenant=<tenant> --class=Database\Seeders\<Class>'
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

@task('flow-config', ['on' => 'primary'])
  if [[ -z "{{ $tenant }}" ]]; then
    echo 'You must pass --tenant=<tenant> [--count=<flow_count> --flow=<flow_id>]'
    exit 1
  fi

  if [[ ! -z "{{ $count }}" && ! -z "{{ $flow }}" ]]; then
    echo 'You must specify either a specific flow with --flow=<flow_id> OR number of flows with --count=<flow_count>'
    exit 1
  fi

  cd {{ $docRoot }}

  @if ($flow)
    {{ logMessage("Configuring flow {$flow} for tenant {$tenant}...")}}

    {{ $PHP }} artisan flow:config --tenants={{ $tenant }} --id={{ $flow }}
  @else
    {{ logMessage("Configuring flows 1 through {$count} for tenant {$tenant}...")}}

    for i in {1..{{ $count }}}; do
      {{ $PHP }} artisan flow:config --tenants={{ $tenant }} --id=$i
    done
  @endif
@endtask

@task('hydrate-flows', ['on' => 'primary'])
  cd {{ $docRoot }}

  {{ $PHP }} artisan tenants:hydrate-flows
@endtask
