<?php

namespace App\Http\Controllers;
use App\Repositories\PostRepositoryInterface;
use App\Repositories\PostRepository;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(public PostRepositoryInterface $PostRepository){    
    }

    public function store(){
        $data = ['title'=>'Blog 1', 'description'=>'Desc 1uie eie'];
        $post = $this->PostRepository->create($data);
        return $post;
        // dd($post->toArray());
    }

    public function index(){
        return $this->PostRepository->getAllPost();
    }



}
