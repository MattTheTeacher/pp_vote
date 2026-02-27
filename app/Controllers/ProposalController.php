<?php

class ProposalController extends BaseController
{
    private Proposal $proposal;

    public function __construct(Database $db, array $config)
    {
        parent::__construct($db, $config);
        $this->proposal = new Proposal($db);
    }

    public function index(): void
    {
        $proposals = $this->proposal->getAll();
        $this->view('proposals/index', ['title' => 'Proposals', 'proposals' => $proposals]);
    }

    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $proposal = $this->proposal->find($id);

        if (!$proposal) {
            $_SESSION['flash'] = 'Proposal not found.';
            redirect('index.php?page=proposals');
        }

        $this->view('proposals/show', ['title' => 'Proposal', 'proposal' => $proposal]);
    }

    public function createForm(): void
    {
        require_login();
        $this->view('proposals/create', ['title' => 'Create Proposal', 'errors' => [], 'old' => ['title'=>'','description'=>'']]);
    }

    public function create(): void
    {
        $this->createForm();
    }


    public function store(): void
    {
        require_login();
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $errors = [];
        if ($title === '') $errors['title'] = 'Title is required.';
        if ($description === '') $errors['description'] = 'Description is required.';

        if ($errors) {
            $this->view('proposals/create', ['title'=>'Create Proposal', 'errors'=>$errors, 'old'=>['title'=>$title,'description'=>$description]]);
            return;
        }

        $id = $this->proposal->create($title, $description);
        $_SESSION['flash'] = 'Proposal created.';
        redirect("index.php?page=proposal&id={$id}");
    }

    public function editForm(): void
    {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $proposal = $this->proposal->find($id);

        if (!$proposal) {
            $_SESSION['flash'] = 'Proposal not found.';
            redirect('index.php?page=proposals');
            return;
        }

        $this->view('proposals/edit', ['title'=>'Edit Proposal', 'proposal'=>$proposal, 'errors'=>[]]);
    }

    // Route alias used by the router (Lesson 12 refactor keeps existing form method)
    public function edit(): void
    {
        $this->editForm();
    }

    public function update(): void
    {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $errors = [];
        if ($title === '') $errors['title'] = 'Title is required.';
        if ($description === '') $errors['description'] = 'Description is required.';

        $proposal = $this->proposal->find($id);
        if (!$proposal) {
            $_SESSION['flash'] = 'Proposal not found.';
            redirect('index.php?page=proposals');
        }

        if ($errors) {
            $proposal['title'] = $title;
            $proposal['description'] = $description;
            $this->view('proposals/edit', ['title'=>'Edit Proposal', 'proposal'=>$proposal, 'errors'=>$errors]);
            return;
        }

        $this->proposal->update($id, $title, $description);
        $_SESSION['flash'] = 'Proposal updated.';
        redirect("index.php?page=proposal&id={$id}");
    }

    public function deleteConfirm(): void
    {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $proposal = $this->proposal->find($id);

        if (!$proposal) {
            $_SESSION['flash'] = 'Proposal not found.';
            redirect('index.php?page=proposals');
        }

        $this->view('proposals/delete_confirm', ['title'=>'Delete Proposal', 'proposal'=>$proposal]);
    }

    public function destroy(): void
    {
        require_login();
        $id = (int)($_POST['id'] ?? 0);

        $proposal = $this->proposal->find($id);
        if (!$proposal) {
            $_SESSION['flash'] = 'Proposal not found.';
            redirect('index.php?page=proposals');
        }

        $this->proposal->delete($id);
        $_SESSION['flash'] = 'Proposal deleted.';
        redirect('index.php?page=proposals&deleted=1');
    }
}
