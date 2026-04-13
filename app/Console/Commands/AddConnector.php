<?php

namespace App\Console\Commands;

use App\Lenders\Credentials\Credentials;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:add-connector')]
#[Description('Add a new set of lender connector credentials')]
class AddConnector extends Command
{
    public function handle(): int
    {
        $user = $this->askForUser();
        $connector = $this->askForConnectorType();

        // Resolve the credentials object for the selected connector type
        $credentials = Credentials::forConnectorType($connector);

        $settings = [];

        // Prompt the user for all the required fields for this credential type
        foreach (call_user_func([$credentials, 'fields']) as $field) {
            $settings[$field] = $this->ask("What is the {$field} value?");
        }

        // Create the connector
        $user->ownedConnectors()->save(
            Connector::make()->forceFill([
                'connector_type_id' => $connector->id,
                'settings' => call_user_func_array([$credentials, 'make'], [$settings]),
            ])
        );

        $this->info("Successfully added new `{$connector->name}` connector for `{$user->email}`");

        return 0;
    }

    private function askForUser(): User
    {
        $user = null;

        while (blank($user)) {
            $search = $this->ask('What user are you adding a connector for (id or email)?');

            if (! $user = $this->lookupUser($search)) {
                $this->comment("User `{$search}` could not be found");
            }
        }

        return $user;
    }

    private function lookupUser(string $search): ?User
    {
        return User::query()
            ->active()
            ->where(function ($query) use ($search) {
                $query->where('id', $search)->orWhere('email', $search);
            })
            ->first();
    }

    private function askForConnectorType(): ConnectorType
    {
        $connectorTypes = ConnectorType::active()->orderBy('name')->get();

        $search = $this->choice(
            'What connector type are you adding?',
            $connectorTypes->pluck('name', 'id')->toArray()
        );

        return $connectorTypes->firstWhere('name', $search);
    }
}
