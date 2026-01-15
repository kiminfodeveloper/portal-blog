<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\Category;

class DashboardController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }
    }

    public function index() {
        $postModel = new Post();
        // For simplicity, showing all posts in dashboard, usually you'd show only user's posts
        $posts = $postModel->getAll(50, 0); 
        return $this->view('dashboard/index', ['posts' => $posts]);
    }

    public function create() {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        return $this->view('dashboard/create', ['categories' => $categories]);
    }

    public function store() {
        $postModel = new Post();
        $image = $this->uploadImage();

        $data = [
            'title' => $_POST['title'],
            'content' => $_POST['content'],
            'category_id' => $_POST['category_id'],
            'author_id' => $_SESSION['user_id'],
            'image' => $image
        ];

        $postModel->create($data);
        $this->redirect('/dashboard');
    }

    public function edit($id) {
        $postModel = new Post();
        $categoryModel = new Category();
        $post = $postModel->find($id);
        $categories = $categoryModel->getAll();
        return $this->view('dashboard/edit', ['post' => $post, 'categories' => $categories]);
    }

    public function update($id) {
        $postModel = new Post();
        $post = $postModel->find($id);
        
        $image = $post['image'];
        if ($_FILES['image']['size'] > 0) {
            $image = $this->uploadImage();
        }

        $data = [
            'title' => $_POST['title'],
            'content' => $_POST['content'],
            'category_id' => $_POST['category_id'],
            'image' => $image
        ];

        $postModel->update($id, $data);
        $this->redirect('/dashboard');
    }

    public function delete($id) {
        $postModel = new Post();
        $postModel->delete($id);
        $this->redirect('/dashboard');
    }

    private function uploadImage() {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $name = time() . '_' . $_FILES['image']['name'];
            $path = __DIR__ . '/../../public/uploads/' . $name;
            move_uploaded_file($_FILES['image']['tmp_name'], $path);
            return $name;
        }
        return null;
    }
}
