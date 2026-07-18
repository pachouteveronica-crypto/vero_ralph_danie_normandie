<?php
// admin_users.php
// Ce fichier stocke les comptes admin.
// Format attendu:
//   return [
//     'username' => [ 'hash' => '...', 'nom' => '...' ],
//   ];

// Mot de passe par défaut (à changer) : admin123
// Hash (recalculé) pour password_verify('admin123', hash)
$defaultHash = '$2y$12$CtB0KanTJ3z0JxhkqlVfh.gRSaq4FpbB/9DaXKhuKWANINy1GPeRm';


return [
    'admin' => [
        'hash' => $defaultHash,
        'nom'  => 'admin',
    ],
];

