<?php
class ApiController extends Controller
{
    public function courses(): void
    {
        $this->checkApiToken();

        $model   = new Course();
        $level   = $_GET['level'] ?? null;
        $courses = $model->getAllWithStats($level);
        $courses = $model->enrichProgress($courses);

        $this->json([
            'status' => 'ok',
            'count'  => count($courses),
            'data'   => $courses,
        ]);
    }
}