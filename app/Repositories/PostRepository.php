<?php

namespace App\Repositories;
use App\Models\Post;

class PostRepository implements PostRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected Post $model)
    {
        //
    }

    public function create($data){
        $post = $this->model->create($data);
        return $post;
    }

    public function getAllPost(){
        return $this->model->all();
    }
}
