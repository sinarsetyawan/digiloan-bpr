<?php

if (! function_exists('hid_encode')) {
    function hid_encode(int $id): string
    {
        static $h;
        if ($h === null) {
            $salt = $_ENV['HASHIDS_SALT'] ?? config('Encryption')->key ?? 'bpr_hashids_salt';
            $h = new \Hashids\Hashids($salt, 8);
        }
        return $h->encode($id);
    }
}

if (! function_exists('hid_decode')) {
    function hid_decode(string $hash): int
    {
        static $h;
        if ($h === null) {
            $salt = $_ENV['HASHIDS_SALT'] ?? config('Encryption')->key ?? 'bpr_hashids_salt';
            $h = new \Hashids\Hashids($salt, 8);
        }
        $result = $h->decode($hash);
        return $result[0] ?? 0;
    }
}
