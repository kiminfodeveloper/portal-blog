<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\Category;

class HomeController extends Controller {
    public function index() {
        $postModel = new Post();
        $categoryModel = new Category();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 6;
        $offset = ($page - 1) * $limit;
        
        $posts = $postModel->getAll($limit, $offset);
        $categories = $categoryModel->getAll();
        $totalPosts = $postModel->count();
        $totalPages = ceil($totalPosts / $limit);

        return $this->view('public/home', [
            'posts' => $posts,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    public function show($slug) {
        $postModel = new Post();
        $categoryModel = new Category();
        
        $post = $postModel->findBySlug($slug);
        if (!$post) {
            http_response_code(404);
            die("Not Found");
        }
        
        $categories = $categoryModel->getAll();
        return $this->view('public/post', [
            'post' => $post,
            'categories' => $categories
        ]);
    }

    public function category($slug) {
        $postModel = new Post();
        $categoryModel = new Category();
        
        $category = $categoryModel->findBySlug($slug);
        if (!$category) {
            http_response_code(404);
            die("Category Not Found");
        }

        $posts = $postModel->getByCategory($slug);
        $categories = $categoryModel->getAll();

        return $this->view('public/home', [
            'posts' => $posts,
            'categories' => $categories,
            'currentCategory' => $category,
            'totalPages' => 1 // Simplified for category view
        ]);
    }
}
