<?php
namespace App\Services;

class PasswordService
{
    public function validatePassword($password)
    {
        $errors = [];
        
        if (strlen($password) < 14) {
            $errors[] = 'Le mot de passe doit contenir au moins 14 caractères';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins une minuscule';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins une majuscule';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins un chiffre';
        }
        if (!preg_match('/[@#$%^&*!]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins un caractère spécial';
        }
        
        return $errors;
    }
}