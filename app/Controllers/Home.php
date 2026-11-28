<?php

namespace App\Controllers;

use App\Models\ClassModel;
use App\Models\UserModel;
use App\Models\ClassInstructorModel;

class Home extends BaseController
{
    public function index(): string
    {
        $classModel = new ClassModel();
        $userModel = new UserModel();
        $classInstructorModel = new ClassInstructorModel();

        $classes = $classModel->getClassesWithInstructors(6);
        $instructors = $userModel->where('role', 'pemateri')->where('status', 'aktif')->findAll();

        foreach ($instructors as &$inst) {
            $inst['total_classes'] = $classInstructorModel->join('classes', 'classes.id = class_instructors.class_id')
                                                          ->where('class_instructors.user_id', $inst['id'])
                                                          ->where('classes.is_published', 1)
                                                          ->countAllResults();
        }
        unset($inst);

        return view('home/index', [
            'classes'     => $classes,
            'instructors' => $instructors,
        ]);
    }
}
