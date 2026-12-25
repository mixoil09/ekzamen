<?php
class CourseController extends Controller
{
    private Course $model;

    public function __construct()
    {
        $this->model = new Course();
    }

    public function list(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $level   = $_GET['level'] ?? null;
        $courses = $this->model->getAllWithStats($level);
        $courses = $this->model->enrichProgress($courses);
        $levels  = $this->model->getAllLevels();

        $viewed = $_SESSION['viewed_courses'] ?? [];

        $content = View::render('courses/list', [
            'courses'       => $courses,
            'levels'        => $levels,
            'selectedLevel' => $level,
            'viewed'        => $viewed,
        ]);

        echo View::render('layouts/main', [
            'title'   => 'Каталог курсов',
            'content' => $content,
        ]);
    }

    public function createForm(): void
    {
        $levels  = $this->model->getAllLevels();
        $content = View::render('courses/form', [
            'levels' => $levels,
            'course' => null,
            'action' => '/courses/create',
        ]);
        echo View::render('layouts/main', [
            'title'   => 'Добавить курс',
            'content' => $content,
        ]);
    }

    public function create(): void
    {
        $this->model->create([
            'title'         => trim($_POST['title'] ?? ''),
            'description'   => trim($_POST['description'] ?? ''),
            'level_id'      => (int)($_POST['level_id'] ?? 0),
            'total_lessons' => (int)($_POST['total_lessons'] ?? 10),
        ]);
        $this->redirect('/courses/list');
    }

    public function editForm(int $id): void
    {
        $course = $this->model->getById($id);
        if (!$course) {
            $this->redirect('/courses/list');
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $viewed = $_SESSION['viewed_courses'] ?? [];
        if (!in_array($id, $viewed)) {
            $viewed[] = $id;
            $_SESSION['viewed_courses'] = array_slice($viewed, -5);
        }

        $levels  = $this->model->getAllLevels();
        $content = View::render('courses/form', [
            'levels' => $levels,
            'course' => $course,
            'action' => '/courses/edit/' . $id,
        ]);
        echo View::render('layouts/main', [
            'title'   => 'Редактировать курс',
            'content' => $content,
        ]);
    }

    public function edit(int $id): void
    {
        $this->model->update($id, [
            'title'         => trim($_POST['title'] ?? ''),
            'description'   => trim($_POST['description'] ?? ''),
            'level_id'      => (int)($_POST['level_id'] ?? 0),
            'total_lessons' => (int)($_POST['total_lessons'] ?? 10),
        ]);
        $this->redirect('/courses/list');
    }
}