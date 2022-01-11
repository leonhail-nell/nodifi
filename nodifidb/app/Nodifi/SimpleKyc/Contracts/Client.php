<?php

namespace App\Nodifi\SimpleKyc\Contracts;

interface Client
{
    public function login(string $username, string $password): void;

    public function newApp();

    public function getFullTree();

    public function getTreeServices();

    public function getTreeItem();

    public function createTree();
}
