<?php

namespace App\Controllers;

use App\Models\NewsModel;

class News extends BaseController
{
    protected $newsModel;

    public function __construct()
    {
        $this->newsModel = new NewsModel();
        helper(['text', 'form', 'url']);
    }

    public function index()
    {
        $data['news'] = $this->newsModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data['recentPosts'] = $this->newsModel
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->find();

        $data['popularPosts'] = $this->newsModel
            ->orderBy('id', 'RANDOM')
            ->limit(5)
            ->find();

        echo view('layout/header');
        echo view('pages/news/news', $data);
        echo view('layout/footer');
    }

    public function about()
    {
        echo view('layout/header');
        echo view('pages/news/about');
        echo view('layout/footer');
    }

    public function show($slug = null)
    {
        if (!$slug) {
            return redirect()->to('/news');
        }

        $news = $this->newsModel->where('slug', $slug)->first();

        if (!$news) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (isset($news['views'])) {
            $this->newsModel->update($news['id'], [
                'views' => $news['views'] + 1
            ]);
            $news['views']++;
        }

        $data['news'] = $news;

        $data['recentPosts'] = $this->newsModel
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        $data['popularPosts'] = $this->newsModel
            ->orderBy('id', 'RANDOM')
            ->limit(5)
            ->findAll();

        echo view('layout/header');
        echo view('pages/news/show', $data);
        echo view('layout/footer');
    }

    public function create()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login dulu');
        }

        echo view('layout/header');
        echo view('pages/news/create');
        echo view('layout/footer');
    }
    public function store()
    {
        $rules = [
            'name'      => 'required|min_length[3]|max_length[100]',
            'title'     => 'required|min_length[5]|max_length[255]',
            'content'   => 'required|min_length[10]',
            'image'     => 'max_size[image,102400]|is_image[image]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $slug = url_title($this->request->getPost('title'), '-', true);

        $imageFile = $this->request->getFile('image');
        $imageName = null;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move(ROOTPATH . 'public/uploads/news', $imageName);
        }

        $content = $this->request->getPost('content');


        $data = [
            'name'       => $this->request->getPost('name'),
            'title'      => $this->request->getPost('title'),
            'slug'       => $slug,
            'content'    => $content,
            'image'      => $imageName,
            'views'      => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->newsModel->save($data)) {
            return redirect()->to('/news')->with('success', 'Berita berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan berita');
        }
    }

    // 🔹 Tambahan untuk Dashboard/Admin

    public function edit($id)
    {
        $data['news'] = $this->newsModel->find($id);

        if (!$data['news']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("News with ID $id not found");
        }

        echo view('layout/header');
        echo view('pages/news/edit', $data);
        echo view('layout/footer');
    }
    public function update($id)
    {
        $slug = url_title($this->request->getPost('title'), '-', true);

        $imageFile = $this->request->getFile('image');
        $imageName = $this->request->getPost('old_image'); // default: gambar lama

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move(ROOTPATH . 'public/uploads/news', $imageName);
        }

        $data = [
            'name'       => $this->request->getPost('name'),
            'title'      => $this->request->getPost('title'),
            'slug'       => $slug,
            'content'    => $this->request->getPost('content'),
            'image'      => $imageName,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->newsModel->update($id, $data);

        return redirect()->to('/dashboard')->with('success', 'Berita berhasil diperbarui');
    }


    public function delete($id)
    {
        $this->newsModel->delete($id);

        return redirect()->to('/news')->with('success', 'Berita berhasil dihapus');
    }
}
