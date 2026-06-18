<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    // In-memory tasks (simulasi tanpa database untuk demo sederhana)
    private static array $tasks = [];
    private static int   $nextId = 1;
    private static bool  $initialized = false;

    private function init(): void
    {
        if (!self::$initialized) {
            self::$tasks = [
                ['id' => 1, 'title' => 'Implementasi CI/CD dengan GitHub Actions', 'done' => true],
                ['id' => 2, 'title' => 'Deploy Laravel ke VPS via SSH',             'done' => true],
                ['id' => 3, 'title' => 'Konfigurasi PHP-FPM dan Nginx',             'done' => false],
            ];
            self::$nextId      = 4;
            self::$initialized = true;
        }
    }

    public function index(): JsonResponse
    {
        $this->init();
        return response()->json([
            'success' => true,
            'data'    => array_values(self::$tasks),
            'total'   => count(self::$tasks),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->init();
        $request->validate(['title' => 'required|string|min:1|max:255']);

        $task = [
            'id'    => self::$nextId++,
            'title' => $request->input('title'),
            'done'  => false,
        ];
        self::$tasks[] = $task;

        return response()->json(['success' => true, 'data' => $task], 201);
    }

    public function toggle(int $id): JsonResponse
    {
        $this->init();
        foreach (self::$tasks as &$task) {
            if ($task['id'] === $id) {
                $task['done'] = !$task['done'];
                return response()->json(['success' => true, 'data' => $task]);
            }
        }
        return response()->json(['success' => false, 'message' => 'Task tidak ditemukan'], 404);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->init();
        foreach (self::$tasks as $key => $task) {
            if ($task['id'] === $id) {
                array_splice(self::$tasks, $key, 1);
                return response()->json(['success' => true, 'message' => 'Task berhasil dihapus']);
            }
        }
        return response()->json(['success' => false, 'message' => 'Task tidak ditemukan'], 404);
    }
}
