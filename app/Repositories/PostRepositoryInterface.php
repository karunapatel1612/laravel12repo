<?php
namespace App\Repositories;
interface PostRepositoryInterface{
    public function create(array $data);
    public function getAllPost();
}