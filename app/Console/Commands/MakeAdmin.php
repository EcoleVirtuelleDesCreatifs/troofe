<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/** Crée ou promeut un compte administrateur (accès /admin et /pro) */
class MakeAdmin extends Command
{
    protected $signature = 'troofe:make-admin
                            {email : E-mail du compte}
                            {--name= : Nom affiché (demandé si absent)}
                            {--password= : Mot de passe (demandé de façon masquée si absent)}
                            {--all-roles : Ajoute aussi les rôles professionnels}';

    protected $description = 'Crée un super administrateur ou ajoute le rôle admin à un compte existant';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $name = $this->option('name') ?: $this->ask('Nom affiché');
        $password = $this->option('password') ?: $this->secret('Mot de passe (min. 12 caractères)');

        $valid = Validator::make(
            ['email' => $email, 'name' => $name, 'password' => $password],
            ['email' => 'required|email:rfc|max:190', 'name' => 'required|string|max:190', 'password' => 'required|string|min:12']
        );
        if ($valid->fails()) {
            foreach ($valid->errors()->all() as $error) {
                $this->error($error);
            }

            return self::INVALID;
        }

        $roles = $this->option('all-roles') ? array_keys(User::ROLES) : ['admin', 'membre'];

        $user = User::where('email', $email)->first();
        if ($user) {
            $user->fill([
                'name' => $name,
                'password' => $password,
                'roles' => array_values(array_unique([...($user->roles ?? []), ...$roles])),
                'is_active' => true,
            ]);
            $user->email_verified_at ??= now();
            $user->save();
            $this->info("Compte existant promu administrateur : {$email}");
        } else {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'roles' => $roles,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
            $this->info("Super administrateur créé : {$email}");
        }

        return self::SUCCESS;
    }
}
