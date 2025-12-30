    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\HomeController; 
    use App\Http\Controllers\AdminController;
    use App\Http\Controllers\CityController;
    use App\Http\Controllers\DoctorAuthController;
    use App\Http\Controllers\DoctorAvailabilityController;
    use App\Http\Controllers\AppointmentController;

    Route::get('/', function () {
        return view('welcome');
    });

    Auth::routes();

    Route::get('/home', [HomeController::class, 'index'])->name('home');

 // -------------------------------
    // DOCTOR — VIEW ALL APPOINTMENTS (NEW)
    // -------------------------------
    Route::get('/doctor/appointments/view', [AppointmentController::class, 'viewDoctorAppointments'])
        ->name('doctor.appointments.view'); // UNIQUE NAME

    // DOCTOR — ACCEPT APPOINTMENT
    Route::post('/doctor/appointments/{id}/confirm', [AppointmentController::class, 'confirmDoctorAppointment'])
        ->name('doctor.appointments.confirm'); // UNIQUE NAME

    // DOCTOR — REJECT APPOINTMENT
    Route::post('/doctor/appointments/{id}/cancel', [AppointmentController::class, 'cancelDoctorAppointment'])
        ->name('doctor.appointments.cancel'); // UNIQUE NAME
    // -------------------------------
    // ADMIN ROUTES
    // -------------------------------
    Route::get('/add', [AdminController::class, 'create'])->name('add');
    Route::get('/show', [AdminController::class, 'index'])->name('showcity');
    Route::post('/doc_add', [AdminController::class, 'store'])->name('Doctor_add');
    Route::get('/delete/{id}', [AdminController::class, 'destroy'])->name('Doctor_delete');
    Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('edit');
    Route::post('/update/{id}', [AdminController::class, 'update'])->name('update');
    Route::get('/status/{id}', [AdminController::class, 'status'])->name('status');
    Route::get('/user/history', [AdminController::class, 'history'])->name('user.history');



    // City Routes
    Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
    Route::get('/cities/create', [CityController::class, 'create'])->name('cities.create');
    Route::post('/cities/store', [CityController::class, 'store'])->name('cities.store');
    Route::get('/cities/edit/{id}', [CityController::class, 'edit'])->name('cities.edit');
    Route::post('/cities/update/{id}', [CityController::class, 'update'])->name('cities.update');
    Route::get('/cities/delete/{id}', [CityController::class, 'destroy'])->name('cities.delete');


    // -------------------------------
    // DOCTOR AUTH ROUTES
    // -------------------------------
    Route::get('/doctor/login', [DoctorAuthController::class, 'showLoginForm'])->name('doctor.login');
    Route::post('/doctor/login', [DoctorAuthController::class, 'login'])->name('doctor.login.post');
    Route::get('/doctor/dashboard', [DoctorAuthController::class, 'dashboard'])->name('doctor.dashboard');
    Route::get('/doctor/logout', [DoctorAuthController::class, 'logout'])->name('doctor.logout');


    // -------------------------------
    // DOCTOR AVAILABILITY
    // -------------------------------
    Route::get('/doctor/availability', [DoctorAvailabilityController::class, 'index'])->name('availability.index');
    Route::get('/doctor/availability/create', [DoctorAvailabilityController::class, 'create'])->name('availability.create');
    Route::post('/doctor/availability/store', [DoctorAvailabilityController::class, 'store'])->name('availability.store');
    Route::get('/doctor/availability/edit/{id}', [DoctorAvailabilityController::class, 'edit'])->name('availability.edit');
    Route::post('/doctor/availability/update/{id}', [DoctorAvailabilityController::class, 'update'])->name('availability.update');
    Route::get('/doctor/availability/delete/{id}', [DoctorAvailabilityController::class, 'destroy'])->name('availability.delete');


    // -------------------------------
    // USER APPOINTMENTS (BOOKING)
    // -------------------------------
    Route::get('/appointment', [AppointmentController::class, 'create'])->name('appointment.create');
    Route::post('/appointment/book', [AppointmentController::class, 'store'])->name('appointment.book');
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointment.index');
    Route::delete('/appointment/{id}', [AppointmentController::class, 'destroy'])->name('appointment.delete');

    // AJAX
    Route::get('/doctor/availability/{id}', [AppointmentController::class, 'getAvailability']);
    Route::get('/doctor/details/{id}', [AppointmentController::class, 'getDoctorDetails']);


 


    // -------------------------------
    // DOCTOR — PROFILE
    // -------------------------------
    Route::get('/doctor/profile', [AdminController::class, 'doctorprofile'])->name('doctorprofile');
    Route::get('/profile/update/{id}', [AdminController::class, 'doctorUpdateForm'])->name('doctor.update');
    Route::post('/profile/update/{id}', [AdminController::class, 'doctorUpdateSubmit'])->name('doctor.update.submit');

   

