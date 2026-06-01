<?php
class TimetableController extends Controller
{
    private Timetable $model;
    private SchoolClass $classModel;
    private Subject $subjectModel;
    private Teacher $teacherModel;

    public function __construct()
    {
        parent::__construct();
        $this->model        = new Timetable();
        $this->classModel   = new SchoolClass();
        $this->subjectModel = new Subject();
        $this->teacherModel = new Teacher();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $classes   = $this->classModel->allWithDetails();
        $classId   = (int)($_GET['class_id'] ?? ($classes[0]->id ?? 0));
        $slots     = $classId ? $this->model->getByClass($classId) : [];
        $this->view('timetable/index', [
            'pageTitle' => 'Timetable',
            'classes'   => $classes,
            'classId'   => $classId,
            'slots'     => $slots,
        ]);
    }

    public function byClass(string $id): void
    {
        Auth::requireLogin();
        $classes = $this->classModel->allWithDetails();
        $slots   = $this->model->getByClass((int)$id);
        $this->view('timetable/index', [
            'pageTitle' => 'Timetable',
            'classes'   => $classes,
            'classId'   => (int)$id,
            'slots'     => $slots,
        ]);
    }

    public function create(): void
    {
        Auth::requireAdmin();
        $this->view('timetable/create', [
            'pageTitle' => 'Add Period',
            'classes'   => $this->classModel->allWithDetails(),
            'subjects'  => $this->subjectModel->allWithCount(),
            'teachers'  => $this->teacherModel->listPaginated(1, '')['data'],
        ]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        Helpers::verifyCsrf();
        $d = [
            'class_id'   => (int)($_POST['class_id']   ?? 0),
            'subject_id' => (int)($_POST['subject_id'] ?? 0),
            'teacher_id' => (int)($_POST['teacher_id'] ?? 0),
            'day_of_week'=> $this->post('day_of_week'),
            'start_time' => $this->post('start_time'),
            'end_time'   => $this->post('end_time'),
            'room'       => $this->post('room'),
        ];
        $errors = [];
        if (!$d['class_id'])    $errors['class_id']   = 'Class is required.';
        if (!$d['subject_id'])  $errors['subject_id'] = 'Subject is required.';
        if (!$d['teacher_id'])  $errors['teacher_id'] = 'Teacher is required.';
        if (!$d['day_of_week']) $errors['day_of_week']= 'Day is required.';
        if (!$d['start_time'])  $errors['start_time'] = 'Start time is required.';
        if (!$d['end_time'])    $errors['end_time']   = 'End time is required.';
        if (empty($errors) && $d['start_time'] >= $d['end_time'])
            $errors['end_time'] = 'End time must be after start time.';
        if (empty($errors) && $this->model->hasConflict($d['class_id'], $d['day_of_week'], $d['start_time'], $d['end_time']))
            $errors['start_time'] = 'This time slot overlaps with an existing period for the selected class.';
        if (!empty($errors)) {
            Session::set('form_errors', $errors);
            Session::flashOld(array_map('strval', $d));
            $this->redirect('/timetable/create');
            return;
        }
        $this->model->create($d);
        Session::flash('success', 'Period added successfully.');
        $this->redirect('/timetable?class_id=' . $d['class_id']);
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        $slot = $this->model->findWithDetails((int)$id);
        if (!$slot) { Session::flash('error', 'Period not found.'); $this->redirect('/timetable'); }
        $this->view('timetable/edit', [
            'pageTitle' => 'Edit Period',
            'slot'      => $slot,
            'classes'   => $this->classModel->allWithDetails(),
            'subjects'  => $this->subjectModel->allWithCount(),
            'teachers'  => $this->teacherModel->listPaginated(1, '')['data'],
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        Helpers::verifyCsrf();
        $slot = $this->model->find((int)$id);
        if (!$slot) { Session::flash('error', 'Period not found.'); $this->redirect('/timetable'); }
        $d = [
            'class_id'   => (int)($_POST['class_id']   ?? 0),
            'subject_id' => (int)($_POST['subject_id'] ?? 0),
            'teacher_id' => (int)($_POST['teacher_id'] ?? 0),
            'day_of_week'=> $this->post('day_of_week'),
            'start_time' => $this->post('start_time'),
            'end_time'   => $this->post('end_time'),
            'room'       => $this->post('room'),
        ];
        $errors = [];
        if ($d['start_time'] >= $d['end_time']) $errors['end_time'] = 'End time must be after start time.';
        if (empty($errors) && $this->model->hasConflict($d['class_id'], $d['day_of_week'], $d['start_time'], $d['end_time'], (int)$id))
            $errors['start_time'] = 'This time slot overlaps with an existing period for the selected class.';
        if (!empty($errors)) {
            Session::set('form_errors', $errors);
            $this->redirect('/timetable/edit/' . $id);
            return;
        }
        $this->model->update((int)$id, $d);
        Session::flash('success', 'Period updated.');
        $this->redirect('/timetable?class_id=' . $d['class_id']);
    }

    public function delete(string $id): void
    {
        Auth::requireAdmin();
        Helpers::verifyCsrf();
        $slot = $this->model->find((int)$id);
        if ($slot) {
            $classId = $slot->class_id;
            $this->model->delete((int)$id);
            Session::flash('success', 'Period deleted.');
            $this->redirect('/timetable?class_id=' . $classId);
        } else {
            $this->redirect('/timetable');
        }
    }
}
