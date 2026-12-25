<?php
class Course extends Model
{
    protected string $table = 'courses';

    public function getAllWithStats(?string $level = null): array
    {
        $sql = "
            SELECT
                c.id, c.title, c.description, c.total_lessons,
                l.name AS level_name,
                COUNT(e.id) AS students_count,
                COALESCE(ROUND(AVG(e.completed_lessons / c.total_lessons * 100), 1), 0) AS avg_progress
            FROM courses c
            JOIN levels l ON l.id = c.level_id
            LEFT JOIN enrollments e ON e.course_id = c.id
        ";
        $params = [];

        if ($level !== null && $level !== '') {
            $sql .= " WHERE l.name = :level ";
            $params['level'] = $level;
        }

        $sql .= " GROUP BY c.id, c.title, c.description, c.total_lessons, l.name
                  ORDER BY c.id ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAllLevels(): array
    {
        return $this->pdo->query("SELECT * FROM levels ORDER BY id")->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO courses (title, description, level_id, total_lessons)
             VALUES (:title, :description, :level_id, :total_lessons)"
        );
        $stmt->execute([
            'title'         => $data['title'],
            'description'   => $data['description'] ?? '',
            'level_id'      => (int)$data['level_id'],
            'total_lessons' => (int)($data['total_lessons'] ?? 10),
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE courses
             SET title = :title, description = :description,
                 level_id = :level_id, total_lessons = :total_lessons
             WHERE id = :id"
        );
        return $stmt->execute([
            'id'            => $id,
            'title'         => $data['title'],
            'description'   => $data['description'] ?? '',
            'level_id'      => (int)$data['level_id'],
            'total_lessons' => (int)($data['total_lessons'] ?? 10),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM courses WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getProgress(int $courseId, int $studentId): float
    {
        $stmt = $this->pdo->prepare(
            "SELECT e.completed_lessons, c.total_lessons
             FROM enrollments e
             JOIN courses c ON c.id = e.course_id
             WHERE e.course_id = ? AND e.student_id = ?"
        );
        $stmt->execute([$courseId, $studentId]);
        $row = $stmt->fetch();

        if (!$row || $row['total_lessons'] == 0) {
            return 0.0;
        }
        return round($row['completed_lessons'] / $row['total_lessons'] * 100, 1);
    }

    public function enrichProgress(array $courses): array
    {
        $map = function (callable $fn, array $arr): array {
            $result = [];
            foreach ($arr as $item) {
                $result[] = $fn($item);
            }
            return $result;
        };

        return $map(function (array $course): array {
            $course['avg_progress'] = (float)$course['avg_progress'];
            $course['is_popular']   = $course['students_count'] > 2;
            return $course;
        }, $courses);
    }
}