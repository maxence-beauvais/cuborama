<?php

namespace App\Policies;

use App\Models\Salle;
use App\Models\User;
use App\Role;

class SallePolicy
{

    public function create(User $user): bool
    {
        return in_array($user->role, [Role::ADMIN, Role::COMMISSAIRE], true);
    }
    public function update(User $user, Salle $salle): bool
    {
        if ($user->role === Role::ADMIN) {
            return true;
        }

        // Commissaire : sa propre salle, et seulement si elle n'est pas verrouillée
        return $this->estProprietaire($user, $salle) && $salle->editable;
    }

    public function delete(User $user, Salle $salle): bool
    {
        return $user->role === Role::ADMIN || ($this->estProprietaire($user, $salle) && $salle->editable);
    }

    public function gererParcours(User $user, Salle $salle): bool
    {
        return $user->role === Role::ADMIN || $this->estProprietaire($user, $salle);
    }

// Verrouiller / déverrouiller : administrateur uniquement
    public function verrouiller(User $user, Salle $salle): bool
    {
        return $user->role === Role::ADMIN;
    }

    private function estProprietaire(User $user, Salle $salle): bool
    {
        // (int) : null devient 0, qui n'est jamais un id d'utilisateur
        return $user->role === Role::COMMISSAIRE
            && (int) $salle->commissaire_id === $user->id;
    }
}