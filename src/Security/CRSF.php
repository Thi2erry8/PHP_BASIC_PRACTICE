<?php
 
     namespace App\Security;

     class CSRF{
        public static function generateToken(): string{
          
        if (!isset($_SESSION['csrf_token'])){
            $token = bin2hex(random_bytes(32));

            $_SESSION['csrf_token'] = $token;
        }
           
             return $_SESSION['csrf_token'];
        }

        public static function verifyToken(string $token): bool
        {
            if (!isset($_SESSION['csrf_token'])) {
               return false;
            }

            return hash_equals($_SESSION['csrf_token'], $token);
        }
     }