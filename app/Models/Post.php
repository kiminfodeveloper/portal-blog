<?php
namespace App\Models;

use App\Core\Model;
use PDO;

class Post extends Model {
    public function getAll($limit = 10, $offset = 0) {
        $sql = "SELECT p.*, u.name as author_name, c.name as category_name 
                FROM posts p 
                JOIN users u ON p.author_id = u.id 
                JOIN categories c ON p.category_id = c.id 
                ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByCategory($categorySlug, $limit = 10, $offset = 0) {
        $sql = "SELECT p.*, u.name as author_name, c.name as category_name 
                FROM posts p 
                JOIN users u ON p.author_id = u.id 
                JOIN categories c ON p.category_id = c.id 
                WHERE c.slug = :slug
                ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':slug', $categorySlug);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findBySlug($slug) {
        $sql = "SELECT p.*, u.name as author_name, c.name as category_name 
                FROM posts p 
                JOIN users u ON p.author_id = u.id 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.slug = :slug";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO posts (title, slug, content, image, author_id, category_id) 
                VALUES (:title, :slug, :content, :image, :author_id, :category_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':title' => $data['title'],
            ':slug' => $this->slugify($data['title']),
            ':content' => $data['content'],
            ':image' => $data['image'],
            ':author_id' => $data['author_id'],
            ':category_id' => $data['category_id']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE posts SET title = :title, slug = :slug, content = :content, 
                image = :image, category_id = :category_id WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':title' => $data['title'],
            ':slug' => $this->slugify($data['title']),
            ':content' => $data['content'],
            ':image' => $data['image'],
            ':category_id' => $data['category_id']
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM posts WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    }

    public function find($id) {
        $sql = "SELECT * FROM posts WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    private function slugify($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return empty($text) ? 'n-a' : $text;
    }
}
